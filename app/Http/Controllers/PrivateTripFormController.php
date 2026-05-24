<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\PrivateTrip;

class PrivateTripFormController extends Controller
{
    public function showForm()
    {
        return view('user.PrivateTripForm'); // pastikan nama blade benar: resources/views/PrivateTripForm.blade.php
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'telepon' => 'required',
            'kategori_trip' => 'required',
            'jumlah_peserta' => 'required',
            'tanggal' => 'required',
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $hargaPerOrang = $this->hitungHarga($request->jumlah_peserta);
        $totalBayar = $hargaPerOrang * $request->jumlah_peserta;

        $path = null;

        if ($request->hasFile('bukti_pembayaran')) {
            $path = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran', 'public');
        }

        $payment = Payment::create([
            'nama' => $request->nama,
            'telepon' => $request->telepon,
            'email' => $request->email,
            'kategori_trip' => $request->kategori_trip,
            'jumlah_peserta' => $request->jumlah_peserta,
            'harga_per_orang' => $hargaPerOrang,
            'tanggal' => $request->tanggal,
            'catatan' => $request->catatan,
            'total_bayar' => $totalBayar,
            'status' => 'pending',
            'bukti_pembayaran' => $path,
        ]);

        $nomorWa = '628122016796';

        $pesan = "Halo Admin ArsyGo,%0A%0A"
            . "Saya sudah melakukan pembayaran Private Trip.%0A%0A"
            . "Nama: {$payment->nama}%0A"
            . "Telepon: {$payment->telepon}%0A"
            . "Trip: {$payment->kategori_trip}%0A"
            . "Tanggal: {$payment->tanggal}%0A"
            . "Peserta: {$payment->jumlah_peserta} orang%0A"
            . "Total Bayar: Rp " . number_format($payment->total_bayar, 0, ',', '.');

        $waUrl = "https://wa.me/{$nomorWa}?text={$pesan}";

        return response()->json([
            'success' => true,
            'message' => 'Private trip berhasil disimpan',
            'wa_url' => $waUrl,
            'data' => $payment,
        ]);
    }

    // function harga
    private function hitungHarga($peserta)
    {
        if ($peserta >= 50) return 185000;
        if ($peserta >= 45) return 200000;
        if ($peserta >= 30) return 200000;
        if ($peserta >= 20 && $peserta <= 25) return 225000;
        if ($peserta >= 15 && $peserta <= 18) return 210000;
        if ($peserta >= 13 && $peserta <= 14) return 225000;
        if ($peserta >= 11 && $peserta <= 12) return 245000;
        if ($peserta >= 9 && $peserta <= 10) return 250000;
        if ($peserta >= 8) return 265000;
        if ($peserta >= 6 && $peserta <= 7) return 245000;
        if ($peserta >= 5) return 250000;
        if ($peserta >= 4) return 270000;
        if ($peserta >= 3) return 320000;
        return 425000;
    }

}

