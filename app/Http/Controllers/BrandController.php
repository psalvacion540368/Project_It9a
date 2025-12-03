<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;

class BrandController extends Controller
{
    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('edit-brand', compact('brand'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'brand' => 'required|string|max:255',
        ]);

        $brand = Brand::findOrFail($id);
        $brand->BrandName = $request->input('brand');
        $brand->save();

        return redirect()->back()->with('success', 'Brand updated successfully');
    }

    public function createBrand(Request $request)
    {
        // Validation rules for the form fields
        $rules = [
            'brand' => 'required|string|max:120',
        ];

        // Custom validation messages
        $messages = [
            'brand.required' => 'Brand name is required.',
            'brand.max' => 'Brand name must not exceed 120 characters.',
        ];

        // Validate the request
        $request->validate($rules, $messages);

        // If validation passes, create the brand
        $brand = new Brand();
        $brand->BrandName = $request->brand;
        $brand->save();

        // Check if brand is saved successfully
        if ($brand->id) {
            $msg = "Brand created successfully.";
            return redirect()->back()->with('success', $msg);
        } else {
            $error = "Something went wrong. Please try again.";
            return redirect()->back()->with('error', $error);
        }
    }
}