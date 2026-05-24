<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OpenTrip;
use Illuminate\Http\Request;

class OpenTripController extends Controller
{
    public function index()
    {
        $openTrips = OpenTrip::latest()->get();
        return view('admin.open-trips.index', compact('openTrips'));
    }

    public function create()
    {
        return view('admin.open-trips.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'harga_per_orang' => 'required|integer|min:0',
            'slot' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'destinasi' => 'nullable|string',
            'include' => 'nullable|string',
            'exclude' => 'nullable|string',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('open-trips', 'public');
        }

        OpenTrip::create([
            'title' => $request->title,
            'tanggal' => $request->tanggal,
            'harga_per_orang' => $request->harga_per_orang,
            'slot' => $request->slot,
            'image' => $imagePath,
            'destinasi' => $request->destinasi,
            'include' => $request->include,
            'exclude' => $request->exclude,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.open-trips.index')
            ->with('success', 'Open Trip berhasil ditambahkan.');
    }

    public function edit(OpenTrip $openTrip)
    {
        return view('admin.open-trips.edit', compact('openTrip'));
    }

    public function update(Request $request, OpenTrip $openTrip)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'harga_per_orang' => 'required|integer|min:0',
            'slot' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'destinasi' => 'nullable|string',
            'include' => 'nullable|string',
            'exclude' => 'nullable|string',
        ]);

        $imagePath = $openTrip->image;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('open-trips', 'public');
        }

        $openTrip->update([
            'title' => $request->title,
            'tanggal' => $request->tanggal,
            'harga_per_orang' => $request->harga_per_orang,
            'slot' => $request->slot,
            'image' => $imagePath,
            'destinasi' => $request->destinasi,
            'include' => $request->include,
            'exclude' => $request->exclude,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.open-trips.index')
            ->with('success', 'Open Trip berhasil diperbarui.');
    }

    public function destroy(OpenTrip $openTrip)
    {
        $openTrip->delete();

        return redirect()->route('admin.open-trips.index')
            ->with('success', 'Open Trip berhasil dihapus.');
    }
}