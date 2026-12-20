<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Kategori Pengeluaran</h1>
                <p class="text-xs text-slate-400">Atur kategori biaya operasional (Bensin, Makan, Program Fokus, Turbo, dll)</p>
            </div>
            <a href="{{ route('categories.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-500/20 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Kategori</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($categories as $category)
                <div class="bg-[#1E293B] border border-slate-800/80 rounded-2xl p-5 shadow-sm hover:border-slate-700 transition flex flex-col justify-between gap-4">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-4 h-4 rounded-full shrink-0 shadow-sm" style="background-color: {{ $category->color ?? '#10B981' }}"></span>
                            <div>
                                <h3 class="text-base font-bold text-white">{{ $category->name }}</h3>
                                <p class="text-xs text-slate-400">{{ $category->expenses_count ?? $category->expenses()->count() }} catatan pengeluaran</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800/80">
                        <a href="{{ route('categories.edit', $category) }}" class="text-xs font-semibold text-slate-300 hover:text-emerald-400 transition">
                            Edit
                        </a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-400 hover:text-rose-300 transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
