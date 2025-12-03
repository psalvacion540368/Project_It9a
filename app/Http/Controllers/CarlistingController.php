<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// You need to import the Model you are using to fetch car data.
// Assuming your model is named 'Car' and is in the default App\Models namespace.
use App\Models\Car; 

class CarlistingController extends Controller
{
    /**
     * Display a listing of the car resources.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // 1. Fetch all car details from the database.
        // The column names in the select statement are based on what your Blade view is trying to access:
        // id, carpic, carname, carprice, carseats, carmodel, posttype, location
        $CarDetail = Car::select(
                'id', 
                'carpic', 
                'carname', 
                'carprice', 
                'carseats', 
                'carmodel', 
                'posttype', 
                'location'
            )
            ->get();
            
        // You may want to fetch a limited number for the 'Recently Listed Cars' sidebar
        // For simplicity, we'll use the same collection for now, but you could optimize this.
        
        // 2. Pass the data to the 'car-listing' view.
        return view('car-listing', compact('CarDetail'));
    }

    /**
     * Handle the car search request (from the sidebar form).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function search(Request $request)
    {
        $brand = $request->input('brand');
        
        // This is a basic example. You would need to implement the actual search logic
        // based on your database structure (e.g., filtering by posttype/brand).
        
        $query = Car::select(
                'id', 
                'carpic', 
                'carname', 
                'carprice', 
                'carseats', 
                'carmodel', 
                'posttype', 
                'location'
            );

        if ($brand && $brand != 'Select Type') {
            // Assuming 'brand' from the form maps to the 'posttype' column or another filter column.
            $query->where('posttype', $brand); 
        }

        $CarDetail = $query->get();

        // 3. Return the view with the filtered results.
        return view('car-listing', compact('CarDetail'));
    }
}