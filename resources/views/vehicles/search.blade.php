<h1 class="text-center mb-4">Search Vehicles - Car Rental Services</h1>

<form action="{{ route('vehicles.search') }}" method="GET">
    <div class="row">
        <div class="col-md-4">
            <input type="text" class="form-control" name="query" placeholder="Search by name, brand, or model">
        </div>
        <div class="col-md-4">
            <select class="form-select" name="brand">
                <option value="">Select Brand</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </div>
</form>

<div class="row">
    @foreach($vehicles as $vehicle)
        <div class="col-md-4">
            <div class="card mb-4">
                <img src="{{ $vehicle->image }}" class="card-img-top" alt="{{ $vehicle->name }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $vehicle->name }}</h5>
                    <p class="card-text">{{ $vehicle->description }}</p>
                    <p class="card-text">Price: {{ $vehicle->price }} per day</p>
                    <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
    @endforeach
</div>