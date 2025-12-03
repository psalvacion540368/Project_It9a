<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactusController extends Controller
{
 public function index()
    {
        return view('contact');
    }
    public function submit(Request $request)
    {
        // Validate the form data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:1000',
        ]);
        // Process the form (e.g., send email or save to database)
        // Example: Send an email
        Mail::to('your-email@example.com')->send(new ContactFormMail($request->all()));
        // Or save to database if you have a Contact model
        // Contact::create($request->all());
        // Redirect back with success message
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}
