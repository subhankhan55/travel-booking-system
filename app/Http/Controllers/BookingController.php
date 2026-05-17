<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create($packageId)
    {
        $package = Package::findOrFail($packageId);
        return view('bookings.create', ['package' => $package]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'package_id' => 'required',
            'booking_date' => 'required|date',
            'number_of_people' => 'required|numeric|min:1',
        ]);

        $package = Package::findOrFail($request->package_id);

        $booking = new Booking();
        $booking->user_id = Auth::id();
        $booking->package_id = $request->package_id;
        $booking->booking_date = $request->booking_date;
        $booking->number_of_people = $request->number_of_people;
        $booking->total_amount = $package->price * $request->number_of_people;
        $booking->save();

        return redirect('/bookings')->with('success', 'Booking created successfully!');
    }

    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())->with('package')->get();
        return view('bookings.index', ['bookings' => $bookings]);
    }
}