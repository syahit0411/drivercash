<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\MaximWalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->expenses()->with('category')->orderBy('date', 'desc');

        // Pencarian catatan
        if ($request->filled('search')) {
            $query->where('notes', 'like', "%{$request->input('search')}%");
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->input('category_id'));
        }

        // Filter metode pembayaran
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->input('payment_method'));
        }

        // Filter rentang tanggal
        if ($request->filled('start_date')) {
            $query->where('date', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->where('date', '<=', $request->input('end_date'));
        }

        $expenses = $query->paginate(15)->withQueryString();
        $totalPeriodExpense = (clone $query)->sum('amount');
        $categories = $request->user()->expenseCategories()->orderBy('name')->get();

        return view('expenses.index', compact('expenses', 'totalPeriodExpense', 'categories'));
    }

    public function create(Request $request)
    {
        $categories = $request->user()->expenseCategories()->orderBy('name')->get();
        return view('expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'date'                => 'required|date',
            'amount'              => 'required|integer|min:1',
            'payment_method'      => 'required|in:cash,saldo_maxim,bank',
            'platform_id'         => 'nullable|exists:driver_platforms,id',
            'notes'               => 'nullable|string|max:1000',
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user, $validated) {
            $walletTxId = null;

            // Jika dibayar dengan Saldo Maxim, buat transaksi wallet keluar (expense)
            if ($validated['payment_method'] === Expense::PAYMENT_SALDO_MAXIM) {
                $category = ExpenseCategory::find($validated['expense_category_id']);
                $walletTx = MaximWalletTransaction::create([
                    'user_id'     => $user->id,
                    'platform_id' => $validated['platform_id'] ?? null,
                    'date'        => $validated['date'],
                    'type'        => MaximWalletTransaction::TYPE_EXPENSE,
                    'amount'      => $validated['amount'],
                    'notes'       => 'Pengeluaran: ' . ($category ? $category->name : 'Operasional') . ($validated['notes'] ? ' (' . $validated['notes'] . ')' : ''),
                ]);
                $walletTxId = $walletTx->id;
            }

            Expense::create([
                'user_id'              => $user->id,
                'expense_category_id'  => $validated['expense_category_id'],
                'date'                 => $validated['date'],
                'amount'               => $validated['amount'],
                'payment_method'       => $validated['payment_method'],
                'notes'                => $validated['notes'],
                'wallet_transaction_id'=> $walletTxId,
            ]);
        });

        return redirect()->route('expenses.index')
            ->with('success', __('modules.expenses.flash_created'));
    }

    public function edit(Request $request, Expense $expense)
    {
        Gate::authorize('update', $expense);
        $categories = $request->user()->expenseCategories()->orderBy('name')->get();
        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        Gate::authorize('update', $expense);

        $validated = $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'date' => 'required|date',
            'amount' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,saldo_maxim,bank',
            'notes' => 'nullable|string|max:1000',
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user, $expense, $validated) {
            $category = ExpenseCategory::find($validated['expense_category_id']);

            // Jika sebelumnya ada linked wallet transaction
            if ($expense->wallet_transaction_id) {
                if ($validated['payment_method'] === Expense::PAYMENT_SALDO_MAXIM) {
                    // Update transaksi wallet yang sudah ada
                    $expense->walletTransaction?->update([
                        'date' => $validated['date'],
                        'amount' => $validated['amount'],
                        'notes' => 'Pengeluaran: ' . ($category ? $category->name : 'Operasional') . ($validated['notes'] ? ' (' . $validated['notes'] . ')' : ''),
                    ]);
                } else {
                    // Berubah dari saldo_maxim ke cash/bank -> hapus linked wallet transaction
                    $oldWalletTx = $expense->walletTransaction;
                    $expense->update(['wallet_transaction_id' => null]);
                    $oldWalletTx?->delete();
                }
            } elseif ($validated['payment_method'] === Expense::PAYMENT_SALDO_MAXIM) {
                // Berubah dari cash/bank ke saldo_maxim -> buat linked wallet transaction baru
                $walletTx = MaximWalletTransaction::create([
                    'user_id' => $user->id,
                    'date' => $validated['date'],
                    'type' => MaximWalletTransaction::TYPE_EXPENSE,
                    'amount' => $validated['amount'],
                    'notes' => 'Pengeluaran: ' . ($category ? $category->name : 'Operasional') . ($validated['notes'] ? ' (' . $validated['notes'] . ')' : ''),
                ]);
                $expense->wallet_transaction_id = $walletTx->id;
            }

            $expense->update([
                'expense_category_id' => $validated['expense_category_id'],
                'date' => $validated['date'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'],
                'wallet_transaction_id' => $expense->wallet_transaction_id,
            ]);
        });

        return redirect()->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil diperbarui!');
    }

    public function destroy(Expense $expense)
    {
        Gate::authorize('delete', $expense);

        DB::transaction(function () use ($expense) {
            $walletTx = $expense->walletTransaction;
            $expense->delete();
            $walletTx?->delete();
        });

        return redirect()->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil dihapus!');
    }
}
