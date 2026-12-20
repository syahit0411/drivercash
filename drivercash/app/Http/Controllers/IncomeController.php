<?php

namespace App\Http\Controllers;

use App\Models\IncomeEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->incomeEntries()->orderBy('date', 'desc');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('notes', 'like', "%{$search}%");
        }

        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->input('end_date'));
        }

        $incomes = $query->paginate(15)->withQueryString();
        $totalPeriodIncome = (int) (clone $query)->sum('total_income');
        $totalPeriodOrders = (int) (clone $query)->sum('total_orders');

        return view('incomes.index', compact('incomes', 'totalPeriodIncome', 'totalPeriodOrders'));
    }

    public function create()
    {
        return view('incomes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'total_income' => 'required|integer|min:0',
            'total_orders' => 'required|integer|min:0',
            'notes' => 'nullable|string|max:1000',
            'mode' => 'nullable|in:replace,accumulate',
        ]);

        $userId = $request->user()->id;
        $existing = IncomeEntry::where('user_id', $userId)
            ->whereDate('date', $validated['date'])
            ->first();

        if ($existing) {
            if ($request->input('mode') === 'accumulate') {
                $existing->total_income += (int) $validated['total_income'];
                $existing->total_orders += (int) $validated['total_orders'];
                if (!empty($validated['notes'])) {
                    $existing->notes = $existing->notes 
                        ? $existing->notes . ' | ' . $validated['notes'] 
                        : $validated['notes'];
                }
                $existing->save();

                return redirect()->route('incomes.index')
                    ->with('success', __('modules.incomes.flash_accumulated'));
            }

            // Replace
            $existing->update([
                'total_income' => $validated['total_income'],
                'total_orders' => $validated['total_orders'],
                'notes' => $validated['notes'],
            ]);

            return redirect()->route('incomes.index')
                ->with('success', __('modules.incomes.flash_updated'));
        }

        $validated['user_id'] = $userId;
        unset($validated['mode']);
        IncomeEntry::create($validated);

        return redirect()->route('incomes.index')
            ->with('success', __('modules.incomes.flash_created'));
    }

    public function edit(IncomeEntry $income)
    {
        Gate::authorize('update', $income);
        return view('incomes.edit', compact('income'));
    }

    public function update(Request $request, IncomeEntry $income)
    {
        Gate::authorize('update', $income);

        $validated = $request->validate([
            'date' => 'required|date',
            'total_income' => 'required|integer|min:0',
            'total_orders' => 'required|integer|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validated['date'] !== $income->date->format('Y-m-d')) {
            $conflict = IncomeEntry::where('user_id', $request->user()->id)
                ->whereDate('date', $validated['date'])
                ->where('id', '!=', $income->id)
                ->first();

            if ($conflict) {
                return back()->withInput()->with('error', 'Sudah ada rekap untuk tanggal tersebut. Silakan edit langsung rekap tanggal tersebut.');
            }
        }

        $income->update($validated);

        return redirect()->route('incomes.index')
            ->with('success', __('modules.incomes.flash_updated'));
    }

    public function destroy(IncomeEntry $income)
    {
        Gate::authorize('delete', $income);
        $income->delete();

        return redirect()->route('incomes.index')
            ->with('success', __('modules.incomes.flash_deleted'));
    }
}
