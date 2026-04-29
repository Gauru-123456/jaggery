<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('home', compact('products'));
    }

    public function shop()
    {
        $products = Product::all();
        return view('shop', compact('products'));
    }

    public function product($slug)
    {
        $product = Product::find($slug);
        
        if (!$product) {
            abort(404);
        }

        $relatedProducts = Product::getRelated($slug);
        
        return view('product', compact('product', 'relatedProducts'));
    }

    public function story()
    {
        return view('story');
    }

    public function recipes()
    {
        return view('recipes');
    }

    public function contact()
    {
        return view('contact');
    }

    public function contactSubmit(Request $request)
    {
        // Validate form
        $validated = $request->validate([
            'name' => 'required|min:2',
            'email' => 'required|email',
            'phone' => 'nullable',
            'subject' => 'required|min:3',
            'message' => 'required|min:10',
            'inquiry_type' => 'required',
        ]);

        // Here you would typically send an email or save to database
        // For now, just redirect back with success message
        
        return redirect()->route('contact')->with('success', 'Thank you! We will get back to you within 24 hours.');
    }
}
