<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('categories.index') }}" class="p-2 rounded-xl bg-slate-800 text-slate-400 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Tambah Kategori</h1>
                <p class="text-xs text-slate-400">Buat kategori baru untuk pengeluaran harian</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-md mx-auto">
        <div class="bg-[#1E293B] border border-slate-800/80 rounded-2xl p-6 shadow-sm">
            <form method="POST" action="{{ route('categories.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nama Kategori</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Servis Motor, Pulsa..."
                           class="w-full bg-[#0F172A] border border-slate-700/80 rounded-xl px-4 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 text-sm">
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                </div>

                <div>
                    <label for="color" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Warna Label</label>
                    <div class="flex items-center gap-3">
                        <input id="color" type="color" name="color" value="{{ old('color', '#10B981') }}" required
                               class="w-12 h-10 rounded-xl bg-[#0F172A] border border-slate-700 cursor-pointer">
                        <span class="text-xs text-slate-400">Pilih warna untuk identifikasi visual pada laporan & tabel.</span>
                    </div>
                    <x-input-error :messages="$errors->get('color')" class="mt-1.5" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                    <a href="{{ route('categories.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-sm transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-500/20">
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
