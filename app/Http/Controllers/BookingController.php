<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\OpenTrip;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // Tampilkan daftar booking di admin
    public function index()
    {
        $bookings = Booking::latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }
    
    // Simpan data dari form user
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'open_trip_id' => 'required|exists:open_trips,id',
        'nama' => 'required|string|max:255',
        'telepon' => 'required|string|max:30',
        'email' => 'nullable|email',
        'jumlah_peserta' => 'required|integer|min:1',
        'tanggal' => 'required|date',
        'trip_name' => 'required|string|max:255',
        'harga_per_orang' => 'required|numeric',
        'total_bayar' => 'required|numeric',
        'bukti_pembayaran' => 'required|mimes:jpg,jpeg,png,pdf|max:5120',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        $booking = DB::transaction(function () use ($request) {
            $openTrip = OpenTrip::lockForUpdate()->findOrFail($request->open_trip_id);

            if ($openTrip->slot < $request->jumlah_peserta) {
                throw new \Exception('Slot tidak mencukupi. Slot tersisa hanya ' . $openTrip->slot);
            }

            $path = null;

            if ($request->hasFile('bukti_pembayaran')) {
                $path = $request->file('bukti_pembayaran')->store('bukti', 'public');
            }

            $booking = Booking::create([
                'open_trip_id' => $openTrip->id,
                'nama' => $request->nama,
                'telepon' => $request->telepon,
                'email' => $request->email,
                'jumlah_peserta' => $request->jumlah_peserta,
                'catatan' => $request->catatan,
                'tanggal' => $request->tanggal,
                'trip_name' => $openTrip->title,
                'harga_per_orang' => $openTrip->harga_per_orang,
                'total_bayar' => $openTrip->harga_per_orang * $request->jumlah_peserta,
                'bukti_pembayaran' => $path,
                'status' => 'pending',
            ]);

            $openTrip->decrement('slot', $request->jumlah_peserta);

            return $booking;
        });

        $waText = "Halo Admin ArsyGo, saya ingin konfirmasi booking.%0A%0A"
            . "Nama: {$booking->nama}%0A"
            . "Telepon: {$booking->telepon}%0A"
            . "Trip: {$booking->trip_name}%0A"
            . "Tanggal: {$booking->tanggal}%0A"
            . "Jumlah Peserta: {$booking->jumlah_peserta}%0A"
            . "Total Bayar: Rp " . number_format($booking->total_bayar, 0, ',', '.');

        $wa = "https://wa.me/628122016796?text=" . $waText;

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil',
            'wa_url' => $wa,
            'data' => $booking
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 422);
    }
}

    // Update status booking (misalnya di admin approve/reject)
    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.bookings.index')->with('success', 'Status booking berhasil diubah.');
    }

    // Hapus booking
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil dihapus.');
    }
}

