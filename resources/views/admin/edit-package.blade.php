@extends('layouts.app')

@section('content')
    <h1>Edit Package</h1>
    
    <form method="POST" action="/admin/packages/{{ $package->id }}">
        @csrf
        @method('POST')
        
        <div class="form-group">
            <label>Package Name</label>
            <input type="text" name="name" class="form-control" value="{{ $package->name }}" required>
        </div>
        
        <div class="form-group">
            <label>Destination</label>
            <input type="text" name="destination" class="form-control" value="{{ $package->destination }}" required>
        </div>
        
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ $package->description }}</textarea>
        </div>
        
        <div class="form-group">
            <label>Price (Rs.)</label>
            <input type="number" name="price" class="form-control" value="{{ $package->price }}" step="0.01" required>
        </div>
        
        <div class="form-group">
            <label>Duration (Days)</label>
            <input type="number" name="duration_days" class="form-control" value="{{ $package->duration_days }}" required>
        </div>
        
        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" value="1" {{ $package->is_active ? 'checked' : '' }}> Active
            </label>
        </div>
        
        <button type="submit" class="btn btn-success">Update Package</button>
        <a href="/admin/packages" class="btn btn-primary">Cancel</a>
    </form>
@endsection