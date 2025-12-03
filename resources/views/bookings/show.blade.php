@extends('layouts.app')

@section('title', 'Booking Details')

@section('content')
<div class="booking-details">
    <h1>Booking Details</h1>
    <div class="booking-info">
        <h2>Booking ID: {{ $booking->id }}</h2>
        <p><strong>User Email:</strong> {{ $booking->userEmail }}</p>
        <p><strong>Vehicle:</strong> {{ $booking->vehicle->VehiclesTitle }}</p>
        <p><strong>From Date:</strong> {{ $booking->FromDate }}</p>
        <p><strong>To Date:</strong> {{ $booking->ToDate }}</p>
        <p><strong>Status:</strong> {{ $booking->Status }}</p>
        <p><strong>Message:</strong> {{ $booking->message }}</p>
        <p><strong>Posting Date:</strong> {{ $booking->PostingDate }}</p>
    </div>
    <div class="actions">
        <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-primary">Edit</a>
        <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
        <a href="{{ route('bookings.index') }}" class="btn">Back to Bookings</a>
    </div>
</div>
@endsection
