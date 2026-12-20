@php
    /** @var \App\Models\MaximWalletSetting $setting */
    /** @var int $currentBalance */
    /** @var int $totalIncoming */
    /** @var int $totalOutgoing */
    /** @var \Illuminate\Pagination\LengthAwarePaginator<\App\Models\MaximWalletTransaction> $transactions */

    $typeMeta = [
        'topup' => [
            'label' => __('modules.wallet.btn_topup'),
            'desc' => __('modules.wallet.type_topup_desc'),
            'sign' => '+',
            'is_plus' => true,
        ],
        'expense' => [
            'label' => __('modules.wallet.guide_usage_title'),
            'desc' => __('modules.wallet.type_expense_desc'),
            'sign' => '-',
            'is_plus' => false,
        ],
        'refund' => [
            'label' => __('modules.wallet.refund_title'),
            'desc' => __('modules.wallet.type_refund_desc'),
            'sign' => '+',
            'is_plus' => true,
        ],
        'adjustment' => [
            'label' => __('modules.wallet.adjust_title'),
            'desc' => __('modules.wallet.type_adjust_desc'),
            'sign' => '-',
            'is_plus' => false,
        ],
        'initial' => [
            'label' => __('modules.wallet.type_initial_label'),
            'desc' => __('modules.wallet.type_initial_desc'),
            'sign' => '+',
            'is_plus' => true,
        ],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">{{ __('modules.wallet.title') }}</h1>
            <p class="text-[11px] sm:text-xs text-slate-400">{{ __('modules.wallet.subtitle') }}</p>
        </div>
    </x-slot>

    <div class="space-y-6"
         x-data="{
            modalOpen: {{ $errors->any() ? 'true' : 'false' }},
            moreOpen: false,
            txType: '{{ old('type', 'topup') }}',
            meta: {
                topup: {
                    title: @json(__('modules.wallet.btn_topup')),
                    subtitle: @json(__('modules.wallet.modal_topup_sub')),
                    badge: @json(__('modules.wallet.modal_topup_badge')),
                    isPlus: true,
                    placeholder: @json(__('modules.wallet.modal_topup_ph'))
                },
                expense: {
                    title: @json(__('modules.wallet.guide_usage_title')),
                    subtitle: @json(__('modules.wallet.modal_expense_sub')),
                    badge: @json(__('modules.wallet.modal_expense_badge')),
                    isPlus: false,
                    placeholder: @json(__('modules.wallet.modal_expense_ph'))
                },
                refund: {
                    title: @json(__('modules.wallet.refund_title')),
                    subtitle: @json(__('modules.wallet.modal_refund_sub')),
                    badge: @json(__('modules.wallet.modal_refund_badge')),
                    isPlus: true,
                    placeholder: @json(__('modules.wallet.modal_refund_ph'))
                },
                adjustment: {
                    title: @json(__('modules.wallet.adjust_title')),
                    subtitle: @json(__('modules.wallet.modal_adjust_sub')),
                    badge: @json(__('modules.wallet.modal_adjust_badge')),
                    isPlus: false,
                    placeholder: @json(__('modules.wallet.modal_adjust_ph'))
                }
            },
            openModal(type) {
                this.txType = type;
                this.moreOpen = false;
                this.modalOpen = true;
            }
         }"
         @keydown.escape.window="modalOpen = false; moreOpen = false">

        <!-- HERO BALANCE & ACTION CARD -->
        <div class="saas-card rounded-2xl p-6 sm:p-8 relative overflow-hidden">
            <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-amber-500/10 blur-3xl pointer-events-none"></div>

            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative">
                <div>
                    <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[11px] font-bold uppercase tracking-wider mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                        <span>{{ __('modules.wallet.current_badge') }}</span>
                    </div>

                    <div class="text-4xl sm:text-5xl font-extrabold {{ $currentBalance >= 0 ? 'text-white' : 'text-rose-400' }} tabular-nums-currency tracking-tight">
                        Rp {{ number_format($currentBalance, 0, ',', '.') }}
                    </div>

                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mt-4 text-xs text-slate-400">
                        <div class="flex items-center gap-1.5">
                            <span>{{ __('modules.wallet.initial_balance') }}</span>
                            <span class="font-bold text-slate-200 tabular-nums-currency">Rp {{ number_format($setting->initial_balance, 0, ',', '.') }}</span>
                        </div>
                        <span class="text-slate-700 hidden sm:inline">&bull;</span>
                        <div class="flex items-center gap-1.5">
                            <span>{{ __('modules.wallet.incoming') }}</span>
                            <span class="font-bold text-emerald-400 tabular-nums-currency">+ Rp {{ number_format($totalIncoming, 0, ',', '.') }}</span>
                        </div>
                        <span class="text-slate-700 hidden sm:inline">&bull;</span>
                        <div class="flex items-center gap-1.5">
                            <span>{{ __('modules.wallet.outgoing') }}</span>
                            <span class="font-bold text-rose-400 tabular-nums-currency">- Rp {{ number_format($totalOutgoing, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Primary Action Buttons + Transaksi Lainnya Dropdown -->
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <button type="button" @click="openModal('topup')"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-500/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>{{ __('modules.wallet.btn_topup') }}</span>
                    </button>

                    <button type="button" @click="openModal('expense')"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/30 text-rose-300 hover:text-white font-bold text-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
                        </svg>
                        <span>{{ __('modules.wallet.btn_usage') }}</span>
                    </button>

                    <div class="relative" @click.away="moreOpen = false">
                        <button type="button" @click="moreOpen = !moreOpen"
                                class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700/80 text-slate-200 font-semibold text-sm transition">
                            <span>{{ __('modules.wallet.btn_more') }}</span>
                            <svg class="w-4 h-4 text-slate-400 transition-transform" :class="moreOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="moreOpen"
                             x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-64 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-2xl p-2 z-30">
                            <button type="button" @click="openModal('refund')"
                                    class="w-full text-left px-3 py-2.5 rounded-xl hover:bg-slate-800/80 transition flex items-start gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-emerald-500/15 text-emerald-400 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">+</span>
                                <div>
                                    <p class="text-xs font-bold text-white">{{ __('modules.wallet.refund_title') }}</p>
                                    <p class="text-[11px] text-slate-400">{{ __('modules.wallet.refund_sub') }}</p>
                                </div>
                            </button>
                            <button type="button" @click="openModal('adjustment')"
                                    class="w-full text-left px-3 py-2.5 rounded-xl hover:bg-slate-800/80 transition flex items-start gap-2.5 mt-1">
                                <span class="w-6 h-6 rounded-lg bg-amber-500/15 text-amber-400 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">-</span>
                                <div>
                                    <p class="text-xs font-bold text-white">{{ __('modules.wallet.adjust_title') }}</p>
                                    <p class="text-[11px] text-slate-400">{{ __('modules.wallet.adjust_sub') }}</p>
                                </div>
                            </button>
                            <div class="border-t border-slate-800 my-1.5"></div>
                            <a href="{{ route('settings.index') }}"
                               class="w-full text-left px-3 py-2 rounded-xl hover:bg-slate-800/80 transition flex items-center justify-between text-xs text-slate-300 font-medium">
                                <span>{{ __('modules.wallet.set_initial') }}</span>
                                <span class="text-slate-500">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- QUICK GUIDE STRIP FOR BEGINNERS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="saas-card rounded-xl p-3.5 flex items-start gap-3">
                <span class="w-7 h-7 rounded-lg bg-emerald-500/15 text-emerald-400 font-extrabold text-sm flex items-center justify-center shrink-0">+</span>
                <div>
                    <p class="text-xs font-bold text-white">{{ __('modules.wallet.btn_topup') }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">{{ __('modules.wallet.guide_topup_desc') }}</p>
                </div>
            </div>
            <div class="saas-card rounded-xl p-3.5 flex items-start gap-3">
                <span class="w-7 h-7 rounded-lg bg-rose-500/15 text-rose-400 font-extrabold text-sm flex items-center justify-center shrink-0">-</span>
                <div>
                    <p class="text-xs font-bold text-white">{{ __('modules.wallet.guide_usage_title') }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">{{ __('modules.wallet.guide_usage_desc') }}</p>
                </div>
            </div>
            <div class="saas-card rounded-xl p-3.5 flex items-start gap-3">
                <span class="w-7 h-7 rounded-lg bg-emerald-500/15 text-emerald-400 font-extrabold text-sm flex items-center justify-center shrink-0">+</span>
                <div>
                    <p class="text-xs font-bold text-white">{{ __('modules.wallet.refund_title') }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">{{ __('modules.wallet.guide_refund_desc') }}</p>
                </div>
            </div>
            <div class="saas-card rounded-xl p-3.5 flex items-start gap-3">
                <span class="w-7 h-7 rounded-lg bg-amber-500/15 text-amber-400 font-extrabold text-sm flex items-center justify-center shrink-0">-</span>
                <div>
                    <p class="text-xs font-bold text-white">{{ __('modules.wallet.adjust_title') }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">{{ __('modules.wallet.guide_adjust_desc') }}</p>
                </div>
            </div>
        </div>

        <!-- TRANSACTION HISTORY -->
        <div class="saas-card rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-800/80 flex items-center justify-between">
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-white">{{ __('modules.wallet.history_title') }}</h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        {{ __('modules.wallet.history_sub_pre') }} <span class="text-emerald-400 font-bold">+</span> {{ __('modules.wallet.history_sub_mid') }} <span class="text-rose-400 font-bold">-</span> {{ __('modules.wallet.history_sub_post') }}
                    </p>
                </div>
            </div>

            @if ($transactions->isEmpty())
                <div class="py-12 px-6 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-slate-800/80 text-slate-400 mx-auto flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-white mb-1">{{ __('modules.wallet.empty_title') }}</h3>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto mb-5">{{ __('modules.wallet.empty_desc') }}</p>
                    <button type="button" @click="openModal('topup')"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition">
                        {{ __('modules.wallet.empty_cta') }}
                    </button>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-[11px] text-slate-400 uppercase tracking-wider bg-slate-900/50 border-b border-slate-800/80">
                            <tr>
                                <th class="py-3.5 px-6">{{ __('modules.date') }}</th>
                                <th class="py-3.5 px-6">{{ __('modules.wallet.col_type') }}</th>
                                <th class="py-3.5 px-6">{{ __('modules.amount_rp') }}</th>
                                <th class="py-3.5 px-6">{{ __('modules.notes') }}</th>
                                <th class="py-3.5 px-6 text-right">{{ __('modules.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @foreach ($transactions as $tx)
                                @php
                                    $info = $typeMeta[$tx->type] ?? [
                                        'label' => ucfirst($tx->type),
                                        'desc' => __('modules.wallet.title'),
                                        'sign' => $tx->isIncoming() ? '+' : '-',
                                        'is_plus' => $tx->isIncoming(),
                                    ];
                                @endphp
                                <tr class="hover:bg-slate-900/40 transition">
                                    <td class="py-4 px-6 text-white font-semibold whitespace-nowrap">
                                        {{ $tx->date->translatedFormat('d M Y') }}
                                        <span class="text-[11px] text-slate-500 font-normal block">{{ $tx->date->translatedFormat('l') }}</span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-6 h-6 rounded-lg font-extrabold text-xs flex items-center justify-center shrink-0 {{ $info['is_plus'] ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/20' : 'bg-rose-500/15 text-rose-400 border border-rose-500/20' }}">
                                                {{ $info['sign'] }}
                                            </span>
                                            <div>
                                                <span class="text-xs font-bold text-white block">{{ $info['label'] }}</span>
                                                <span class="text-[11px] text-slate-400 block">{{ $info['desc'] }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 font-extrabold tabular-nums-currency whitespace-nowrap {{ $info['is_plus'] ? 'text-emerald-400' : 'text-rose-400' }}">
                                        {{ $info['sign'] }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-6 text-slate-400 text-xs max-w-xs truncate">
                                        {{ $tx->notes ?? '-' }}
                                    </td>
                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        <form action="{{ route('maxim-wallet.destroy', $tx) }}" method="POST" onsubmit="return confirm('{{ __('modules.wallet.confirm_delete') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-rose-400 hover:text-white hover:bg-rose-500/20 transition">
                                                {{ __('modules.delete') }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($transactions->hasPages())
                    <div class="px-6 py-4 border-t border-slate-800/80">
                        {{ $transactions->links() }}
                    </div>
                @endif
            @endif
        </div>

        <!-- TRANSACTION MODAL -->
        <div x-show="modalOpen"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <div @click.away="modalOpen = false"
                 class="w-full max-w-md rounded-2xl bg-[#111827] border border-slate-700/80 shadow-2xl overflow-hidden">

                <div class="px-6 py-4 border-b border-slate-800 flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider mb-1.5"
                              :class="meta[txType]?.isPlus ? 'bg-emerald-500/15 text-emerald-400' : 'bg-rose-500/15 text-rose-400'"
                              x-text="meta[txType]?.badge"></span>
                        <h3 class="text-base font-extrabold text-white" x-text="meta[txType]?.title"></h3>
                        <p class="text-xs text-slate-400 mt-0.5" x-text="meta[txType]?.subtitle"></p>
                    </div>
                    <button type="button" @click="modalOpen = false" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form action="{{ route('maxim-wallet.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="type" :value="txType">

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">{{ __('modules.date') }}</label>
                        <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}"
                               class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500"
                               required>
                        <x-input-error :messages="$errors->get('date')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">{{ __('modules.amount_rp') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-400">Rp</span>
                            <input type="number" name="amount" min="1" value="{{ old('amount') }}" placeholder="50000"
                                   class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl pl-11 pr-4 py-2.5 text-sm text-white font-bold tabular-nums-currency focus:outline-none focus:border-emerald-500"
                                   required>
                        </div>
                        <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">{{ __('modules.notes_optional') }}</label>
                        <input type="text" name="notes" value="{{ old('notes') }}" :placeholder="meta[txType]?.placeholder"
                               class="w-full bg-[#070B14] border border-slate-700/80 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                        <x-input-error :messages="$errors->get('notes')" class="mt-1" />
                    </div>

                    <div class="pt-2 flex items-center gap-2.5">
                        <button type="button" @click="modalOpen = false"
                                class="flex-1 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-xs transition">
                            {{ __('modules.cancel') }}
                        </button>
                        <button type="submit"
                                class="flex-1 py-2.5 rounded-xl font-bold text-xs transition shadow-lg"
                                :class="meta[txType]?.isPlus ? 'bg-emerald-500 hover:bg-emerald-400 text-slate-950 shadow-emerald-500/20' : 'bg-rose-500 hover:bg-rose-400 text-white shadow-rose-500/20'">
                            {{ __('modules.wallet.save_tx') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
