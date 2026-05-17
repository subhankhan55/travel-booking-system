@extends('layouts.app')

@section('content')
<h1>My Bookings</h1>

@if($bookings->count() == 0)
    <p>No bookings yet.</p>
@else
    <table>
        <tr>
            <th>Package</th>
            <th>Date</th>
            <th>People</th>
            <th>Amount</th>
            <th>Status</th>
        </tr>
        @foreach($bookings as $booking)
        <tr>
            <td>{{ $booking->package->name }}</td>
            <td>{{ $booking->booking_date }}</td>
            <td>{{ $booking->number_of_people }}</td>
            <td>Rs. {{ $booking->total_amount }}</td>
            <td>{{ $booking->status }}</td>
        </tr>
        @endforeach
    </table>
@endif
@endsection