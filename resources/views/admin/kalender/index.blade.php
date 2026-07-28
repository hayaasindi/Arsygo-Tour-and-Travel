@extends('admin.layout.layout')

@section('content')

<div class="space-y-7">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 border-b border-gray-100 pb-6">
        <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-bg text-brand-accent text-xs font-semibold uppercase tracking-wider">
                Kalender Kegiatan Kami
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold tracking-tight text-brand-dark mt-2">
                Event Calendar
            </h1>
            <p class="text-brand-muted text-sm mt-1">
                Kelola jadwal event perjalanan, kuota peserta, waktu pelaksanaan, harga, dan dokumentasi event.
            </p>
        </div>

        <div>
            <a href="{{ route('admin.kalender.create') }}" 
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-accent hover:bg-brand-dark text-white text-sm font-semibold transition duration-200 shadow-sm cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Event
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

    <!-- TABLE CONTROLS & INFO -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-brand-dark">Daftar Agenda</h2>
            <p class="text-xs text-brand-muted">Menampilkan semua event terjadwal.</p>
        </div>
        
        <!-- Search bar (decorative, styled consistently) -->
        <div class="relative w-full md:w-80">
            <input
                type="text"
                placeholder="Cari event..."
                class="w-full h-11 pl-10 pr-4 rounded-xl border border-gray-200 bg-white text-xs text-brand-text placeholder:text-brand-muted focus:outline-none focus:border-brand-accent focus:ring-1 focus:ring-brand-accent transition duration-200">
            <i data-lucide="search" class="w-4 h-4 text-brand-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
        </div>
    </div>

    <!-- TABLE CONTAINER (Flat & Clean border system) -->
    <div class="border border-gray-100 rounded-2xl overflow-hidden bg-white">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left min-w-[1100px]">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-100">
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted w-24">
                            Gambar
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted w-24">
                            Bulan
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Judul Agenda
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Tanggal
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Harga Tiket
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Waktu
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Lokasi
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted text-center w-20">
                            Slot
                        </th>
                        <th class="px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-brand-muted w-28">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($events as $event)
                        <tr class="hover:bg-slate-50/40 transition duration-150">
                            
                            <!-- GAMBAR -->
                            <td class="px-5 py-4">
                                @if($event->image)
                                    <div class="w-16 h-12 rounded-xl overflow-hidden border border-gray-100">
                                        <img src="{{ asset('storage/'.$event->image) }}" class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <span class="text-xs text-brand-muted italic">No Image</span>
                                @endif
                            </td>

                            <!-- MONTH -->
                            <td class="px-5 py-4 text-sm font-semibold text-brand-accent">
                                {{ $event->month }}
                            </td>

                            <!-- TITLE -->
                            <td class="px-5 py-4 font-semibold text-brand-dark text-sm">
                                {{ $event->title }}
                            </td>

                            <!-- DATE -->
                            <td class="px-5 py-4 text-sm text-slate-700">
                                {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}
                            </td>

                            <!-- PRICE -->
                            <td class="px-5 py-4">
                                <span class="text-sm font-bold text-emerald-700 bg-emerald-50 border border-emerald-100/50 px-2.5 py-1 rounded-lg">
                                    Rp {{ number_format($event->price, 0, ',', '.') }}
                                </span>
                            </td>

                            <!-- TIME -->
                            <td class="px-5 py-4 text-xs text-slate-600 font-medium">
                                {{ $event->time }}
                            </td>

                            <!-- LOCATION -->
                            <td class="px-5 py-4 text-xs text-slate-600 font-medium">
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-brand-muted"></i>
                                    {{ $event->location }}
                                </span>
                            </td>

                            <!-- SLOTS -->
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100 text-brand-text text-xs font-semibold">
                                    {{ $event->slots }}
                                </span>
                            </td>

                            <!-- ACTIONS -->
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- EDIT -->
                                    <a href="{{ route('admin.kalender.edit', $event->id) }}" 
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/50 text-xs font-semibold transition cursor-pointer"
                                       title="Edit">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </a>

                                    <!-- DELETE -->
                                    <form action="{{ route('admin.kalender.delete', $event->id) }}" method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus event kalender ini?')" 
                                          class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-red-600 bg-red-50 hover:bg-red-100 border border-red-200/50 transition cursor-pointer"
                                            title="Delete">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 rounded-full bg-slate-50 flex items-center justify-center mb-3 text-slate-400">
                                        <i data-lucide="calendar" class="w-6 h-6"></i>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-700">Tidak ada event</h3>
                                    <p class="text-xs text-slate-400 mt-1">Data event kalender kegiatan akan tampil di sini setelah ditambahkan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
