@extends('admin.layout.layout')

@section('title', 'Tambah Open Trip')

@section('content')

<div class="max-w-4xl bg-white rounded-3xl shadow p-8">

    <h1 class="text-3xl font-black mb-6">Tambah Open Trip</h1>

    <form action="{{ route('admin.open-trips.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label class="font-bold">Judul Trip</label>
            <input type="text" name="title" class="w-full mt-2 rounded-xl border p-3" required>
        </div>

        <div>
            <label class="font-bold">Tanggal Trip</label>
            <input type="date" name="tanggal" class="w-full mt-2 rounded-xl border p-3" required>
        </div>

        <div>
            <label class="font-bold">Harga per Orang</label>
            <input type="number" name="harga_per_orang" class="w-full mt-2 rounded-xl border p-3" required>
        </div>

        <div>
            <label class="font-bold">Slot</label>
            <input type="number" name="slot" class="w-full mt-2 rounded-xl border p-3" required>
        </div>

        <div>
            <label class="font-bold">Gambar</label>
            <input type="file" name="image" class="w-full mt-2 rounded-xl border p-3">
        </div>

        <div>
            <label class="font-bold">Destinasi</label>
            <textarea name="destinasi" class="w-full mt-2 rounded-xl border p-3" rows="4"
                placeholder="Tulis satu destinasi per baris"></textarea>
        </div>

        <div>
            <label class="font-bold">Include</label>
            <textarea name="include" class="w-full mt-2 rounded-xl border p-3" rows="3"
                placeholder="Tulis satu include per baris"></textarea>
        </div>

        <div>
            <label class="font-bold">Exclude</label>
            <textarea name="exclude" class="w-full mt-2 rounded-xl border p-3" rows="3"
                placeholder="Tulis satu exclude per baris"></textarea>
        </div>

        <label class="flex items-center gap-2 font-bold">
            <input type="checkbox" name="is_active" checked>
            Aktifkan paket
        </label>

        <button class="px-6 py-3 rounded-2xl bg-[#d39932] text-white font-bold">
            Simpan
        </button>
    </form>

</div>

@endsection