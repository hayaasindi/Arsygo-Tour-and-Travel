@extends('admin.layout.layout')

@section('title', 'Testimonials')

@section('content')

<div class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-100 pb-5">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-dark">Customer Testimonials</h1>
            <p class="text-brand-muted text-xs mt-1">Kelola feedback pelanggan, persetujuan ulasan, dan rating pelayanan Arsygo secara terpusat.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="bg-white border border-gray-200/80 px-4 py-2.5 rounded-xl flex items-center gap-3">
                <span class="text-[10px] uppercase tracking-wider font-bold text-brand-muted">Total Testimonials</span>
                <span class="text-lg font-bold text-brand-dark leading-none">{{ $testimonials->total() }}</span>
            </div>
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
        
        <!-- TABLE CONTROLS & SEARCH -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-sm font-bold text-brand-dark uppercase tracking-wider">Daftar Testimonial</h2>
                <p class="text-xs text-brand-muted mt-0.5">Menampilkan semua review masuk dari pelanggan.</p>
            </div>
            
            <div class="relative w-full md:w-80">
                <input
                    type="text"
                    placeholder="Cari testimonial..."
                    class="w-full h-10 pl-10 pr-4 rounded-lg border border-gray-200 bg-white text-xs text-brand-text placeholder:text-gray-400 focus:outline-none focus:border-brand-accent focus:ring-1 focus:ring-brand-accent transition duration-200">
                <i data-lucide="search" class="w-4 h-4 text-brand-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            </div>
        </div>

        <!-- TABLE CONTAINER -->
        <div class="overflow-x-auto border border-gray-100 rounded-lg">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-100">
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500 w-1/4">
                            Customer
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500 w-2/5">
                            Review
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500 w-1/6">
                            Rating
                        </th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-gray-500 w-1/6">
                            Status
                        </th>
                        <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-gray-500 w-1/6">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($testimonials as $testimonial)
                        <tr class="hover:bg-[#FAF9F6] transition duration-150">
                            
                            <!-- CUSTOMER -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-[#FAF9F6] border border-brand-accent/20 text-brand-accent flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr($testimonial->user_name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-semibold text-brand-text text-sm truncate leading-tight">
                                            {{ $testimonial->user_name }}
                                        </h4>
                                        <p class="text-xs text-brand-muted truncate mt-0.5">
                                            {{ $testimonial->email }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- MESSAGE -->
                            <td class="px-5 py-4">
                                <p class="text-xs text-gray-600 leading-relaxed break-words">
                                    {{ Str::limit($testimonial->message, 150) }}
                                </p>
                            </td>

                            <!-- RATING -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-0.5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i data-lucide="star" 
                                           class="w-3.5 h-3.5 {{ $i <= $testimonial->rating ? 'text-brand-accent fill-brand-accent' : 'text-gray-200' }}">
                                        </i>
                                    @endfor
                                </div>
                            </td>

                            <!-- STATUS -->
                            <td class="px-5 py-4">
                                @if($testimonial->status == 'approved')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-semibold border border-emerald-100">
                                        <span class="w-1 h-1 rounded-full bg-emerald-500"></span>
                                        Approved
                                    </span>
                                @elseif($testimonial->status == 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-semibold border border-amber-100">
                                        <span class="w-1 h-1 rounded-full bg-amber-500 animate-pulse"></span>
                                        Pending
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-[10px] font-semibold border border-red-100">
                                        <span class="w-1 h-1 rounded-full bg-red-500"></span>
                                        Rejected
                                    </span>
                                @endif
                            </td>

                            <!-- ACTIONS -->
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    @if($testimonial->status == 'pending')
                                        <!-- APPROVE -->
                                        <form method="POST" action="{{ route('admin.testimonials.approve', $testimonial->id) }}">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/50 text-xs font-semibold transition cursor-pointer">
                                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                                Setujui
                                            </button>
                                        </form>

                                        <!-- REJECT -->
                                        <form method="POST" action="{{ route('admin.testimonials.reject', $testimonial->id) }}">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-red-700 bg-red-50 hover:bg-red-100 border border-red-200/50 text-xs font-semibold transition cursor-pointer">
                                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                                Tolak
                                            </button>
                                        </form>
                                    @endif

                                    <!-- DELETE -->
                                    <form method="POST"
                                        action="{{ route('admin.testimonials.destroy', $testimonial->id) }}"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus testimonial ini?')">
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
                                        <i data-lucide="message-square" class="w-5 h-5"></i>
                                    </div>
                                    <h3 class="text-sm font-semibold text-slate-700">Tidak ada testimonial</h3>
                                    <p class="text-xs text-slate-400 mt-1">Ulasan masuk dari customer akan tampil di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if($testimonials->hasPages())
            <div class="pt-2">
                {{ $testimonials->links() }}
            </div>
        @endif

    </div>

</div>

@endsection