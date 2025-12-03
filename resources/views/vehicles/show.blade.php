@extends('layouts.app')

@section('title', $vehicle->VehiclesTitle)

@section('content')
<div class="vehicle-details">
    <h1>{{ $vehicle->VehiclesTitle }}</h1>
    <div class="vehicle-images">
        <img src="{{ asset($vehicle->Vimage1) }}" alt="{{ $vehicle->VehiclesTitle }}">
        <img src="{{ asset($vehicle->Vimage2) }}" alt="{{ $vehicle->VehiclesTitle }}">
        <img src="{{ asset($vehicle->Vimage3) }}" alt="{{ $vehicle->VehiclesTitle }}">
        <img src="{{ asset($vehicle->Vimage4) }}" alt="{{ $vehicle->VehiclesTitle }}">
        <img src="{{ asset($vehicle->Vimage5) }}" alt="{{ $vehicle->VehiclesTitle }}">
    </div>
    <div class="vehicle-info">
        <p><strong>Brand:</strong> {{ $vehicle->brand->BrandName }}</p>
        <p><strong>Overview:</strong> {{ $vehicle->VehiclesOverview }}</p>
        <p><strong>Price per Day:</strong> ${{ $vehicle->PricePerDay }}</p>
        <p><strong>Fuel Type:</strong> {{ $vehicle->FuelType }}</p>
        <p><strong>Model Year:</strong> {{ $vehicle->ModelYear }}</p>
        <p><strong>Seating Capacity:</strong> {{ $vehicle->SeatingCapacity }}</p>
        <p><strong>Features:</strong></p>
        <ul>
            <li>Air Conditioner: {{ $vehicle->AirConditioner ? 'Yes' : 'No' }}</li>
            <li>Power Door Locks: {{ $vehicle->PowerDoorLocks ? 'Yes' : 'No' }}</li>
            <li>Anti-Lock Braking System: {{ $vehicle->AntiLockBrakingSystem ? 'Yes' : 'No' }}</li>
            <li>Break Assist: {{ $vehicle->BreakAssist ? 'Yes' : 'No' }}</li>
            <li>Power Steering: {{ $vehicle->PowerSteering ? 'Yes' : 'No' }}</li>
            <li>Driver Airbag: {{ $vehicle->DriverAirbag ? 'Yes' : 'No' }}</li>
            <li>Passenger Airbag: {{ $vehicle->PassengerAirbag ? 'Yes' : 'No' }}</li>
            <li>Power Windows: {{ $vehicle->PowerWindows ? 'Yes' : 'No' }}</li>
            <li>CD Player: {{ $vehicle->CDPlayer ? 'Yes' : 'No' }}</li>
            <li>Central Locking: {{ $vehicle->CentralLocking ? 'Yes' : 'No' }}</li>
            <li>Crash Sensor: {{ $vehicle->CrashSensor ? 'Yes' : 'No' }}</li>
            <li>Leather Seats: {{ $vehicle->LeatherSeats ? 'Yes' : 'No' }}</li>
        </ul>
        <p><strong>Registration Date:</strong> {{ $vehicle->RegDate->format('Y-m-d') }}</p>
    </div>
</div>
@endsection
