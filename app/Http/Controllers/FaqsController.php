<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FaqsController extends Controller
{
 public function index()
    {
    $faqs = Faq::all();
    return view('faqs', compact('faqs'));
    }   
}