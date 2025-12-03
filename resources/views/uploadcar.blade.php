@extends('layouts.rentcar')
@section('title','Upload Post')

@section('content')

<!--Page Header-->
<section class="page-header contactus_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Upload Post</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="home">Home</a></li>
        <li>Upload Post</li>
      </ul>
    </div>
  </div>
  <!-- Dark Overlay-->
  <div class="dark-overlay"></div>
</section>
<!-- /Page Header--> 


<section>
<div class="uploadcontainer">  
  <form id="contact" action="{{route('car_details.store')}}" method="POST" enctype=multipart/form-data>
     @csrf
    <h2><a>Upload Car</a></h2>
    <h4><a>Provide The Details</a></h4>
    <fieldset>
      <input placeholder="Car name" type="text" name="carname"  required autofocus>
    </fieldset>
    <fieldset>
      <input placeholder="Car Price Per Day" type="number" name="carprice"  required autofocus>
    </fieldset>

    <fieldset>
      <input placeholder="Car Model" type="number" name="carmodel"  required autofocus>
    </fieldset>

    <fieldset>   
    <input placeholder="Car Seats" type="number" name="carseats"  required autofocus>
    </fieldset>

    <fieldset>
      <input placeholder="Address" name="address" type="text"  required>
    </fieldset>
    <fieldset>
      <input placeholder="Your Phone Number" value="{{ Auth::user()->number }}" name="personnumber" type="tel" required>
    </fieldset>
    <fieldset>
   <input id="carpic" type="file" name="carpic"  required autofocus>
    </fieldset>
  <input style="display:none"  value='{{ Auth::user()->id }}' name="user_id"/>
    <fieldset>
 
  <select name="posttype" id="posttype">
  <option value="" disabled selected>Select Car Type</option>
    <option value="With Driver">With Driver</option>
    <option value="Without Driver">Without Driver</option>
  </select>
    </fieldset>

    <fieldset>
    <select name="location" id="Location" required>
      <option value="" disabled selected>Select The City</option>
      <option value="Manila">Manila</option>
      <option value="" disabled>Metro Manila Cities</option>
      <option value="Caloocan">Caloocan</option>
      <option value="Las Piñas">Las Piñas</option>
      <option value="Makati">Makati</option>
      <option value="Malabon">Malabon</option>
      <option value="Mandaluyong">Mandaluyong</option>
      <option value="Marikina">Marikina</option>
      <option value="Muntinlupa">Muntinlupa</option>
      <option value="Navotas">Navotas</option>
      <option value="Parañaque">Parañaque</option>
      <option value="Pasay">Pasay</option>
      <option value="Pasig">Pasig</option>
      <option value="Quezon City">Quezon City</option>
      <option value="San Juan">San Juan</option>
      <option value="Taguig">Taguig</option>
      <option value="Valenzuela">Valenzuela</option>
      <option value="" disabled>Luzon Cities</option>
      <option value="Antipolo">Antipolo</option>
      <option value="Baguio">Baguio</option>
      <option value="Balanga">Balanga</option>
      <option value="Batangas City">Batangas City</option>
      <option value="Cabanatuan">Cabanatuan</option>
      <option value="Calamba">Calamba</option>
      <option value="Dagupan">Dagupan</option>
      <option value="Iriga">Iriga</option>
      <option value="Laoag">Laoag</option>
      <option value="Legazpi">Legazpi</option>
      <option value="Lucena">Lucena</option>
      <option value="Puerto Princesa">Puerto Princesa</option>
      <option value="San Fernando">San Fernando</option>
      <option value="Santiago">Santiago</option>
      <option value="Tuguegarao">Tuguegarao</option>
      <option value="Vigan">Vigan</option>
      <option value="" disabled>Visayas Cities</option>
      <option value="Bacolod">Bacolod</option>
      <option value="Bais">Bais</option>
      <option value="Bayawan">Bayawan</option>
      <option value="Cadiz">Cadiz</option>
      <option value="Calbayog">Calbayog</option>
      <option value="Cebu City">Cebu City</option>
      <option value="Dumaguete">Dumaguete</option>
      <option value="Iloilo City">Iloilo City</option>
      <option value="Ormoc">Ormoc</option>
      <option value="Roxas">Roxas</option>
      <option value="Silay">Silay</option>
      <option value="Tacloban">Tacloban</option>
      <option value="Tagbilaran">Tagbilaran</option>
      <option value="Toledo">Toledo</option>
      <option value="" disabled>Mindanao Cities</option>
      <option value="Butuan">Butuan</option>
      <option value="Cagayan de Oro">Cagayan de Oro</option>
      <option value="Cotabato City">Cotabato City</option>
      <option value="Davao City">Davao City</option>
      <option value="General Santos">General Santos</option>
      <option value="Iligan">Iligan</option>
      <option value="Malaybalay">Malaybalay</option>
      <option value="Marawi">Marawi</option>
      <option value="Pagadian">Pagadian</option>
      <option value="Surigao City">Surigao City</option>
      <option value="Zamboanga City">Zamboanga City</option>
      
  </select>

    </fieldset>
    <fieldset>
    <div class="form-group">
              <button class="btn" type="submit" name="send" type="submit">Upload </button>
            </div>
    </fieldset>
   
  </form>
</div>

</section>


@endsection