@extends('layouts.admin')

@section('title', 'Manage Brands')

@section('content')
<div class="admin-brands">
    <h1>Manage Brands</h1>
    <a href="{{ route('admin.brands.create') }}" class="btn btn-primary">Add New Brand</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Creation Date</th>
                <th>Updation Date</th>  
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($brands as $brand)
            <tr>
                <td>{{ $brand->id }}</td>
                <td>{{ $brand->BrandName }}</td>
                <td>{{ $brand->CreationDate }}</td>
                <td>{{ $brand->UpdationDate }}</td>
                <td>
                    <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn btn-primary">Edit</a>
                    <form action="{{ route('admin.brands.delete', $brand->id) }}" method="POST" style="display: inline;">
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
