@extends('layouts.rentcar')

@section('title', 'About Us')

@section('content')

<section class="page-header aboutus_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <!-- Page heading content can be added here if needed -->
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li><a href="#">About Us</a></li>
      </ul>
    </div>
  </div>
  <!-- Dark Overlay-->
  <div class="dark-overlay"></div>
</section>

<!-- /About-us-->

<div class="container">
  <div class="row">
    <h2>Get To Know Me</h2>
    <hr />
    <div class="row pt-md">
      <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12 team">
        <div class="img-box">
          <img class="img-responsive" alt="Responsive Team Profiles" src="{{ asset('assets/man.png') }}"/>
          <ul class="text-center">
            <a href="#">
              <li><i class="fa fa-facebook"></i></li>
            </a>
            <a href="#">
              <li><i class="fa fa-twitter"></i></li>
            </a>
            <a href="#">
              <li><i class="fa fa-linkedin"></i></li>
            </a>
          </ul>
        </div>
        <h1>Prince Joshua Salvacion</h1>
        <h3>Full Stack Developer</h3>
        <hr />
        <p class="text-justify">Highly valued and versatile professional in the tech industry, known for their ability to manage the entire spectrum of web development, from the user interface to server-side logic and databases.  </p>
      </div>
          <!-- Add image and content for the second team member here -->
          <!-- Example: <img class="img-responsive" alt="Team Member" src="path/to/image.jpg" /> -->
          <!-- <ul class="text-center">
            <a href="#"><li><i class="fa fa-facebook"></i></li></a>
            <a href="#"><li><i class="fa fa-twitter"></i></li></a>
            <a href="#"><li><i class="fa fa-linkedin"></i></li></a>
          </ul> -->
        </div>
        <!-- Add name, title, and description for the second team member -->
        <!-- <h1>Team Member Name</h1>
        <h2>Position</h2>
        <hr />
        <p class="text-justify">Description here.</p> -->
      </div>
      <!-- Add more team members as needed -->
    </div>
  </div>
</div>

@endsection
