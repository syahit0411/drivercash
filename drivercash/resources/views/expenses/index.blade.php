@php
    /** @var \Illuminate\Pagination\LengthAwarePaginator<\App\Models\Expense> $expenses */
    /** @var int $totalPeriodExpense */
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\ExpenseCategory> $categories */
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">{{ __('modules.expenses.title') }}</h1>
                <p class="text-xs text-slate-400">{{ __('modules.expenses.subtitle') }}</p>
            </div>
            <a href="{{ route('expenses.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-rose-500 hover:bg-rose-600 text-white font-bold text-sm transition shadow-lg shadow-rose-500/20 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>{{ __('modules.expenses.add_btn') }}</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Summary Total Card -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-[#1E293B] border border-slate-800/80 rounded-2xl p-5 shadow-sm sm:col-span-2 flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">{{ __('modules.expenses.total_filter') }}</span>
                    <span class="text-2xl font-bold text-rose-400">Rp {{ number_format($totalPeriodExpense, 0, ',', '.') }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-500/10 text-rose-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                    </svg>
                </div>
            </div>
            <div class="bg-[#1E293B] border border-slate-800/80 rounded-2xl p-5 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">{{ __('modules.expenses.manage_categories') }}</span>
                    <a href="{{ route('categories.index') }}" class="text-sm font-bold text-emerald-400 hover:underline">
                        {{ $categories->count() }} {{ __('modules.expenses.category') }} &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Filter & Search Card -->
        <div class="bg-[#1E293B] border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <form method="GET" action="{{ route('expenses.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">{{ __('modules.incomes.start_date') }}</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" 
                           class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">{{ __('modules.incomes.end_date') }}</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" 
                           class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">{{ __('modules.expenses.category') }}</label>
                    <select name="category_id" class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500">
                        <option value="">{{ __('modules.expenses.all_categories') }}</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">{{ __('modules.expenses.payment_method') }}</label>
                    <select name="payment_method" class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500">
                        <option value="">{{ __('modules.expenses.all_methods') }}</option>
                        <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>{{ __('modules.expenses.cash') }}</option>
                        <option value="saldo_maxim" {{ request('payment_method') === 'saldo_maxim' ? 'selected' : '' }}>{{ __('modules.expenses.app_balance') }}</option>
                        <option value="bank" {{ request('payment_method') === 'bank' ? 'selected' : '' }}>{{ __('modules.expenses.bank') }}</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 py-2 px-4 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-xs transition">
                        {{ __('modules.filter') }}
                    </button>
                    @if (request()->hasAny(['start_date', 'end_date', 'category_id', 'payment_method', 'search']))
                        <a href="{{ route('expenses.index') }}" class="py-2 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 text-xs transition">
                            {{ __('modules.reset') }}
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Expenses Table Card -->
        <div class="bg-[#1E293B] border border-slate-800/80 rounded-2xl shadow-sm overflow-hidden">
            @if ($expenses->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-slate-800/80 text-slate-400 mx-auto flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-white mb-1">{{ __('modules.expenses.empty_title') }}</h3>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto mb-4">{{ __('modules.expenses.empty_desc') }}</p>
                    <a href="{{ route('expenses.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-rose-500 hover:bg-rose-600 text-white font-bold text-xs transition">
                        {{ __('modules.expenses.empty_cta') }}
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs text-slate-400 uppercase bg-[#0F172A]/70 border-b border-slate-800">
                            <tr>
                                <th class="py-3.5 px-5">{{ __('modules.date') }}</th>
                                <th class="py-3.5 px-5">{{ __('modules.expenses.category') }}</th>
                                <th class="py-3.5 px-5">{{ __('modules.amount_rp') }}</th>
                                <th class="py-3.5 px-5">{{ __('modules.expenses.payment_method') }}</th>
                                <th class="py-3.5 px-5">{{ __('modules.notes') }}</th>
                                <th class="py-3.5 px-5 text-right">{{ __('modules.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @foreach ($expenses as $exp)
                                <tr class="hover:bg-slate-900/40 transition">
                                    <td class="py-4 px-5 text-white font-semibold whitespace-nowrap">
                                        {{ $exp->date->translatedFormat('d M Y') }}
                                        <span class="text-xs text-slate-400 font-normal block">{{ $exp->date->translatedFormat('l') }}</span>
                                    </td>
                                    <td class="py-4 px-5 whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-800 text-xs text-white">
                                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $exp->category->color ?? '#10B981' }}"></span>
                                            <span class="font-medium">{{ $exp->category->name ?? 'Lainnya' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-5 whitespace-nowrap">
                                        <span class="text-sm font-bold text-rose-400">
                                            -Rp {{ number_format($exp->amount, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 whitespace-nowrap">
                                        @if ($exp->payment_method === 'saldo_maxim')
                                            <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                                {{ __('modules.expenses.app_balance') }}
                                            </span>
                                        @elseif ($exp->payment_method === 'bank')
                                            <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-purple-500/10 text-purple-400 border border-purple-500/20">
                                                {{ __('modules.expenses.bank_short') }}
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                                {{ __('modules.expenses.cash_short') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-slate-400 text-xs max-w-xs truncate">
                                        {{ $exp->notes ?? '-' }}
                                    </td>
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-3">
                                            <a href="{{ route('expenses.edit', $exp) }}" class="text-xs font-semibold text-slate-300 hover:text-emerald-400 transition">
                                                {{ __('modules.edit') }}
                                            </a>
                                            <form action="{{ route('expenses.destroy', $exp) }}" method="POST" onsubmit="return confirm('{{ __('modules.expenses.confirm_delete') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-rose-400 hover:text-rose-300 transition">
                                                    {{ __('modules.delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($expenses->hasPages())
                    <div class="p-4 border-t border-slate-800/80 bg-[#0F172A]/40">
                        {{ $expenses->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
