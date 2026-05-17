@extends('layouts.app')

@section('content')
<h1>Create Package</h1>
<form method="POST" action="/admin/packages">
    @csrf
    <div class="form-group">
        <label>Package Name:</label>
        <input type="text" name="name" required>
    </div>
    <div class="form-group">
        <label>Destination:</label>
        <input type="text" name="destination" required>
    </div>
    <div class="form-group">
        <label>Description:</label>
        <textarea name="description" rows="4" required></textarea>
    </div>
    <div class="form-group">
        <label>Price (Rs.):</label>
        <input type="number" name="price" required>
    </div>
    <div class="form-group">
        <label>Duration (days):</label>
        <input type="number" name="duration_days" required>
    </div>
    <div class="form-group">
        <label><input type="checkbox" name="is_active" checked> Active</label>
    </div>
    <button type="submit" class="btn btn-success">Create</button>
</form>
@endsection