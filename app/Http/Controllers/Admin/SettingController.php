<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Setting;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting=Setting::firstorCreate([],[
            'shop_name'=>'DapurRasa',
            'whatsapp_number'=>'6281280759980',
        ]);
        return view('admin.settings.index',compact('setting'));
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
        //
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
    public function update(Request $request)
    {
        $request->validate([
            'shop_name'=> 'required|string|max:100',
            'whatsapp_number'=>'required|string|max:25',
            'logo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:5000',

        ]);

        $setting = Setting::firstorFail();

        $logoPath= $setting->logo;

        if( $request->hasFile('logo')){
            if($setting->logo){
                Storage::disk('public')
                ->delete($setting->logo);
            };

            $logoPath = $request->file('logo')
            ->store('settings','public');
        }

        $setting->update([
            'shop_name'=>$request->shop_name,
            'tagline'=>$request->tagline,
            'description'=>$request->description,
            'logo'=>$logoPath,
            'whatsapp_number'=>$request->whatsapp_number,
            'email'=>$request->email,
            'address'=>$request->address,
            'maps_iframe'=>$request->maps_iframe,
            'hours_weekday'=>$request->hours_weekday,
            'hours_weekend'=>$request->hours_weekend,
            'last_order_note'=> $request->last_order_note,
            'instagram_url'=>$request->instagram_url,
            'tiktok_url'=>$request->tiktok_url,
            'facebook_url'=>$request->facebook_url,
            'youtube_url'=>$request->youtube_url,
            'is_open'=>$request->is_open,
        ]);

        return redirect()->back()
        ->with('success','anjayy');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
