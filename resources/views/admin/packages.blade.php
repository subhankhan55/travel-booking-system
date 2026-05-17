@extends('layouts.app')

@section('content')
<h1>Manage Packages</h1>
<a href="/admin/packages/create" class="btn btn-success">Add New Package</a>

<table>
    <tr>
        <th>Name</th>
        <th>Destination</th>
        <th>Price</th>
        <th>Duration</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    @foreach($packages as $package)
    <tr>
        <td>{{ $package->name }}</td>
        <td>{{ $package->destination }}</td>
        <td>Rs. {{ $package->price }}</td>
        <td>{{ $package->duration_days }} days</td>
        <td>{{ $package->is_active ? 'Active' : 'Inactive' }}</td>
        <td>
            <a href="/admin/packages/{{ $package->id }}/edit" class="btn btn-primary">Edit</a>
            <form method="POST" action="/admin/packages/{{ $package->id }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection