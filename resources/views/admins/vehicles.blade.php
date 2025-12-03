@extends('layouts.admin')

@section('title', 'Manage Vehicles')

@section('content')
<div class="admin-vehicles">
    <h1>Manage Vehicles</h1>
    <a href="{{ url('/admin/vehicles/create') }}" class="btn btn-primary">Add New Vehicle</a>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Brand</th>
                <th>Price Per Day</th>
                <th>Model Year</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($vehicles as $vehicle)
            <tr>
                <td>{{ $vehicle->id }}</td>
                <td>{{ $vehicle->title }}</td>
                <td>{{ $vehicle->brand }}</td>
                <td>${{ $vehicle->price_per_day }}</td>
                <td>{{ $vehicle->model_year }}</td>
                <td>
                    <a href="{{ url('/admin/vehicles/'.$vehicle->id) }}" class="btn btn-info">View</a>
                    <a href="{{ url('/admin/vehicles/'.$vehicle->id.'/edit') }}" class="btn btn-primary">Edit</a>
                    <form action="{{ url('/admin/vehicles/'.$vehicle->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
