@extends('layouts.app')

@section('title', 'Submit Testimonial')

@section('content')
<div class="container">
    <h1>Submit Testimonial</h1>
    <p>We would love to hear from you about your experience with our car rental service.</p>
    <form method="POST" action="{{ route('testimonials.store') }}">
        @csrf
        <div class="form-group">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="email">Your Email</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="testimonial">Your Testimonial</label>
            <textarea id="testimonial" name="testimonial" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit Testimonial</button>
    </form>
</div>
@endsection
