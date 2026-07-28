@extends('admin.layout.layout')

@section('title', 'Payments')

@section('content')

<div
    x-data="{
        statusFilter: 'all',
        tripFilter: 'all'
    }"
    class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-100 pb-5">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-dark">Payment Center</h1>
            <p class="text-brand-muted text-xs mt-1">Tinjau laporan pembayaran masuk, update status transaksi, dan validasi bukti pembayaran.</p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <div class="bg-white border border-gray-200/80 px-4 py-2.5 rounded-xl flex items-center gap-3">
                <span class="text-[10px] uppercase tracking-wider font-bold text-brand-muted">Total Pembayaran</span>
                <span class="text-lg font-bold text-brand-dark leading-none">{{ count($payments) }}</span>
            </div>
            <div class="bg-emerald-50 border border-emerald-100 px-4 py-2.5 rounded-xl flex items-center gap-3">
                <span class="text-[10px] uppercase tracking-wider font-bold text-emerald-800/80">Paid / Lunas</span>
                <span class="text-lg font-bold text-emerald-700 leading-none">{{ $payments->where('status', 'lunas')->count() }}</span>
            </div>
        </div>
    </div>

    <!-- MAIN CARD WRAPPER -->
    <div class="bg-white border border-gray-200/60 rounded-xl p-6 shadow-sm space-y-6">
        
        <!-- FILTER SECTION -->
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6 pb-2 border-b border-gray-100/80">
            <div class="space-y-4 flex-1">
                <!-- STATUS FILTER -->
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-brand-muted mb-2">
                        Filter Status Pembayaran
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
                            @click="statusFilter = 'lunas'"
                            :class="statusFilter === 'lunas'
                            ? 'bg-emerald-600 text-white border-emerald-600'
                            : 'bg-emerald-50/50 text-emerald-700 border-emerald-200/50 hover:bg-emerald-100/55'"
                            class="h-8 px-3.5 rounded-lg text-xs font-semibold border transition duration-150 cursor-pointer">
                            Paid / Lunas
                        </button>

                        <button
                            @click="statusFilter = 'pending'"
                            :class="statusFilter === 'pending'
                            ? 'bg-brand-accent text-white border-brand-accent'
                            : 'bg-amber-50/55 text-amber-700 border-amber-200/50 hover:bg-amber-100/55'"
                            class="h-8 px-3.5 rounded-lg text-xs font-semibold border transition duration-150 cursor-pointer">
                            Pending
                        </button>
                    </div>
                </div>

                <!-- TRIP CATEGORIES FILTER -->
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-brand-muted mb-2">
                        Filter Kategori Trip
                    </p>
                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            @click="tripFilter = 'all'"
                            :class="tripFilter === 'all'
                            ? 'bg-brand-accent text-white border-brand-accent'
                            : 'bg-white text-brand-text border-gray-200 hover:bg-gray-50'"
                            class="h-8 px-3.5 rounded-lg text-xs font-semibold border transition duration-150 cursor-pointer">
                            Semua Trip
                        </button>

                        @php
                            $trips = $payments->pluck('kategori_trip')->unique();
                        @endphp

                        @foreach($trips as $trip)
                            <button
                                @click="tripFilter = '{{ strtolower($trip) }}'"
                                :class="tripFilter === '{{ strtolower($trip) }}'
                                ? 'bg-brand-accent text-white border-brand-accent'
                                : 'bg-[#FAF9F6] border-gray-200 text-slate-700 hover:bg-gray-100'"
                                class="h-8 px-3.5 rounded-lg text-xs font-semibold border transition duration-150 cursor-pointer">
                                {{ $trip }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- SEARCH -->
            <div class="relative w-full lg:w-80 lg:mt-6">
                <input
                    type="text"
                    placeholder="Cari transaksi..."
                    class="w-full h-10 pl-10 pr-4 rounded-lg border border-gray-200 bg-white text-xs text-brand-text placeholder:text-gray-400 focus:outline-none focus:border-brand-accent focus:ring-1 focus:ring-brand-accent transition duration-200">
                <i data-lucide="search" class="w-4 h-4 text-brand-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            </div>
        </div>

        <!-- TABLE CONTAINER -->
        <div class="overflow-x-auto border border-gray-100 rounded-lg">
            <table class="w-full border-collapse text-left min-w-[1100px]">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-100">
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Customer
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Trip
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Participants
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Total Bayar
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Tanggal Reservasi
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Status
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Bukti
                        </th>
                        <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-gray-500">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($payments as $p)
                        <tr
                            x-show="
                            (statusFilter === 'all' || '{{ strtolower($p->status) }}' === statusFilter)
                            &&
                            (tripFilter === 'all' || '{{ strtolower($p->kategori_trip) }}' === tripFilter)
                            "
                            x-transition
                            class="hover:bg-[#FAF9F6] transition duration-150">

                            <!-- CUSTOMER -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-[#FAF9F6] border border-brand-accent/20 text-brand-accent flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr($p->nama, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-brand-text text-sm leading-tight">
                                            {{ $p->nama }}
                                        </h4>
                                        <p class="text-[11px] text-brand-muted mt-0.5">
                                            {{ $p->telepon }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- TRIP -->
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-[#FAF9F6] border border-brand-accent/20 text-brand-accent text-[10px] font-semibold">
                                    {{ $p->kategori_trip }}
                                </span>
                            </td>

                            <!-- PARTICIPANTS -->
                            <td class="px-5 py-4 text-xs text-brand-text font-medium">
                                {{ $p->jumlah_peserta }} Orang
                            </td>

                            <!-- TOTAL -->
                            <td class="px-5 py-4">
                                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-100/50 px-2.5 py-1 rounded-lg">
                                    Rp {{ number_format($p->total_bayar, 0, ',', '.') }}
                                </span>
                            </td>

                            <!-- DATE -->
                            <td class="px-5 py-4 text-xs text-gray-600">
                                {{ $p->tanggal }}
                            </td>

                            <!-- STATUS -->
                            <td class="px-5 py-4">
                                @if($p->status == 'lunas')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-semibold border border-emerald-100">
                                        <span class="w-1 h-1 rounded-full bg-emerald-500"></span>
                                        Lunas
                                    </span>
                                @elseif($p->status == 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-semibold border border-amber-100">
                                        <span class="w-1 h-1 rounded-full bg-amber-500 animate-pulse"></span>
                                        Pending
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-[10px] font-semibold border border-red-100">
                                        <span class="w-1 h-1 rounded-full bg-red-500"></span>
                                        Belum Bayar
                                    </span>
                                @endif
                            </td>

                            <!-- PROOF -->
                            <td class="px-5 h-4">
                                @if($p->bukti_pembayaran)
                                
                                @php
                                    $proofUrl = asset('storage/'.$p->bukti_pembayaran);
                                @endphp
                                
                                <a href="{{ $proofUrl }}" target="_blank">
                                    <img src="{{ $proofUrl }}"
                                         class="w-20 h-12 object-cover rounded-xl">
                                </a>
                                
                                @else
                                
                                <span>Tidak ada bukti</span>
                                
                                @endif
                            </td>

                            <!-- ACTIONS -->
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- PAID -->
                                    <form action="{{ route('admin.payments.updateStatus', $p->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="lunas">
                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/50 text-xs font-semibold transition cursor-pointer">
                                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                            Set Lunas
                                        </button>
                                    </form>

                                    <!-- PENDING -->
                                    <form action="{{ route('admin.payments.updateStatus', $p->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="pending">
                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/50 text-xs font-semibold transition cursor-pointer">
                                            <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                            Set Pending
                                        </button>
                                    </form>

                                    <!-- DELETE -->
                                    <form
                                        action="{{ route('admin.payments.delete', $p->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data transaksi ini?')">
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
                            <td colspan="8" class="py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center mb-3 text-gray-400">
                                        <i data-lucide="credit-card" class="w-5 h-5"></i>
                                    </div>
                                    <h3 class="text-sm font-semibold text-slate-700">Tidak ada data pembayaran</h3>
                                    <p class="text-xs text-slate-400 mt-1">Data reservasi pembayaran akan tampil di sini.</p>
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