@extends('admin.layout.layout')

@section('title', 'Bookings')

@section('content')

<div
    x-data="{
        statusFilter: 'all'
    }"
    class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-100 pb-5">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-dark">Booking Dashboard</h1>
            <p class="text-brand-muted text-xs mt-1">Pantau reservasi paket open trip, ubah status persetujuan, dan verifikasi bukti pembayaran customer.</p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <div class="bg-white border border-gray-200/80 px-4 py-2.5 rounded-xl flex items-center gap-3">
                <span class="text-[10px] uppercase tracking-wider font-bold text-brand-muted">Total Booking</span>
                <span class="text-lg font-bold text-brand-dark leading-none">{{ count($bookings) }}</span>
            </div>
            <div class="bg-emerald-50 border border-emerald-100 px-4 py-2.5 rounded-xl flex items-center gap-3">
                <span class="text-[10px] uppercase tracking-wider font-bold text-emerald-800/80">Approved</span>
                <span class="text-lg font-bold text-emerald-700 leading-none">{{ $bookings->where('status', 'approved')->count() }}</span>
            </div>
        </div>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="flex items-center gap-3 p-4 rounded-xl border border-emerald-100 bg-emerald-50 text-emerald-800 text-sm">
            <i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0 text-emerald-600"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <!-- MAIN CARD WRAPPER -->
    <div class="bg-white border border-gray-200/60 rounded-xl p-6 shadow-sm space-y-6">
        
        <!-- FILTER & SEARCH SECTION -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-2 border-b border-gray-100/85">
            <div class="space-y-2">
                <p class="text-[10px] font-bold uppercase tracking-wider text-brand-muted">
                    Filter Status Booking
                </p>
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        @click="statusFilter = 'all'"
                        :class="statusFilter === 'all'
                        ? 'bg-brand-accent text-white border-brand-accent'
                        : 'bg-white text-brand-text border-gray-200 hover:bg-gray-50'"
                        class="h-8 px-3.5 rounded-lg text-xs font-semibold border transition duration-150 cursor-pointer">
                        Semua Status
                    </button>

                    <button
                        @click="statusFilter = 'pending'"
                        :class="statusFilter === 'pending'
                        ? 'bg-brand-accent text-white border-brand-accent'
                        : 'bg-amber-50/55 text-amber-700 border-amber-200/50 hover:bg-amber-100/55'"
                        class="h-8 px-3.5 rounded-lg text-xs font-semibold border transition duration-150 cursor-pointer">
                        Pending
                    </button>

                    <button
                        @click="statusFilter = 'approved'"
                        :class="statusFilter === 'approved'
                        ? 'bg-emerald-600 text-white border-emerald-600'
                        : 'bg-emerald-50/50 text-emerald-700 border-emerald-200/50 hover:bg-emerald-100/55'"
                        class="h-8 px-3.5 rounded-lg text-xs font-semibold border transition duration-150 cursor-pointer">
                        Approved
                    </button>

                    <button
                        @click="statusFilter = 'rejected'"
                        :class="statusFilter === 'rejected'
                        ? 'bg-red-600 text-white border-red-600'
                        : 'bg-red-50/50 text-red-700 border-red-200/50 hover:bg-red-100/55'"
                        class="h-8 px-3.5 rounded-lg text-xs font-semibold border transition duration-150 cursor-pointer">
                        Rejected
                    </button>
                </div>
            </div>

            <div class="relative w-full lg:w-80">
                <input
                    type="text"
                    placeholder="Cari booking..."
                    class="w-full h-10 pl-10 pr-4 rounded-lg border border-gray-200 bg-white text-xs text-brand-text placeholder:text-gray-400 focus:outline-none focus:border-brand-accent focus:ring-1 focus:ring-brand-accent transition duration-200">
                <i data-lucide="search" class="w-4 h-4 text-brand-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            </div>
        </div>

        <!-- TABLE AREA -->
        <div class="overflow-x-auto border border-gray-100 rounded-lg">
            <table class="w-full border-collapse text-left min-w-[1500px]">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-100">
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Customer
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Email
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Trip
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Participants
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Trip Date
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Price / Pax
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Total Payment
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Proof
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Notes
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Created
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Status
                        </th>
                        <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-gray-500">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($bookings as $booking)
                        <tr
                            x-show="statusFilter === 'all' || '{{ strtolower($booking->status) }}' === statusFilter"
                            x-transition
                            class="hover:bg-[#FAF9F6] transition duration-150">

                            <!-- CUSTOMER -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-[#FAF9F6] border border-brand-accent/20 text-brand-accent flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr($booking->nama, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-brand-text text-sm leading-tight">
                                            {{ $booking->nama }}
                                        </h4>
                                        <p class="text-[11px] text-brand-muted mt-0.5">
                                            {{ $booking->telepon }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- EMAIL -->
                            <td class="px-5 py-4">
                                <span class="text-xs text-gray-600">{{ $booking->email }}</span>
                            </td>

                            <!-- TRIP -->
                            <td class="px-5 py-4">
                                <div>
                                    <p class="text-xs font-semibold text-brand-text leading-tight">
                                        {{ $booking->trip_name }}
                                    </p>
                                    <p class="text-[9px] text-brand-accent font-bold uppercase tracking-wider mt-0.5">
                                        Open Trip
                                    </p>
                                </div>
                            </td>

                            <!-- PARTICIPANTS -->
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-50 border border-gray-200 text-brand-text text-[10px] font-semibold">
                                    {{ $booking->jumlah_peserta }} Orang
                                </span>
                            </td>

                            <!-- TRIP DATE -->
                            <td class="px-5 py-4">
                                <span class="text-xs text-brand-text font-medium">
                                    {{ \Carbon\Carbon::parse($booking->tanggal)->format('d M Y') }}
                                </span>
                            </td>

                            <!-- PRICE PER PAX -->
                            <td class="px-5 py-4">
                                <span class="text-xs text-gray-600 font-medium">
                                    Rp {{ number_format($booking->harga_per_orang, 0, ',', '.') }}
                                </span>
                            </td>

                            <!-- TOTAL PAYMENT -->
                            <td class="px-5 py-4">
                                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-100/50 px-2.5 py-1 rounded-lg">
                                    Rp {{ number_format($booking->total_bayar, 0, ',', '.') }}
                                </span>
                            </td>

                            <!-- PROOF -->
                            <td class="px-5 py-4">
                                @if($booking->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $booking->bukti_pembayaran) }}"
                                       target="_blank"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-brand-accent bg-[#FAF9F6] hover:bg-brand-accent/10 border border-brand-accent/20 text-[10px] font-semibold transition">
                                        <i data-lucide="eye" class="w-3 h-3"></i>
                                        Bukti
                                    </a>
                                @else
                                    <span class="text-[10px] text-brand-muted font-medium">Belum ada</span>
                                @endif
                            </td>

                            <!-- NOTES (Collapsible preserved) -->
                            <td class="px-5 py-4 max-w-[200px]">
                                @if(strlen($booking->catatan ?? '') > 5)
                                    <div x-data="{ expanded: false }" class="space-y-1">
                                        <p x-bind:class="expanded ? '' : 'line-clamp-2'"
                                           class="text-[11px] leading-relaxed text-brand-muted">
                                            {{ $booking->catatan }}
                                        </p>
                                        <button @click="expanded = !expanded"
                                                class="text-brand-accent hover:text-brand-dark text-[9px] font-bold transition cursor-pointer">
                                            <span x-show="!expanded">Tampilkan</span>
                                            <span x-show="expanded">Sembunyikan</span>
                                        </button>
                                    </div>
                                @else
                                    <span class="text-xs text-brand-muted">-</span>
                                @endif
                            </td>

                            <!-- CREATED AT -->
                            <td class="px-5 py-4">
                                <div class="text-[11px]">
                                    <p class="font-medium text-slate-700">
                                        {{ $booking->created_at->format('d M Y') }}
                                    </p>
                                    <p class="text-brand-muted mt-0.5">
                                        {{ $booking->created_at->format('H:i') }}
                                    </p>
                                </div>
                            </td>

                            <!-- STATUS SELECT (Auto-submit preserved) -->
                            <td class="px-5 py-4">
                                <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <select
                                        name="status"
                                        onchange="this.form.submit()"
                                        class="h-8 px-2 rounded-lg border text-[10px] font-semibold outline-none transition duration-150 cursor-pointer
                                        @if($booking->status == 'approved')
                                        text-emerald-700 bg-emerald-50 border-emerald-200/60
                                        @elseif($booking->status == 'pending')
                                        text-amber-700 bg-amber-50 border-amber-200/60
                                        @else
                                        text-red-700 bg-red-50 border-red-200/60
                                        @endif">
                                        <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>
                                        <option value="approved" {{ $booking->status == 'approved' ? 'selected' : '' }}>
                                            Approved
                                        </option>
                                        <option value="rejected" {{ $booking->status == 'rejected' ? 'selected' : '' }}>
                                            Rejected
                                        </option>
                                    </select>
                                </form>
                            </td>

                            <!-- ACTION (Delete preserved) -->
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center">
                                    <form
                                        action="{{ route('admin.bookings.destroy', $booking->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus booking ini?')">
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
                            <td colspan="12" class="py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center mb-3 text-gray-400">
                                        <i data-lucide="calendar" class="w-5 h-5"></i>
                                    </div>
                                    <h3 class="text-sm font-semibold text-slate-700">Tidak ada booking</h3>
                                    <p class="text-xs text-slate-400 mt-1">Data pendaftaran tour akan tampil di sini.</p>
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