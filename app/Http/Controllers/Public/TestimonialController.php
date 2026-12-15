<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'=>'required|string|max:100',
            'customer_role'=>'nullable|string|max:100',
            'rating'=>'required|integer|between:1,5',
            'review'=>'required|string|max:500',
        ]);

        Testimonial::create([
            'customer_name'=> $request->customer_name,
            'customer_role'=>$request->customer_role,
            'rating'=>$request->rating,
            'review'=>$request->review,
            'is_published'=> false,
        ]);

        return back()
        ->with('testimonial_success', 'makasi dah kasi masukan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
