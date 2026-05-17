@extends('layouts.app')

@section('content')
    <h1>All Bookings</h1>
    
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Package</th>
                <th>Booking Date</th>
                <th>People</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td>{{ $booking->user->name }}</td>
                <td>{{ $booking->package->name }}</td>
                <td>{{ $booking->booking_date }}</td>
                <td>{{ $booking->number_of_people }}</td>
                <td>Rs. {{ number_format($booking->total_amount, 2) }}</td>
                <td>{{ ucfirst($booking->status) }}</td>
                <td>
                    <form method="POST" action="/admin/bookings/{{ $booking->id }}/status">
                        @csrf
                        <select name="status" onchange="this.form.submit()">
                            <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection