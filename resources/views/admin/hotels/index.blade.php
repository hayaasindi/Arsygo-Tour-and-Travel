@extends('admin.layout.layout')

@section('title', 'Hotels')

@section('content')

<div class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-100 pb-5">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-dark">Hotels Dashboard</h1>
            <p class="text-brand-muted text-xs mt-1">Kelola daftar hotel mitra, perbarui informasi harga kamar, lokasi, dan detail akomodasi lainnya.</p>
        </div>
        <div>
            <a href="{{ route('admin.hotels.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-brand-accent hover:bg-brand-dark text-white text-xs font-semibold transition duration-200 shadow-sm cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Hotel
            </a>
        </div>
    </div>

    <!-- SUCCESS ALERT -->
    @if(session('success'))
        <div class="flex items-center gap-3 p-4 rounded-xl border border-emerald-100 bg-emerald-50 text-emerald-800 text-sm">
            <i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0 text-emerald-600"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <!-- MAIN CARD WRAPPER -->
    <div class="bg-white border border-gray-200/60 rounded-xl p-6 shadow-sm space-y-6">
        
        <!-- TABLE CONTROLS & STATS -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="bg-[#FAF9F6] border border-brand-accent/20 px-4 py-2 rounded-lg flex items-center gap-3">
                    <span class="text-[10px] uppercase tracking-wider font-bold text-brand-muted">Total Hotel</span>
                    <span class="text-lg font-bold text-brand-dark leading-none">{{ $hotels->count() }}</span>
                </div>
            </div>
            
            <div class="relative w-full md:w-80">
                <input
                    type="text"
                    placeholder="Cari hotel..."
                    class="w-full h-10 pl-10 pr-4 rounded-lg border border-gray-200 bg-white text-xs text-brand-text placeholder:text-gray-400 focus:outline-none focus:border-brand-accent focus:ring-1 focus:ring-brand-accent transition duration-200">
                <i data-lucide="search" class="w-4 h-4 text-brand-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            </div>
        </div>

        <!-- TABLE CONTAINER -->
        <div class="overflow-x-auto border border-gray-100 rounded-lg">
            <table class="w-full border-collapse text-left min-w-[1000px]">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-100">
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500 w-16">
                            No
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Nama Hotel
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Lokasi
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Harga / Room
                        </th>
                        <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-gray-500 w-44">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($hotels as $h)
                        <tr class="hover:bg-[#FAF9F6] transition duration-150">
                            
                            <!-- NO -->
                            <td class="px-5 py-4 text-xs text-brand-muted font-medium">
                                {{ $loop->iteration }}
                            </td>

                            <!-- HOTEL -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if($h->gambar)
                                        @php
                                            $hotelImagePath = str_replace(['public/', 'storage/'], '', $h->gambar);
                                            $hotelImageUrl = asset('storage/'.$hotelImagePath);
                                        @endphp
                            
                                        <div class="w-12 h-12 rounded-lg overflow-hidden border border-brand-accent/20 bg-[#FAF9F6]">
                                            <img src="{{ $hotelImageUrl }}"
                                                 alt="{{ $h->nama }}"
                                                 class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-[#FAF9F6] border border-brand-accent/20 text-brand-accent flex items-center justify-center">
                                            <i data-lucide="hotel" class="w-4 h-4"></i>
                                        </div>
                                    @endif
                            
                                    <div>
                                        <h4 class="font-semibold text-brand-text text-sm leading-tight">
                                            {{ $h->nama }}
                                        </h4>
                                        <p class="text-[10px] text-brand-muted mt-0.5">
                                            Akomodasi Premium
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- LOKASI -->
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-slate-50 border border-gray-200 text-brand-text text-[10px] font-semibold">
                                    <i data-lucide="map-pin" class="w-3 h-3 text-brand-muted"></i>
                                    {{ $h->lokasi }}
                                </span>
                            </td>

                            <!-- HARGA -->
                            <td class="px-5 py-4">
                                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-100/50 px-2 py-0.5 rounded-md">
                                    Rp {{ number_format($h->harga, 0, ',', '.') }}
                                </span>
                            </td>

                            <!-- ACTIONS -->
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- EDIT -->
                                    <a href="{{ route('admin.hotels.edit', $h->id) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/50 text-xs font-semibold transition cursor-pointer">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                        Edit
                                    </a>

                                    <!-- DELETE -->
                                    <form action="{{ route('admin.hotels.destroy', $h->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus hotel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-red-600 bg-red-50 hover:bg-red-100 border border-red-200/50 transition cursor-pointer"
                                            title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center mb-3 text-gray-400">
                                        <i data-lucide="hotel" class="w-5 h-5"></i>
                                    </div>
                                    <h3 class="text-sm font-semibold text-slate-700">Belum ada hotel</h3>
                                    <p class="text-xs text-slate-400 mt-1">Daftar hotel akan tampil di sini setelah ditambahkan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if($hotels->hasPages())
            <div class="pt-2">
                {{ $hotels->links() }}
            </div>
        @endif

    </div>

</div>

@endsection