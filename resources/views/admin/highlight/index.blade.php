@extends('admin.layout.layout')

@section('content')

<div class="space-y-7">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 border-b border-gray-100 pb-6">
        <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-bg text-brand-accent text-xs font-semibold uppercase tracking-wider">
                Event Highlight Konten
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold tracking-tight text-brand-dark mt-2">
                Daftar Highlight
            </h1>
            <p class="text-brand-muted text-sm mt-1">
                Kelola highlight promosi, ulasan utama, atau event dokumentasi menarik yang ditampilkan pada halaman utama.
            </p>
        </div>

        <div>
            <a href="{{ route('admin.highlight.create') }}" 
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-accent hover:bg-brand-dark text-white text-sm font-semibold transition duration-200 shadow-sm cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Highlight
            </a>
        </div>
    </div>

    <!-- SUCCESS ALERT -->
    @if(session('success'))
        <div class="flex items-center gap-3 p-4 rounded-xl border border-emerald-100 bg-emerald-50 text-emerald-800 text-sm">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <!-- GRID CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($highlights as $highlight)
            <div class="border border-gray-100 rounded-2xl p-5 bg-white flex flex-col justify-between hover:border-brand-accent/25 transition duration-200">
                <div>
                    <!-- IMAGE -->
                    @if($highlight->image)
                        <div class="w-full h-44 rounded-xl overflow-hidden border border-gray-100 mb-4">
                            <img src="{{ asset('storage/'.$highlight->image) }}" 
                                 class="w-full h-full object-cover" 
                                 alt="{{ $highlight->title }}">
                        </div>
                    @else
                        <div class="w-full h-44 flex flex-col items-center justify-center bg-slate-50 text-brand-muted rounded-xl mb-4 border border-dashed border-gray-200">
                            <i data-lucide="image" class="w-6 h-6 mb-1 opacity-60"></i>
                            <span class="text-xs">No Image</span>
                        </div>
                    @endif

                    <!-- DETAILS -->
                    <h3 class="text-base font-bold text-brand-dark mb-1 leading-tight">
                        {{ $highlight->title }}
                    </h3>
                    <p class="text-brand-muted text-xs leading-relaxed line-clamp-3 mb-4">
                        {{ $highlight->description }}
                    </p>
                </div>

                <!-- ACTIONS -->
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-50">
                    <!-- EDIT -->
                    <a href="{{ route('admin.highlight.edit', $highlight->id) }}" 
                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/50 transition cursor-pointer"
                       title="Edit">
                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                    </a>

                    <!-- DELETE -->
                    <form action="{{ route('admin.highlight.destroy', $highlight->id) }}" 
                          method="POST" 
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus highlight ini?');"
                          class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-red-600 bg-red-50 hover:bg-red-100 border border-red-200/50 transition cursor-pointer"
                                title="Hapus">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-1 md:col-span-3 py-16 text-center border border-dashed border-gray-200 rounded-2xl bg-slate-50/30">
                <div class="flex flex-col items-center justify-center">
                    <div class="w-12 h-12 rounded-full bg-slate-50 flex items-center justify-center mb-3 text-slate-400">
                        <i data-lucide="sparkles" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">Belum ada highlight</h3>
                    <p class="text-xs text-slate-400 mt-1">Buat highlight konten baru untuk ditampilkan di beranda.</p>
                </div>
            </div>
        @endforelse
    </div>

</div>

@endsection
