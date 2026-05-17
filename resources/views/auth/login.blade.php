@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Login</h2>
    <form method="POST" action="/login">
        @csrf
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
    <p>No account? <a href="/register">Register here</a></p>
</div>
@endsection