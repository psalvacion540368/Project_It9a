<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Booking;
use App\Models\Brand;
use App\Models\Subscriber;
use App\Models\ContactUsQuery;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        $regUsers = User::count();
        $totalVehicles = Vehicle::count();
        $bookings = Booking::count();
        $brands = Brand::count();
        $subscribers = Subscriber::count();
        $queries = ContactUsQuery::count();
        $testimonials = Testimonial::count();

        return view('admin.dashboard', compact('regUsers', 'totalVehicles', 'bookings', 'brands', 'subscribers', 'queries', 'testimonials'));
    }
}