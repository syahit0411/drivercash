<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('allocations.index') }}" class="p-2 rounded-xl bg-slate-800 text-slate-400 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Tambah Pos Alokasi</h1>
                <p class="text-xs text-slate-400">Buat pos penyisihan dana baru (tabungan, bensin, investasi, dll.)</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-md mx-auto"
         x-data="{ allocType: '{{ old('allocation_type', 'percentage') }}' }">

        <!-- Kategori Cepat -->
        <div class="saas-card rounded-2xl p-4 mb-4">
            <p class="text-xs font-semibold text-slate-400 mb-3">Pilih dari kategori umum:</p>
            <div class="flex flex-wrap gap-2">
                @foreach ($presets as $preset)
                    <button type="button"
                            onclick="document.getElementById('name-input').value = '{{ $preset }}'"
                            class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition border border-slate-700 hover:border-emerald-500/40">
                        {{ $preset }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="saas-card rounded-2xl p-6">
            @if ($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('allocations.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name-input" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nama Pos Alokasi</label>
                    <input id="name-input" type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Contoh: Tabungan, Dana Darurat, Bensin..."
                           class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 text-sm">
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                </div>

                <!-- Tipe Alokasi -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Metode Alokasi</label>
                    <div class="flex gap-3">
                        <label class="flex-1 flex items-center gap-2 p-3 rounded-xl border cursor-pointer transition"
                               :class="allocType === 'percentage' ? 'border-emerald-500 bg-emerald-500/5' : 'border-slate-700/80 hover:border-slate-600'">
                            <input type="radio" name="allocation_type" value="percentage" x-model="allocType"
                                   class="text-emerald-500">
                            <div>
                                <p class="text-xs font-bold text-white">Persentase</p>
                                <p class="text-[11px] text-slate-400">% dari pendapatan</p>
                            </div>
                        </label>
                        <label class="flex-1 flex items-center gap-2 p-3 rounded-xl border cursor-pointer transition"
                               :class="allocType === 'fixed' ? 'border-indigo-500 bg-indigo-500/5' : 'border-slate-700/80 hover:border-slate-600'">
                            <input type="radio" name="allocation_type" value="fixed" x-model="allocType"
                                   class="text-indigo-500">
                            <div>
                                <p class="text-xs font-bold text-white">Nominal Tetap</p>
                                <p class="text-[11px] text-slate-400">Jumlah Rp tetap</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div x-show="allocType === 'percentage'">
                    <label for="percentage" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Persentase (%)</label>
                    <div class="relative">
                        <input id="percentage" type="number" step="0.01" min="0" max="100" name="percentage"
                               value="{{ old('percentage') }}"
                               placeholder="Contoh: 20"
                               :required="allocType === 'percentage'"
                               class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl pr-10 pl-4 py-2.5 text-white focus:outline-none focus:border-emerald-500 text-sm">
                        <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-sm font-bold text-slate-400">%</span>
                    </div>
                    <x-input-error :messages="$errors->get('percentage')" class="mt-1.5" />
                </div>

                <div>
                    <label for="target_amount" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                        Target Nominal (Rp)
                        <span x-show="allocType === 'percentage'" class="text-slate-500 font-normal">(Opsional)</span>
                        <span x-show="allocType === 'fixed'" class="text-rose-400">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-400">Rp</span>
                        <input id="target_amount" type="number" min="0" name="target_amount"
                               value="{{ old('target_amount') }}"
                               placeholder="Contoh: 1000000"
                               :required="allocType === 'fixed'"
                               class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl pl-12 pr-4 py-2.5 text-white focus:outline-none focus:border-emerald-500 text-sm">
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1" x-show="allocType === 'fixed'">Jumlah tetap yang ingin disisihkan setiap bulan</p>
                    <x-input-error :messages="$errors->get('target_amount')" class="mt-1.5" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Warna</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="color" value="{{ old('color', '#10B981') }}"
                               class="w-10 h-10 rounded-lg border border-slate-700 bg-transparent cursor-pointer">
                        <span class="text-xs text-slate-400">Warna identitas pos alokasi</span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Catatan (Opsional)</label>
                    <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Keterangan atau tujuan..."
                           class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 text-sm">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                    <a href="{{ route('allocations.index') }}"
                       class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-sm transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-500/20">
                        Simpan Alokasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
