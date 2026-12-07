<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::with('category')->latest()->get();
        $categories = Category::orderby('order_position')->get();

        return view('admin.menus.index', compact('menus','categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderby('order_position')->get();

        return view('admin.menus.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'price'=> 'required|integer|min:0',
            'discount_price'=> 'nullable|integer|min:0|lt:price',
            'image'=>'required|image|mimes:jpg,jpeg,png,webp|max:5000',
            'description'=> 'nullable|string',
            'is_available'=> 'required|boolean',
        ]);

        $imagePath = $request->file('image')->store('menus','public');

        Menu::create([

            'category_id'=> $request->category_id,
            'name'=> $request->name,
            'slug'=> Str::slug($request->name) . '-'. Str::random(4),
            'price'=> $request->price,
            'discount_price'=> $request->discount_price,
            'image'=> $imagePath,
            'description'=> $request->description,
            'is_available'=> $request->is_available,
            'is_featured'=>$request-> has('is_featured') ? true:false,

        ]);

        return redirect()->route('admin.menus.index')
        ->with('success','Menu Hidangan Berhasil Ditambahkan anjayy');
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
        $menu = Menu::findOrFail($id);
        $categories = Category::orderby('order_position')->get();

        return view('admin.menus.edit',
        compact('menu','categories'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'price'=> 'required|integer|min:0',
            'discount_price'=> 'nullable|integer|min:0|lt:price',
            'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:5000',
            'description'=> 'nullable|string',
            'is_available'=> 'required|boolean',
        ]);

        $imagePath = $menu->image;

        if($request->hasFile('image')){
            if($menu->image){
                Storage::disk('public')
                ->delete($menu->image);
            }
            $imagePath = $request->file('image')
            ->store('menus','public');
        }

        $menu->update([
            'category_id'=> $request->category_id,
            'name'=> $request->name,
            'slug'=> Str::slug($request->name) . '-'. Str::random(4),
            'price'=> $request->price,
            'discount_price'=> $request->discount_price,
            'image'=> $imagePath,
            'description'=> $request->description,
            'is_available'=> $request->is_available,
            'is_featured'=>$request-> has('is_featured') ? true:false,
        ]);

        return redirect()->route('admin.menus.index')
        ->with('success','data ini sudah di perbarui mas broo');

        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu = Menu::findOrFail($id);

        if( $menu->image){
            Storage::disk('public')
            ->delete($menu->image);
        }

        $menu->delete();

        return redirect()->route('admin.menus.index')
        ->with('success','data sudah di hapus abangkuu');
    }
}
