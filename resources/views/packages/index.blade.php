@extends('layouts.app')

@section('content')
<h1>All Packages</h1>
@foreach($packages as $package)
<div class="card">
    <h3>{{ $package->name }}</h3>
    <p><strong>Destination:</strong> {{ $package->destination }}</p>
    <p><strong>Duration:</strong> {{ $package->duration_days }} days</p>
    <p><strong>Price:</strong> Rs. {{ $package->price }}</p>
    <p>{{ $package->description }}</p>
    <div>
        <a href="/packages/{{ $package->id }}" class="btn">View</a>
        @if(auth()->check())
            <a href="/bookings/create/{{ $package->id }}" class="btn btn-primary">Book Now</a>
        @endif
    </div>
</div>
@endforeach
@endsection