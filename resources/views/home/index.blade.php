@extends('layouts.guest')

@section('title', 'Car Rental Services')

@section('content')
<div class="home-container">
    <h1>Welcome to Car Rental Services</h1>
    <p>Rent your favorite car with ease.</p>
    <div class="services">
        <div class="service">
            <h2>Wide Range of Vehicles</h2>
            <p>Choose from our extensive collection of vehicles including sedans, SUVs, trucks, and more.</p>
        </div>
        <div class="service">
            <h2>Flexible Booking</h2>
            <p>Book your vehicle for as long as you need, whether it's for a day, a week, or even longer.</p>
        </div>
        <div class="service">
            <h2>Easy Reservation</h2>
            <p>Our reservation system is simple and user-friendly, making it easy to book your vehicle online.</p>
        </div>
        <div class="service">
            <h2>24/7 Customer Support</h2>
            <p>Our dedicated customer support team is available 24/7 to assist you with any inquiries or issues.</p>
        </div>
        <div class="service">
            <h2>Affordable Prices</h2>
            <p>We offer competitive pricing and special discounts to make renting a car affordable for everyone.</p>
        </div>
        <div class="service">
            <h2>Safe and Secure</h2>
            <p>Rest assured that our vehicles are well-maintained and undergo regular inspections for safety.</p>
        </div>
    </div>
    <a href="{{ url('/vehicles') }}" class="btn">View Vehicles</a>
</div>
@endsection
