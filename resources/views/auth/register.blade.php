@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Register</h2>
    <form method="POST" action="/register">
        @csrf
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Confirm Password:</label>
            <input type="password" name="password_confirmation" required>
        </div>
        <button type="submit" class="btn btn-success">Register</button>
    </form>
    <p>Already have account? <a href="/login">Login here</a></p>
</div>
@endsection