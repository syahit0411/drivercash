<?php

namespace App\Http\Controllers;

use App\Models\MaximWalletSetting;
use App\Models\MaximWalletTransaction;
use App\Services\FinanceCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaximWalletController extends Controller
{
    public function __construct(
        protected FinanceCalculationService $financeService
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $setting = $user->maximWalletSetting ?? MaximWalletSetting::create([
            'user_id' => $user->id,
            'initial_balance' => 0,
        ]);

        $currentBalance = $this->financeService->getCurrentMaximBalance($user);

        $totalIncoming = (int) $user->maximWalletTransactions()
            ->whereIn('type', [
                MaximWalletTransaction::TYPE_TOPUP,
                MaximWalletTransaction::TYPE_REFUND,
            ])
            ->sum('amount');

        $totalOutgoing = (int) $user->maximWalletTransactions()
            ->whereIn('type', [
                MaximWalletTransaction::TYPE_EXPENSE,
                MaximWalletTransaction::TYPE_ADJUSTMENT,
            ])
            ->sum('amount');

        $transactions = $user->maximWalletTransactions()
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('maxim-wallet.index', compact(
            'setting',
            'currentBalance',
            'totalIncoming',
            'totalOutgoing',
            'transactions'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'type' => 'required|in:topup,expense,refund,adjustment',
            'amount' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $validated['user_id'] = $request->user()->id;

        MaximWalletTransaction::create($validated);

        return redirect()->route('maxim-wallet.index')
            ->with('success', __('modules.wallet.flash_created'));
    }

    public function updateInitialBalance(Request $request)
    {
        $validated = $request->validate([
            'initial_balance' => 'required|integer|min:0',
        ]);

        $request->user()->maximWalletSetting()->updateOrCreate(
            ['user_id' => $request->user()->id],
            ['initial_balance' => $validated['initial_balance']]
        );

        return redirect()->route('maxim-wallet.index')
            ->with('success', __('modules.wallet.flash_initial'));
    }

    public function destroy(Request $request, MaximWalletTransaction $transaction)
    {
        if ($transaction->user_id !== $request->user()->id) {
            abort(403);
        }

        $transaction->delete();

        return redirect()->route('maxim-wallet.index')
            ->with('success', __('modules.wallet.flash_deleted'));
    }
}

