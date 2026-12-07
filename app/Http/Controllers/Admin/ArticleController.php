<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Article;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::latest()->get();
        return view ('admin.articles.index',compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:200',
            'category'=> 'required',
            'thumbnail'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:5000',
            'content'=>'required|string',
            'status'=> 'required',

        ]);

        $thumbnailPath=null;
        if($request->hasFile('thumbnail')){
            $thumbnailPath = $request->file('thumbnail')
            ->store('articles','public');
        }

        Article::create([
            'title'=> $request->title,
            'slug'=>  Str::slug($request->title) . '-'. Str::random(4),
            'category'=> $request->category,
            'thumbnail'=> $thumbnailPath,
            'content'=> $request->content,
            'status'=>$request->status,
        ]);

        return redirect()->route('admin.articles.index')
        ->with('success','article sudah di tambah boskuu!');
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
        $article = Article::findOrFail($id);
        return view('admin.articles.edit',compact('article'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $article= Article::findOrFail($id);

        $thumbnailPath = $article->thumbnail;

        if($request->hasFile('thumbnail')){
            if($article->thumbnail){
                Storage::disk('public')
                ->delete($article->thumbnail);
            };

            $thumbnailPath = $request->file('thumbnail')
            ->store('articles', 'public');
        }

        $article->update([
            'title'=>$request->title,
            'slug'=> Str::slug($request->title).Str::random(4),
            'category'=>$request->category,
            'thumbnail'=> $thumbnailPath,
            'content'=> $request->content,
            'status'=> $request->status,
        ]);


        return redirect()->route('admin.articles.index')
        ->with('success','Artikel berhasil di perbarui boskuuu!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $articles = Article::findOrFail($id);

        if($articles->thumbnail){
            Storage::disk('public')
            ->delete($articles->thumbnail);
        }
        $articles->delete();

        return redirect()->Route('admin.articles.index')
        ->with('success','article mu dah di hapus wok');
    }
}
