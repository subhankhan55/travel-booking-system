<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)->get();
        return view('packages.index', ['packages' => $packages]);
    }

    public function show($id)
    {
        $package = Package::findOrFail($id);
        return view('packages.show', ['package' => $package]);
    }
}