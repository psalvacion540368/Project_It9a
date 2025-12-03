<h1 class="text-center mb-4">Create Booking - Car Rental Services</h1>

<form action="{{ route('bookings.store') }}" method="POST">
    @csrf

    <div class="row">
        <div class="col-md-6">
            <label for="vehicle_id" class="form-label">Vehicle</label>
            <select class="form-select" name="vehicle_id">
                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}">{{ $vehicle->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" class="form-control" name="start_date" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" class="form-control" name="end_date" required>
        </div>
        <div class="col-md-6">
            <label for="pickup_location" class="form-label">Pickup Location</label>
            <input type="text" class="form-control" name="pickup_location" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <label for="notes" class="form-label">Notes</label>
            <textarea class="form-control" name="notes"></textarea>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <button type="submit" class="btn btn-primary">Create Booking</button>
        </div>
    </div>
</form>