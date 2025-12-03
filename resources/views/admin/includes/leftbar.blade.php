<nav class="ts-sidebar">
    <ul class="ts-sidebar-menu">
        <li class="ts-label">Main</li>
        <li><a href="{{ url('dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>

        <li><a href="#"><i class="fa fa-files-o"></i> Brands</a>
            <ul>
                <li><a href="{{ url('create-brand') }}">Create Brand</a></li>
                <li><a href="{{ url('manage-brands') }}">Manage Brands</a></li>
            </ul>
        </li>

        <li><a href="#"><i class="fa fa-sitemap"></i> Vehicles</a>
            <ul>
                <li><a href="{{ url('post-avehical') }}">Post a Vehicle</a></li>
                <li><a href="{{ url('manage-vehicles') }}">Manage Vehicles</a></li>
            </ul>
        </li>
        <li><a href="{{ url('manage-bookings') }}"><i class="fa fa-users"></i> Manage Booking</a></li>

        <li><a href="{{ url('testimonials') }}"><i class="fa fa-table"></i> Manage Testimonials</a></li>
        <li><a href="{{ url('manage-contactusquery') }}"><i class="fa fa-table"></i> Manage Contact Us Query</a></li>
        <li><a href="{{ url('reg-users') }}"><i class="fa fa-users"></i> Reg Users</a></li>
        <li><a href="{{ url('manage-pages') }}"><i class="fa fa-files-o"></i> Manage Pages</a></li>
        <li><a href="{{ url('update-contactinfo') }}"><i class="fa fa-files-o"></i> Update Contact Info</a></li>

        <li><a href="{{ url('manage-subscribers') }}"><i class="fa fa-table"></i> Manage Subscribers</a></li>
    </ul>
</nav>
