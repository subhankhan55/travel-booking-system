@extends('layouts.app')

@section('content')
<div class="card">
    <h2>{{ $package->name }}</h2>
    <p><strong>Destination:</strong> {{ $package->destination }}</p>
    <p><strong>Duration:</strong> {{ $package->duration_days }} days</p>
    <p><strong>Price per person:</strong> Rs. {{ $package->price }}</p>
    <p>{{ $package->description }}</p>
    
    @if(auth()->check())
        <a href="/bookings/create/{{ $package->id }}" class="btn btn-success">Book This Package</a>
    @else
        <p>Please <a href="/login">login</a> to book this package</p>
    @endif
</div>
@endsection