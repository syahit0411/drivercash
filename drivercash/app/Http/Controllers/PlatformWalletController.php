<?php

namespace App\Http\Controllers;

use App\Models\DriverPlatform;
use App\Models\MaximWalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlatformWalletController extends Controller
{
    // ----------------------------------------------------------------
    // INDEX – tampilkan semua platform + ringkasan saldo
    // ----------------------------------------------------------------
    public function index(Request $request)
    {
        $user = $request->user();

        // Pastikan platform default tersedia
        DriverPlatform::ensureDefaultsForUser($user);

        $platforms = $user->driverPlatforms()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Filter aktif: platform yang dipilih
        $selectedPlatformId = $request->input('platform_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Hitung saldo per platform
        $platformBalances = $platforms->map(function ($platform) use ($user) {
            return [
                'platform' => $platform,
                'balance' => $this->calcBalance($user->id, $platform),
            ];
        });

        // Total saldo semua platform wallet
        $totalBalance = $platformBalances->sum('balance');

        // Query transaksi dengan filter
        $txQuery = MaximWalletTransaction::with('platform')
            ->where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc');

        if ($selectedPlatformId) {
            $txQuery->where('platform_id', $selectedPlatformId);
        }
        if ($startDate) {
            $txQuery->whereDate('date', '>=', $startDate);
        }
        if ($endDate) {
            $txQuery->whereDate('date', '<=', $endDate);
        }

        $transactions = $txQuery->paginate(20)->withQueryString();

        return view('wallet.index', compact(
            'platforms',
            'platformBalances',
            'totalBalance',
            'transactions',
            'selectedPlatformId',
            'startDate',
            'endDate',
        ));
    }

    // ----------------------------------------------------------------
    // STORE – catat transaksi baru
    // ----------------------------------------------------------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'platform_id' => 'required|exists:driver_platforms,id',
            'date'        => 'required|date',
            'type'        => 'required|in:topup,expense,refund,adjustment',
            'amount'      => 'required|integer|min:1',
            'notes'       => 'nullable|string|max:500',
        ]);

        // Pastikan platform milik user
        $platform = DriverPlatform::where('id', $validated['platform_id'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $validated['user_id'] = $request->user()->id;

        MaximWalletTransaction::create($validated);

        return redirect()->route('wallet.index')
            ->with('success', __('modules.wallet.flash_created'));
    }

    // ----------------------------------------------------------------
    // EDIT – tampilkan form edit transaksi
    // ----------------------------------------------------------------
    public function edit(Request $request, MaximWalletTransaction $transaction)
    {
        $this->authorizeOwner($request->user(), $transaction);

        $platforms = $request->user()->driverPlatforms()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('wallet.edit', compact('transaction', 'platforms'));
    }

    // ----------------------------------------------------------------
    // UPDATE – perbarui transaksi dan saldo akan otomatis dihitung ulang
    // ----------------------------------------------------------------
    public function update(Request $request, MaximWalletTransaction $transaction)
    {
        $this->authorizeOwner($request->user(), $transaction);

        $validated = $request->validate([
            'platform_id' => 'required|exists:driver_platforms,id',
            'date'        => 'required|date',
            'type'        => 'required|in:topup,expense,refund,adjustment',
            'amount'      => 'required|integer|min:1',
            'notes'       => 'nullable|string|max:500',
        ]);

        // Pastikan platform milik user
        $platform = DriverPlatform::where('id', $validated['platform_id'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        // Jika transaksi ini terkait expense (linked wallet tx), perbarui juga
        DB::transaction(function () use ($transaction, $validated) {
            $transaction->update($validated);

            // Jika ada linked expense, update amount-nya juga
            if ($transaction->expense) {
                $transaction->expense->update([
                    'amount' => $validated['amount'],
                    'date'   => $validated['date'],
                ]);
            }
        });

        return redirect()->route('wallet.index')
            ->with('success', __('modules.wallet.flash_updated'));
    }

    // ----------------------------------------------------------------
    // DESTROY – hapus transaksi
    // ----------------------------------------------------------------
    public function destroy(Request $request, MaximWalletTransaction $transaction)
    {
        $this->authorizeOwner($request->user(), $transaction);

        DB::transaction(function () use ($transaction) {
            // Jika ada linked expense, hapus juga linknya
            if ($transaction->expense) {
                $transaction->expense->update(['wallet_transaction_id' => null]);
            }
            $transaction->delete();
        });

        return redirect()->route('wallet.index')
            ->with('success', __('modules.wallet.flash_deleted'));
    }

    // ----------------------------------------------------------------
    // PLATFORM MANAGEMENT
    // ----------------------------------------------------------------
    public function platforms(Request $request)
    {
        $user = $request->user();
        DriverPlatform::ensureDefaultsForUser($user);

        $platforms = $user->driverPlatforms()->orderBy('name')->get();

        return view('wallet.platforms', compact('platforms'));
    }

    public function storePlatform(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'color'           => 'required|string|max:20',
            'has_wallet'      => 'required|boolean',
            'initial_balance' => 'required|integer|min:0',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['is_active'] = true;

        // Cek nama tidak duplikat untuk user ini
        $exists = DriverPlatform::where('user_id', $request->user()->id)
            ->where('name', $validated['name'])
            ->exists();
        if ($exists) {
            return back()->withInput()->withErrors(['name' => 'Platform dengan nama ini sudah ada.']);
        }

        DriverPlatform::create($validated);

        return redirect()->route('wallet.platforms')
            ->with('success', 'Platform berhasil ditambahkan!');
    }

    public function editPlatform(Request $request, DriverPlatform $platform)
    {
        $this->authorizePlatformOwner($request->user(), $platform);
        return view('wallet.platform-edit', compact('platform'));
    }

    public function updatePlatform(Request $request, DriverPlatform $platform)
    {
        $this->authorizePlatformOwner($request->user(), $platform);

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'color'           => 'required|string|max:20',
            'has_wallet'      => 'required|boolean',
            'initial_balance' => 'required|integer|min:0',
            'is_active'       => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        $platform->update($validated);

        return redirect()->route('wallet.platforms')
            ->with('success', 'Platform berhasil diperbarui!');
    }

    public function destroyPlatform(Request $request, DriverPlatform $platform)
    {
        $this->authorizePlatformOwner($request->user(), $platform);

        // Soft-deactivate daripada delete untuk menjaga data historis
        $platform->update(['is_active' => false]);

        return redirect()->route('wallet.platforms')
            ->with('success', 'Platform berhasil dinonaktifkan!');
    }

    // ----------------------------------------------------------------
    // HELPER: Hitung saldo sebuah platform
    // ----------------------------------------------------------------
    protected function calcBalance($userId, DriverPlatform $platform): int
    {
        if (!$platform->has_wallet) {
            return 0;
        }

        $incoming = (int) MaximWalletTransaction::where('user_id', $userId)
            ->where('platform_id', $platform->id)
            ->whereIn('type', [
                MaximWalletTransaction::TYPE_TOPUP,
                MaximWalletTransaction::TYPE_REFUND,
            ])
            ->sum('amount');

        $outgoing = (int) MaximWalletTransaction::where('user_id', $userId)
            ->where('platform_id', $platform->id)
            ->whereIn('type', [
                MaximWalletTransaction::TYPE_EXPENSE,
                MaximWalletTransaction::TYPE_ADJUSTMENT,
            ])
            ->sum('amount');

        return $platform->initial_balance + $incoming - $outgoing;
    }

    protected function authorizeOwner($user, MaximWalletTransaction $tx): void
    {
        if ($tx->user_id !== $user->id) {
            abort(403);
        }
    }

    protected function authorizePlatformOwner($user, DriverPlatform $platform): void
    {
        if ($platform->user_id !== $user->id) {
            abort(403);
        }
    }
}
