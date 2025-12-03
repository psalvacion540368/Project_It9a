@extends('layouts.app')

@section('title', 'Testimonials')

@section('content')
<div class="testimonials-container">
    <h1>Testimonials</h1>
    @foreach($testimonials as $testimonial)
    <div class="testimonial">
        <h2>{{ $testimonial->UserEmail }}</h2>
        <p>{{ $testimonial->Testimonial }}</p>
        <p>Posted on: {{ $testimonial->PostingDate }}</p>
        @if($testimonial->status)
        <p>Status: Approved</p>
        @else
        <p>Status: Pending</p>
        @endif
    </div>
    @endforeach
    @if(count($testimonials) == 0)
    <p>No testimonials available.</p>
    @endif
</div>
@endsection
