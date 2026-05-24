<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormulirController extends Controller
{
    public function create(Request $request)
    {
        $trip = [
            'open_trip_id' => $request->query('open_trip_id'),
            'trip_name' => $request->query('trip_name'),
            'tanggal' => $request->query('tanggal'),
            'tanggal_label' => $request->query('tanggal_label'),
            'harga_per_orang' => $request->query('harga_per_orang'),
            'slot' => $request->query('slot'),
            'image' => $request->query('image'),
        ];

        return view('user.Formulir', compact('trip'));
    }
}