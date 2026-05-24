<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransportReservation;
use App\Models\Vehicle;

class TransportReservationController extends Controller
{
    public function store(Request $request, $vehicleId)
    {
        $vehicle = Vehicle::findOrFail($vehicleId);

        $data = $request->validate([
            'full_name'     => 'required|string|max:255',
            'email'         => 'required|email',
            'phone'         => 'required|string|max:20',
            'rental_date'   => 'required|date',
            'duration_days' => 'required|integer|min:1',
            'notes'         => 'nullable|string',
        ]);

        $data['vehicle_id'] = $vehicleId;

        TransportReservation::create($data);

        return response()->json([
            'success' => true
        ]);
    }

    public function index()
    {
        $reservations = TransportReservation::with('vehicle')
            ->latest()
            ->paginate(15);

        return view('admin.transport_reservations.index', compact('reservations'));
    }

    public function destroy($id)
    {
        $r = TransportReservation::findOrFail($id);
        $r->delete();

        return redirect()
            ->route('admin.transport-reservations.index')
            ->with('success', 'Reservation deleted.');
    }
}
