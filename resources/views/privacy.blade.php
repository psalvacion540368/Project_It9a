@extends('layouts.app')

@section('content')

@if(isset($page) && $page)
<section class="page-header aboutus_page">
    <div class="container">
        <div class="page-header_wrap">
            <div class="page-heading">
                <h1>{{ $page->PageName }}</h1>
            </div>
            <ul class="coustom-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>{{ $page->PageName }}</li>
            </ul>
        </div>
    </div>
    <!-- Dark Overlay-->
    <div class="dark-overlay"></div>
</section>

<section class="about_us section-padding">
    <div class="container">
        <div class="section-header text-center">
            <h2>{{ $page->PageName }}</h2>
            <p>{!! $page->detail !!}</p>
        </div>
    </div>
</section>

@else
<section class="section-padding">
    <div class="container text-center">
        <h2>Privacy Policy Not Found</h2>
        <p>The requested page content is currently not available.</p>
    </div>
</section>
@endif

@endsection
