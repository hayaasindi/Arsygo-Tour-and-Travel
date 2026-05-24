@extends('admin.layout.layout')

@section('title', 'Edit Open Trip')

@section('content')

<div class="max-w-4xl bg-white rounded-3xl shadow p-8">

    <h1 class="text-3xl font-black mb-6">Edit Open Trip</h1>

    <form action="{{ route('admin.open-trips.update', $openTrip->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="font-bold">Judul Trip</label>
            <input type="text" name="title" value="{{ $openTrip->title }}" class="w-full mt-2 rounded-xl border p-3" required>
        </div>

        <div>
            <label class="font-bold">Tanggal Trip</label>
            <input type="date" name="tanggal" value="{{ $openTrip->tanggal }}" class="w-full mt-2 rounded-xl border p-3" required>
        </div>

        <div>
            <label class="font-bold">Harga per Orang</label>
            <input type="number" name="harga_per_orang" value="{{ $openTrip->harga_per_orang }}" class="w-full mt-2 rounded-xl border p-3" required>
        </div>

        <div>
            <label class="font-bold">Slot</label>
            <input type="number" name="slot" value="{{ $openTrip->slot }}" class="w-full mt-2 rounded-xl border p-3" required>
        </div>

        <div>
            <label class="font-bold">Gambar</label>

            @if($openTrip->image)
                <img src="{{ asset('storage/' . $openTrip->image) }}" class="w-40 h-24 object-cover rounded-xl my-3">
            @endif

            <input type="file" name="image" class="w-full mt-2 rounded-xl border p-3">
        </div>

        <div>
            <label class="font-bold">Destinasi</label>
            <textarea name="destinasi" class="w-full mt-2 rounded-xl border p-3" rows="4">{{ $openTrip->destinasi }}</textarea>
        </div>

        <div>
            <label class="font-bold">Include</label>
            <textarea name="include" class="w-full mt-2 rounded-xl border p-3" rows="3">{{ $openTrip->include }}</textarea>
        </div>

        <div>
            <label class="font-bold">Exclude</label>
            <textarea name="exclude" class="w-full mt-2 rounded-xl border p-3" rows="3">{{ $openTrip->exclude }}</textarea>
        </div>

        <label class="flex items-center gap-2 font-bold">
            <input type="checkbox" name="is_active" {{ $openTrip->is_active ? 'checked' : '' }}>
            Aktifkan paket
        </label>

        <button class="px-6 py-3 rounded-2xl bg-[#d39932] text-white font-bold">
            Update
        </button>
    </form>

</div>

@endsection