<?php

namespace App\Http\Controllers;

use App\Models\OpenTrip;

class PaketWisataController extends Controller
{
    public function index()
    {
        $openTrips = OpenTrip::where('is_active', true)
            ->latest()
            ->get();

        return view('user.PaketWisata', compact('openTrips'));
    }
}