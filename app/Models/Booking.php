<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'open_trip_id',
        'nama',
        'telepon',
        'email',
        'jumlah_peserta',
        'tanggal',
        'catatan',
        'trip_name',
        'harga_per_orang',
        'total_bayar',
        'bukti_pembayaran',
        'status',
    ];
}