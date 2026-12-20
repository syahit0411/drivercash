@php
    /** @var \Illuminate\Pagination\LengthAwarePaginator<\App\Models\IncomeEntry> $incomes */
    /** @var int $totalPeriodIncome */
    /** @var int $totalPeriodOrders */
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">{{ __('modules.incomes.title') }}</h1>
                <p class="text-xs text-slate-400">{{ __('modules.incomes.subtitle') }}</p>
            </div>
            <a href="{{ route('incomes.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-500/20 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>{{ __('modules.incomes.add_btn') }}</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Summary Cards for Filtered Period -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-[#1E293B] border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">{{ __('modules.incomes.total_period') }}</span>
                <span class="text-2xl font-bold text-emerald-400">Rp {{ number_format($totalPeriodIncome, 0, ',', '.') }}</span>
            </div>
            <div class="bg-[#1E293B] border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">{{ __('modules.incomes.total_orders') }}</span>
                <span class="text-2xl font-bold text-white">{{ number_format($totalPeriodOrders) }} {{ __('modules.order_unit') }}</span>
            </div>
            <div class="bg-[#1E293B] border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">{{ __('modules.incomes.col_avg') }}</span>
                <span class="text-2xl font-bold text-teal-300">
                    Rp {{ $totalPeriodOrders > 0 ? number_format(round($totalPeriodIncome / $totalPeriodOrders), 0, ',', '.') : '0' }}
                </span>
            </div>
        </div>

        <!-- Filter & Search Card -->
        <div class="bg-[#1E293B] border border-slate-800/80 rounded-2xl p-5 shadow-sm">
            <form method="GET" action="{{ route('incomes.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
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
                    <label class="block text-xs font-semibold text-slate-400 mb-1">{{ __('modules.incomes.search_notes') }}</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('modules.incomes.search_placeholder') }}" 
                           class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 py-2 px-4 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-xs transition">
                        {{ __('modules.filter') }}
                    </button>
                    @if (request()->hasAny(['start_date', 'end_date', 'search']))
                        <a href="{{ route('incomes.index') }}" class="py-2 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 text-xs transition" title="{{ __('modules.reset') }}">
                            {{ __('modules.reset') }}
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Incomes Table Card -->
        <div class="bg-[#1E293B] border border-slate-800/80 rounded-2xl shadow-sm overflow-hidden">
            @if ($incomes->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-slate-800/80 text-slate-400 mx-auto flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-white mb-1">{{ __('modules.incomes.empty_title') }}</h3>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto mb-4">{{ __('modules.incomes.empty_desc') }}</p>
                    <a href="{{ route('incomes.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-xs transition">
                        {{ __('modules.incomes.empty_cta') }}
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs text-slate-400 uppercase bg-[#0F172A]/70 border-b border-slate-800">
                            <tr>
                                <th class="py-3.5 px-5">{{ __('modules.incomes.col_date') }}</th>
                                <th class="py-3.5 px-5">{{ __('modules.incomes.col_orders') }}</th>
                                <th class="py-3.5 px-5">{{ __('modules.incomes.col_income') }}</th>
                                <th class="py-3.5 px-5">{{ __('modules.incomes.col_avg') }}</th>
                                <th class="py-3.5 px-5">{{ __('modules.incomes.col_notes') }}</th>
                                <th class="py-3.5 px-5 text-right">{{ __('modules.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @foreach ($incomes as $inc)
                                <tr class="hover:bg-slate-900/40 transition">
                                    <td class="py-4 px-5 text-white font-semibold whitespace-nowrap">
                                        {{ $inc->date->translatedFormat('d F Y') }}
                                        <span class="text-xs text-slate-400 font-normal block">{{ $inc->date->translatedFormat('l') }}</span>
                                    </td>
                                    <td class="py-4 px-5 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-800 text-slate-200 border border-slate-700">
                                            {{ $inc->total_orders }} {{ __('modules.order_unit') }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 whitespace-nowrap">
                                        <span class="text-sm font-bold text-emerald-400">
                                            +Rp {{ number_format($inc->total_income, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 text-slate-300 text-xs whitespace-nowrap">
                                        Rp {{ $inc->total_orders > 0 ? number_format(round($inc->total_income / $inc->total_orders), 0, ',', '.') : '0' }}
                                    </td>
                                    <td class="py-4 px-5 text-slate-400 text-xs max-w-xs truncate">
                                        {{ $inc->notes ?? '-' }}
                                    </td>
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-3">
                                            <a href="{{ route('incomes.edit', $inc) }}" class="text-xs font-semibold text-slate-300 hover:text-emerald-400 transition">
                                                {{ __('modules.edit') }}
                                            </a>
                                            <form action="{{ route('incomes.destroy', $inc) }}" method="POST" onsubmit="return confirm('{{ __('modules.incomes.confirm_delete') }}')">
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
                @if ($incomes->hasPages())
                    <div class="p-4 border-t border-slate-800/80 bg-[#0F172A]/40">
                        {{ $incomes->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
