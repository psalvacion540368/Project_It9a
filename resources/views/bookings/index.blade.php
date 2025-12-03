@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<div class="bookings-container">
    <h1>My Bookings</h1>
    @if($bookings->isEmpty())
        <p>No bookings found.</p>
    @else
        <table class="bookings-table">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Vehicle</th>
                    <th>From Date</th>
                    <th>To Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    <td>{{ $booking->vehicle->VehiclesTitle }}</td>
                    <td>{{ $booking->FromDate }}</td>
                    <td>{{ $booking->ToDate }}</td>
                    <td>{{ $booking->Status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
