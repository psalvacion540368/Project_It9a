<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Admin Dashboard</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="list-group list-group-flush">
            <li class="list-group-item">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('admin.bookings') }}">Bookings</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('admin.users') }}">Users</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('admin.vehicles') }}">Vehicles</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('admin.brands') }}">Brands</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('admin.testimonials') }}">Testimonials</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('admin.settings') }}">Settings</a>
            </li>
        </ul>
    </div>
</div>