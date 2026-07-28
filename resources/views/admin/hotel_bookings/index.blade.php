@extends('admin.layout.layout')

@section('content')

<div class="space-y-7">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 border-b border-gray-100 pb-6">
        <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-bg text-brand-accent text-xs font-semibold uppercase tracking-wider">
                Reservasi Hotel Mitra
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold tracking-tight text-brand-dark mt-2">
                Hotel Bookings
            </h1>
            <p class="text-brand-muted text-sm mt-1">
                Tinjau pemesanan kamar hotel oleh customer, detail check-in, check-out, dan status pembayaran.
            </p>
        </div>
    </div>

    <!-- TABLE CONTROLS & SEARCH -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-brand-dark">Daftar Reservasi</h2>
            <p class="text-xs text-brand-muted">Manajemen detail check-in dan validasi bukti pembayaran.</p>
        </div>
        
        <!-- Search bar (decorative, styled consistently) -->
        <div class="relative w-full md:w-80">
            <input
                type="text"
                placeholder="Cari reservasi hotel..."
                class="w-full h-11 pl-10 pr-4 rounded-xl border border-gray-200 bg-white text-xs text-brand-text placeholder:text-brand-muted focus:outline-none focus:border-brand-accent focus:ring-1 focus:ring-brand-accent transition duration-200">
            <i data-lucide="search" class="w-4 h-4 text-brand-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
        </div>
    </div>

    <!-- TABLE CONTAINER (Flat & Clean border system) -->
    <div class="border border-gray-100 rounded-2xl overflow-hidden bg-white">
        <div class="overflow-x-auto">
            <table id="bookingTable" class="w-full border-collapse text-left text-sm text-gray-700 min-w-[1550px]">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-100">
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Hotel
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Nama Pemesan
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Kontak / Email
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Check In
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Check Out
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Tipe Kamar
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted max-w-[150px]">
                            Catatan
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Status
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Metode
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Jumlah
                        </th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-brand-muted">
                            Bukti
                        </th>
                        <th class="px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-brand-muted w-36">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach($bookings as $booking)
                        <tr class="hover:bg-slate-50/40 transition duration-150">
                            
                            <!-- HOTEL -->
                            <td class="px-5 py-4 font-semibold text-brand-dark">
                                {{ $booking->hotel->nama ?? '-' }}
                            </td>

                            <!-- NAMA -->
                            <td class="px-5 py-4 font-medium text-brand-text">
                                {{ $booking->nama }}
                            </td>

                            <!-- KONTAK -->
                            <td class="px-5 py-4">
                                <div class="text-xs">
                                    <p class="font-medium text-slate-700">{{ $booking->telepon }}</p>
                                    <p class="text-brand-muted mt-0.5">{{ $booking->email }}</p>
                                </div>
                            </td>

                            <!-- CHECK IN -->
                            <td class="px-5 py-4 text-xs font-medium text-brand-dark">
                                {{ $booking->check_in }}
                            </td>

                            <!-- CHECK OUT -->
                            <td class="px-5 py-4 text-xs font-medium text-brand-dark">
                                {{ $booking->check_out }}
                            </td>

                            <!-- TIPE KAMAR -->
                            <td class="px-5 py-4 text-xs font-medium text-brand-muted">
                                {{ $booking->tipe_kamar }}
                            </td>

                            <!-- CATATAN -->
                            <td class="px-5 py-4 max-w-[150px]">
                                @if(strlen($booking->catatan ?? '') > 5)
                                    <div class="text-xs leading-relaxed">
                                        <span id="note-{{ $booking->id }}" class="block overflow-hidden" style="max-height:3em;">
                                            {{ Str::limit($booking->catatan, 100) }}
                                        </span>
                                        <button onclick="toggleReadMore({{ $booking->id }})" class="text-brand-accent hover:text-brand-dark font-bold underline mt-1 transition cursor-pointer">
                                            Selengkapnya
                                        </button>
                                    </div>
                                @else
                                    <span class="text-xs text-brand-muted">{{ $booking->catatan ?? '-' }}</span>
                                @endif
                            </td>

                            <!-- STATUS -->
                            <td class="px-5 py-4">
                                @if($booking->status == 'approved')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-medium border border-emerald-100">
                                        Approved
                                    </span>
                                @elseif($booking->status == 'pending')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-medium border border-amber-100">
                                        Pending
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-medium border border-red-100">
                                        Cancelled
                                    </span>
                                @endif
                            </td>

                            <!-- METHOD -->
                            <td class="px-5 py-4 text-xs text-slate-700 font-medium">
                                {{ $booking->payment_method ?? '-' }}
                            </td>

                            <!-- JUMLAH -->
                            <td class="px-5 py-4 text-xs font-bold text-slate-900">
                                {{ $booking->payment_amount ? 'Rp ' . number_format($booking->payment_amount, 0, ',', '.') : '-' }}
                            </td>

                            <!-- PROOF -->
                            <td class="px-5 py-4">
                                @if($booking->payment_proof)
                                    <a href="{{ asset('storage/payment_proof/' . $booking->payment_proof) }}" 
                                       target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-brand-accent bg-brand-bg hover:bg-brand-accent/15 border border-brand-accent/20 text-xs font-semibold transition">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        Bukti
                                    </a>
                                @else
                                    <span class="text-xs text-brand-muted">-</span>
                                @endif
                            </td>

                            <!-- ACTIONS -->
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- EDIT -->
                                    <a href="{{ route('admin.hotel-bookings.edit', $booking->id) }}" 
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/50 transition cursor-pointer"
                                       title="Edit">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>

                                    <!-- DELETE -->
                                    <form action="{{ route('admin.hotel-bookings.destroy', $booking->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus booking hotel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-red-600 bg-red-50 hover:bg-red-100 border border-red-200/50 transition cursor-pointer"
                                                title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>

                                    <!-- UPDATE PAYMENT -->
                                    <a href="{{ route('admin.hotel-bookings.payment', $booking->id) }}"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-brand-accent bg-brand-bg hover:bg-brand-accent/15 border border-brand-accent/20 transition cursor-pointer"
                                       title="Update Pembayaran">
                                        <i data-lucide="credit-card" class="w-4 h-4"></i>
                                    </a>
                                </div>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-100 flex justify-start">
            {{ $bookings->onEachSide(1)->links('pagination.custom-amber') }}
        </div>
    </div>

</div>

<script>
function toggleReadMore(id) {
    const note = document.getElementById('note-' + id);
    note.style.maxHeight = (note.style.maxHeight === "none") ? "3em" : "none";
}
</script>
@endsection
