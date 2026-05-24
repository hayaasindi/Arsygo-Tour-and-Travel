@extends('admin.layout.layout')

@section('title', 'Open Trips')

@section('content')

<div class="space-y-6">

    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-black text-slate-900">Open Trip Management</h1>
            <p class="text-slate-500 mt-1">Tambah, edit, hapus paket open trip.</p>
        </div>

        <a href="{{ route('admin.open-trips.create') }}"
           class="px-5 py-3 rounded-2xl bg-[#d39932] text-white font-bold">
            + Tambah Open Trip
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 text-emerald-700 rounded-xl font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow overflow-x-auto">
        <table class="w-full min-w-[1000px]">
            <thead class="bg-slate-50">
                <tr>
                    <th class="p-5 text-left">Gambar</th>
                    <th class="p-5 text-left">Judul</th>
                    <th class="p-5 text-left">Tanggal</th>
                    <th class="p-5 text-left">Harga</th>
                    <th class="p-5 text-left">Slot</th>
                    <th class="p-5 text-left">Status</th>
                    <th class="p-5 text-center">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($openTrips as $trip)
                    <tr class="border-t">
                        <td class="p-5">
                            @if($trip->image)
                                <img src="{{ asset('storage/' . $trip->image) }}"
                                     class="w-24 h-16 object-cover rounded-xl">
                            @else
                                <span class="text-slate-400">No Image</span>
                            @endif
                        </td>

                        <td class="p-5 font-bold">{{ $trip->title }}</td>

                        <td class="p-5">
                            {{ \Carbon\Carbon::parse($trip->tanggal)->format('d M Y') }}
                        </td>

                        <td class="p-5">
                            Rp {{ number_format($trip->harga_per_orang, 0, ',', '.') }}
                        </td>

                        <td class="p-5">
                            {{ $trip->slot }} slot
                        </td>

                        <td class="p-5">
                            @if($trip->is_active)
                                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-sm font-bold">
                                    Active
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm font-bold">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="p-5">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.open-trips.edit', $trip->id) }}"
                                   class="px-4 py-2 rounded-xl bg-blue-500 text-white text-sm font-bold">
                                    Edit
                                </a>

                                <form action="{{ route('admin.open-trips.destroy', $trip->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus open trip ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="px-4 py-2 rounded-xl bg-red-500 text-white text-sm font-bold">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-10 text-center text-slate-400">
                            Belum ada data open trip.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection