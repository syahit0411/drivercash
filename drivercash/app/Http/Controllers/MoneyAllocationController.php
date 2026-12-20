<?php

namespace App\Http\Controllers;

use App\Models\AllocationHistory;
use App\Models\MoneyAllocation;
use App\Services\FinanceCalculationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class MoneyAllocationController extends Controller
{
    public function __construct(
        protected FinanceCalculationService $financeService
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $allocations = $user->moneyAllocations()->where('is_active', true)->get();

        $monthlyIncome = $this->financeService->getTotalIncome(
            $user,
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth()
        );

        // Hitung total alokasi dan sisa
        $totalAllocated = $allocations->sum(function ($alloc) use ($monthlyIncome) {
            return $alloc->getCalculatedAmount($monthlyIncome);
        });
        $totalCurrentAmount = $allocations->sum('current_amount');
        $remainingFromIncome = $monthlyIncome - $totalAllocated;
        $totalPercentage = $allocations->sum('percentage');

        // Riwayat alokasi 30 hari terakhir
        $recentHistories = AllocationHistory::with('allocation')
            ->where('user_id', $user->id)
            ->orderBy('allocation_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        return view('allocations.index', compact(
            'allocations',
            'monthlyIncome',
            'totalAllocated',
            'totalCurrentAmount',
            'remainingFromIncome',
            'totalPercentage',
            'recentHistories',
        ));
    }

    public function create()
    {
        $presets = MoneyAllocation::PRESET_CATEGORIES;
        return view('allocations.create', compact('presets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'allocation_type' => 'required|in:percentage,fixed',
            'percentage'      => 'required_if:allocation_type,percentage|nullable|numeric|min:0|max:100',
            'target_amount'   => 'required_if:allocation_type,fixed|nullable|numeric|min:0',
            'notes'           => 'nullable|string|max:500',
            'color'           => 'nullable|string|max:20',
        ]);

        // Jika tipe fixed, set percentage ke 0
        if ($validated['allocation_type'] === 'fixed') {
            $validated['percentage'] = 0;
        } else {
            $validated['percentage'] = $validated['percentage'] ?? 0;
        }

        $validated['user_id'] = $request->user()->id;
        $validated['current_amount'] = 0;
        $validated['is_active'] = true;
        $validated['color'] = $validated['color'] ?? '#10B981';

        MoneyAllocation::create($validated);

        return redirect()->route('allocations.index')
            ->with('success', __('modules.allocations.flash_created'));
    }

    public function edit(MoneyAllocation $allocation)
    {
        Gate::authorize('update', $allocation);
        $presets = MoneyAllocation::PRESET_CATEGORIES;
        return view('allocations.edit', compact('allocation', 'presets'));
    }

    public function update(Request $request, MoneyAllocation $allocation)
    {
        Gate::authorize('update', $allocation);

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'allocation_type' => 'required|in:percentage,fixed',
            'percentage'      => 'required_if:allocation_type,percentage|nullable|numeric|min:0|max:100',
            'target_amount'   => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string|max:500',
            'color'           => 'nullable|string|max:20',
        ]);

        if ($validated['allocation_type'] === 'fixed') {
            $validated['percentage'] = 0;
        }
        $validated['color'] = $validated['color'] ?? $allocation->color ?? '#10B981';

        $allocation->update($validated);

        return redirect()->route('allocations.index')
            ->with('success', __('modules.allocations.flash_updated'));
    }

    /**
     * Tambah dana ke pos alokasi (deposit/setoran)
     */
    public function deposit(Request $request, MoneyAllocation $allocation)
    {
        Gate::authorize('update', $allocation);

        $user = $request->user();
        $monthlyIncome = $this->financeService->getTotalIncome(
            $user,
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth()
        );

        $validated = $request->validate([
            'amount'          => 'required|integer|min:1',
            'allocation_date' => 'required|date',
            'notes'           => 'nullable|string|max:500',
        ]);

        // Validasi: total current_amount tidak melebihi income bulan ini
        $allAllocations = $user->moneyAllocations()->where('is_active', true)->get();
        $otherTotal = $allAllocations->where('id', '!=', $allocation->id)->sum('current_amount');
        $newTotal = $otherTotal + $allocation->current_amount + $validated['amount'];

        if ($monthlyIncome > 0 && $newTotal > $monthlyIncome) {
            return back()->withInput()->withErrors([
                'amount' => 'Total alokasi (Rp ' . number_format($newTotal, 0, ',', '.') . ') melebihi pendapatan bulan ini (Rp ' . number_format($monthlyIncome, 0, ',', '.') . ').'
            ]);
        }

        DB::transaction(function () use ($allocation, $validated, $user) {
            $allocation->increment('current_amount', $validated['amount']);

            AllocationHistory::create([
                'user_id'             => $user->id,
                'money_allocation_id' => $allocation->id,
                'allocation_date'     => $validated['allocation_date'],
                'amount'              => $validated['amount'],
                'action'              => AllocationHistory::ACTION_ADD,
                'notes'               => $validated['notes'],
            ]);
        });

        return redirect()->route('allocations.index')
            ->with('success', 'Dana berhasil ditambahkan ke pos alokasi ' . $allocation->name . '!');
    }

    /**
     * Tarik/gunakan dana dari pos alokasi
     */
    public function withdraw(Request $request, MoneyAllocation $allocation)
    {
        Gate::authorize('update', $allocation);

        $validated = $request->validate([
            'amount'          => 'required|integer|min:1',
            'allocation_date' => 'required|date',
            'notes'           => 'nullable|string|max:500',
        ]);

        if ($validated['amount'] > $allocation->current_amount) {
            return back()->withInput()->withErrors([
                'amount' => 'Jumlah penarikan (Rp ' . number_format($validated['amount'], 0, ',', '.') . ') melebihi saldo pos alokasi (Rp ' . number_format($allocation->current_amount, 0, ',', '.') . ').'
            ]);
        }

        DB::transaction(function () use ($allocation, $validated, $request) {
            $allocation->decrement('current_amount', $validated['amount']);

            AllocationHistory::create([
                'user_id'             => $request->user()->id,
                'money_allocation_id' => $allocation->id,
                'allocation_date'     => $validated['allocation_date'],
                'amount'              => $validated['amount'],
                'action'              => AllocationHistory::ACTION_WITHDRAW,
                'notes'               => $validated['notes'],
            ]);
        });

        return redirect()->route('allocations.index')
            ->with('success', 'Dana berhasil ditarik dari pos alokasi ' . $allocation->name . '!');
    }

    public function destroy(MoneyAllocation $allocation)
    {
        Gate::authorize('delete', $allocation);
        $allocation->delete();

        return redirect()->route('allocations.index')
            ->with('success', __('modules.allocations.flash_deleted'));
    }
}
