<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Add this method to check admin
    private function checkAdmin()
    {
        if (!Auth::check() || Auth::user()->email != 'admin@admin.com') {
            abort(403, 'Unauthorized access.');
        }
    }
    
    public function dashboard()
    {
        $this->checkAdmin(); // Add this line
        
        $totalPackages = Package::count();
        $totalBookings = Booking::count();
        $totalUsers = User::count();
        
        $recentBookings = Booking::with(['user', 'package'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalPackages' => $totalPackages,
            'totalBookings' => $totalBookings,
            'totalUsers' => $totalUsers,
            'recentBookings' => $recentBookings
        ]);
    }

    public function packages()
    {
        $this->checkAdmin(); // Add this line
        $packages = Package::all();
        return view('admin.packages', ['packages' => $packages]);
    }

    public function createPackage()
    {
        $this->checkAdmin(); // Add this line
        return view('admin.create-package');
    }

    public function storePackage(Request $request)
    {
        $this->checkAdmin(); // Add this line
        
        $request->validate([
            'name' => 'required',
            'destination' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'duration_days' => 'required|numeric',
        ]);

        $package = new Package();
        $package->name = $request->name;
        $package->destination = $request->destination;
        $package->description = $request->description;
        $package->price = $request->price;
        $package->duration_days = $request->duration_days;
        $package->is_active = $request->has('is_active');
        $package->save();

        return redirect('/admin/packages')->with('success', 'Package created!');
    }

    public function editPackage($id)
    {
        $this->checkAdmin(); // Add this line
        $package = Package::findOrFail($id);
        return view('admin.edit-package', ['package' => $package]);
    }

    public function updatePackage(Request $request, $id)
    {
        $this->checkAdmin(); // Add this line
        
        $request->validate([
            'name' => 'required',
            'destination' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'duration_days' => 'required|numeric',
        ]);

        $package = Package::findOrFail($id);
        $package->name = $request->name;
        $package->destination = $request->destination;
        $package->description = $request->description;
        $package->price = $request->price;
        $package->duration_days = $request->duration_days;
        $package->is_active = $request->has('is_active');
        $package->save();

        return redirect('/admin/packages')->with('success', 'Package updated!');
    }

    public function deletePackage($id)
    {
        $this->checkAdmin(); // Add this line
        $package = Package::findOrFail($id);
        $package->delete();
        return redirect('/admin/packages')->with('success', 'Package deleted!');
    }

    public function bookings()
    {
        $this->checkAdmin(); // Add this line
        $bookings = Booking::with(['user', 'package'])->get();
        return view('admin.bookings', ['bookings' => $bookings]);
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $this->checkAdmin(); // Add this line
        $booking = Booking::findOrFail($id);
        $booking->status = $request->status;
        $booking->save();
        return back()->with('success', 'Booking status updated!');
    }
}