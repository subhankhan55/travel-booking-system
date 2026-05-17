@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Book: {{ $package->name }}</h2>
    <form method="POST" action="/bookings">
        @csrf
        <input type="hidden" name="package_id" value="{{ $package->id }}">
        
        <div class="form-group">
            <label>Number of People:</label>
            <input type="number" name="number_of_people" value="1" min="1" required>
        </div>
        
        <div class="form-group">
            <label>Booking Date:</label>
            <input type="date" name="booking_date" required>
        </div>
        
        <div class="form-group">
            <label>Total Amount: Rs. <span id="total">{{ $package->price }}</span></label>
        </div>
        
        <button type="submit" class="btn btn-success">Confirm Booking</button>
    </form>
    
    <script>
        document.querySelector('[name="number_of_people"]').oninput = function() {
            var price = {{ $package->price }};
            var total = price * this.value;
            document.getElementById('total').innerText = total;
        };
    </script>
</div>
@endsection