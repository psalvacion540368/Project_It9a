@extends('layouts.app')

@section('title', 'Available Vehicles')

@section('content')
<div class="vehicles-container">
    <h1>Available Vehicles for Rental</h1>
    <div class="vehicle-list">
        @foreach($vehicles as $vehicle)
        <div class="vehicle-card">
            <div class="vehicle-image">
                <img src="{{ asset($vehicle->Vimage1) }}" alt="{{ $vehicle->VehiclesTitle }}">
            </div>
            <div class="vehicle-details">
                <h2>{{ $vehicle->VehiclesTitle }}</h2>
                <p><strong>Brand:</strong> {{ $vehicle->brand->BrandName }}</p>
                <p><strong>Model Year:</strong> {{ $vehicle->ModelYear }}</p>
                <p><strong>Price Per Day:</strong> ${{ $vehicle->PricePerDay }}</p>
                <p><strong>Seating Capacity:</strong> {{ $vehicle->SeatingCapacity }}</p>
                <p><strong>Fuel Type:</strong> {{ $vehicle->FuelType }}</p>
                <p><strong>AC:</strong> {{ $vehicle->AirConditioner ? 'Yes' : 'No' }}</p>
                <p><strong>Power Windows:</strong> {{ $vehicle->PowerWindows ? 'Yes' : 'No' }}</p>
                <p><strong>CD Player:</strong> {{ $vehicle->CDPlayer ? 'Yes' : 'No' }}</p>
                <p><strong>Central Locking:</strong> {{ $vehicle->CentralLocking ? 'Yes' : 'No' }}</p>
                <a href="{{ route('vehicles.show', $vehicle->id) }}">View Details</a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
