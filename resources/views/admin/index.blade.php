@extends('admin.layout.layout')

@section('title', 'Dashboard')

@section('content')

<div class="space-y-8">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 border-b border-gray-100 pb-6">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold tracking-tight text-brand-dark">
                Dashboard Overview
            </h1>
            <p class="mt-1 text-brand-muted text-sm">
                Selamat datang kembali! Pantau analitik dan manajemen operasional bisnis Anda di sini.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-100">
                <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></div>
                <span class="text-xs font-semibold text-emerald-800">
                    Sistem Aktif
                </span>
            </div>

            <a href="{{ url('/admin/testimonials') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-accent hover:bg-brand-dark text-white text-sm font-semibold transition duration-200 shadow-sm cursor-pointer">
                <i data-lucide="message-square" class="w-4 h-4"></i>
                Kelola Testimonials
            </a>
        </div>
    </div>

    <!-- STATS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- TOTAL TESTIMONIALS -->
        <div class="relative overflow-hidden rounded-2xl border border-gray-100 bg-slate-50/50 p-6 transition hover:bg-slate-50">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-muted">
                        Total Testimonials
                    </p>
                    <h2 class="mt-3 text-4xl font-extrabold text-brand-dark">
                        {{ $testimonialCount ?? 0 }}
                    </h2>
                </div>
                <div class="w-12 h-12 rounded-xl bg-brand-accent/10 text-brand-accent flex items-center justify-center">
                    <i data-lucide="message-square" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-between text-xs text-brand-muted font-medium">
                <span class="text-emerald-600 font-semibold inline-flex items-center gap-1">
                    <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                    Data Aktif
                </span>
                <span>Terupdate hari ini</span>
            </div>
        </div>

        <!-- PENDING APPROVAL -->
        <div class="relative overflow-hidden rounded-2xl border border-amber-100 bg-amber-50/25 p-6 transition hover:bg-amber-50/45">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-800/80">
                        Pending Status
                    </p>
                    <h2 class="mt-3 text-4xl font-extrabold text-amber-700">
                        {{ $pendingCount ?? 0 }}
                    </h2>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-between text-xs text-amber-800/80 font-medium">
                <span class="font-semibold">Menunggu Persetujuan</span>
                <span>Perlu ditinjau</span>
            </div>
        </div>

        <!-- APPROVED TESTIMONIALS -->
        <div class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-emerald-50/25 p-6 transition hover:bg-emerald-50/45">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-800/80">
                        Approved Status
                    </p>
                    <h2 class="mt-3 text-4xl font-extrabold text-emerald-700">
                        {{ $approvedCount ?? 0 }}
                    </h2>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-between text-xs text-emerald-800/80 font-medium">
                <span class="font-semibold text-emerald-600">Telah Disetujui</span>
                <span>Tersaji di website</span>
            </div>
        </div>

    </div>

    <!-- WELCOME / ACTION BANNER -->
    <div class="relative overflow-hidden rounded-2xl border border-brand-accent/15 bg-brand-dark p-8 text-white">
        <!-- Decoration light reflection -->
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-brand-accent/20 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-brand-gold/15 rounded-full blur-3xl"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="max-w-xl">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-brand-gold border border-white/10 text-xs font-bold uppercase tracking-wider mb-4">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    Manajemen Panel
                </div>
                <h2 class="text-xl lg:text-2xl font-bold tracking-tight">
                    Kelola data operasional Arsygo dengan kontrol penuh.
                </h2>
                <p class="mt-2 text-white/80 text-sm leading-relaxed">
                    Sistem panel admin membantu Anda memvalidasi pemesanan paket open trip, melacak pembayaran, menyetujui ulasan customer, hingga mengelola armada kendaraan dengan lebih terorganisir.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ url('/admin/testimonials') }}"
                    class="px-5 py-2.5 bg-brand-gold hover:bg-amber-600 text-brand-dark font-bold rounded-xl text-sm transition duration-200 shadow-sm cursor-pointer">
                    Kelola Ulasan
                </a>
                <a href="{{ route('admin.bookings.index') }}"
                    class="px-5 py-2.5 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold rounded-xl text-sm transition duration-200">
                    Lihat Booking Open Trip
                </a>
            </div>
        </div>
    </div>

</div>

@endsection