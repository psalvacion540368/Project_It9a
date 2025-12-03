<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AboutusController extends Controller
{
    public function aboutus($type)
    {
        // Fetch page details from tblpages based on type
        $page = DB::table('tblpages')
            ->where('type', $type)
            ->select('type', 'detail', 'PageName')
            ->first();

        // If no page found, you might want to handle it, e.g., return 404
        if (!$page) {
            abort(404);
        }

        // Pass data to the view
        return view('about-us', compact('page'));
    }
}