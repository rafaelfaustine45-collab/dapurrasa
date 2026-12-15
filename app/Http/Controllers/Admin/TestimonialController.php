<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $testimonials= Testimonial::latest()->get();
        return view ('admin.testimonials.index', compact('testimonials'));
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
            'avatar'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:5000',
            'rating'=>'required|integer|between:1,5',
            'review'=> 'required|string|max:500',
        ]);

        $avatarPath=null;
        if($request->hasfile('avatar')){
            $avatarPath= $request->file('avatar')
            ->store('testimonials','public');
        }


        Testimonial::create([
            'customer_name'=> $request->customer_name,
            'customer_role'=> $request->customer_role,
            'rating'=> $request->rating,
            'review'=>$request->review,
            'avatar'=> $avatarPath,
        ]);

        return redirect()->route('admin.testimonials.index')
        ->with('success','testimoni sudah di tambah bosku');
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
        $testimonial=Testimonial::findOrFail($id);
            $testimonial->update([
                'is_published'=>!$testimonial->is_published
            ]);

        return back()
        ->with('success','berhasil boskuuu');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $testimonials= Testimonial::findOrFail($id);

        if($testimonials->avatar){
            Storage::disk('public')
            ->delete($testimonials->avatar);
        }

        $testimonials->delete();

        return redirect()->route('admin.testimonials.index')
        ->with('success','sudah berhasill di happuss bosku');
    }
}
