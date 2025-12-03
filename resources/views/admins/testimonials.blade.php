@extends('layouts.admin')

@section('title', 'Manage Testimonials')

@section('content')
<div class="admin-testimonials">
    <h1>Manage Testimonials</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User Email</th>
                <th>Testimonial</th>
                <th>Posting Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($testimonials as $testimonial)
            <tr>
                <td>{{ $testimonial->id }}</td>
                <td>{{ $testimonial->UserEmail }}</td>
                <td>{{ $testimonial->Testimonial }}</td>
                <td>{{ $testimonial->PostingDate }}</td>
                <td>{{ $testimonial->status }}</td>
                <td>
                    <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}">Edit</a>
                    <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
