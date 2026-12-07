<?php

namespace App\Http\Controllers\Admin;

use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleries = Gallery::latest()->get();
        return view ('admin.galleries.index', compact('galleries'));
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
            'title'=>'required|string|max:200',
            'image'=>'required|image|mimes:jpg,jpeg,png,webp|max:5000',
            'category'=> 'required|string',
        ]);

        $imagePath=null;
        if($request->hasFile('image')){
            $imagePath = $request->file('image')
            ->store('galleries','public');
        }

        Gallery::create([
            'title'=> $request->title,
            'category'=> $request->category,
            'image'=> $imagePath,
        ]);

        return redirect()->route('admin.galleries.index')
        ->with('success','gallery sudah di tambah boskuu!!');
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
        $galleries = Gallery::findOrFail($id);

        if($galleries->image){
            Storage::disk('public')
            ->delete($galleries->image);
        }
        $galleries->delete();

        return redirect()->route('admin.galleries.index')
        ->with('success','delete berhasil boskuu');
    }
}
