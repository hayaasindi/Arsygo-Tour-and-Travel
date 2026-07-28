@extends('admin.layout.layout')

@section('content')

<div class="space-y-7">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 border-b border-gray-100 pb-6">
        <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-bg text-brand-accent text-xs font-semibold uppercase tracking-wider">
                Reservasi Kendaraan Sewa
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold tracking-tight text-brand-dark mt-2">
                Transport Reservations
            </h1>
            <p class="text-brand-muted text-sm mt-1">
                Daftar penyewaan armada mobil/bus, durasi sewa, kontak penyewa, dan catatan perjalanan.
            </p>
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
            <h2 class="text-lg font-bold text-brand-dark">Daftar Penyewaan</h2>
            <p class="text-xs text-brand-muted">Menampilkan semua pemesanan armada rental aktif.</p>
        </div>
        
        <!-- Search bar (decorative, styled consistently) -->
        <div class="relative w-full md:w-80">
            <input
                type="text"
                placeholder="Cari reservasi..."
                class="w-full h-11 pl-10 pr-4 rounded-xl border border-gray-200 bg-white text-xs text-brand-text placeholder:text-brand-muted focus:outline-none focus:border-brand-accent focus:ring-1 focus:ring-brand-accent transition duration-200">
            <i data-lucide="search" class="w-4 h-4 text-brand-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
        </div>
    </div>

    <!-- TABLE CONTAINER (Flat & Clean border system) -->
    <div class="border border-gray-100 rounded-2xl overflow-hidden bg-white">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left min-w-[1000px]">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-100">
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted w-16">
                            No
                        </th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Penyewa
                        </th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Kendaraan
                        </th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Tanggal Mulai
                        </th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Durasi Sewa
                        </th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Kontak / Email
                        </th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Catatan
                        </th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-brand-muted w-24">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($reservations as $r)
                        <tr class="hover:bg-slate-50/40 transition duration-150">
                            
                            <!-- NO -->
                            <td class="px-6 py-4 text-sm text-brand-muted font-medium">
                                {{ $loop->iteration }}
                            </td>

                            <!-- PENYEWA -->
                            <td class="px-6 py-4 font-semibold text-brand-dark text-sm">
                                {{ $r->full_name }}
                            </td>

                            <!-- VEHICLE -->
                            <td class="px-6 py-4 text-sm text-slate-700">
                                <span class="font-medium text-brand-accent">{{ $r->vehicle->name ?? '-' }}</span>
                            </td>

                            <!-- DATE -->
                            <td class="px-6 py-4 text-sm text-brand-dark">
                                {{ $r->rental_date }}
                            </td>

                            <!-- DURATION -->
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-brand-text text-xs font-semibold">
                                    {{ $r->duration_days }} Hari
                                </span>
                            </td>

                            <!-- KONTAK -->
                            <td class="px-6 py-4">
                                <div class="text-xs">
                                    <p class="font-medium text-slate-700">{{ $r->phone }}</p>
                                    <p class="text-brand-muted mt-0.5">{{ $r->email }}</p>
                                </div>
                            </td>

                            <!-- CATATAN -->
                            <td class="px-6 py-4 max-w-xs text-xs text-brand-muted leading-relaxed">
                                {{ $r->notes ?? '-' }}
                            </td>

                            <!-- ACTION -->
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center">
                                    <form action="{{ route('admin.transport_reservations.destroy', $r->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus reservasi kendaraan ini?')">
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
                            <td colspan="8" class="py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 rounded-full bg-slate-50 flex items-center justify-center mb-3 text-slate-400">
                                        <i data-lucide="calendar-check" class="w-6 h-6"></i>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-700">Belum ada reservasi</h3>
                                    <p class="text-xs text-slate-400 mt-1">Data sewa kendaraan akan tampil di sini setelah dipesan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- PAGINATION -->
    <div class="pt-2 flex justify-start">
        {{ $reservations->links() }}
    </div>

</div>

@endsection
