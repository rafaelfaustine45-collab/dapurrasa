<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Menu;

class OrderController extends Controller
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
            'menu_id'=>'required|exists:menus,id',
            'qty'=>'required|integer|min:1|max:100',
            'customer_name'=>'required|string|max:100',
            'customer_phone'=>'required|string|max:25',
            'customer_email'=>'nullable|email|max:100',
            'order_type'=>'required|in:delivery,pickup,dine-in',
            'delivery_address'=>'nullable|string|max:500',
            'notes'=>'nullable|string|max:500',
        ]);

        $menu=Menu::findorFail($request->menu_id);
        $totalAmount=$menu->price * $request->qty;
        $orderItems=$request->qty .'x ' .$menu->name;
        $orderNumber='#ORD-'. date('ymd').rand(100,999);

        Order::create([
            'order_number'=> $orderNumber,
            'customer_name'=>$request->customer_name,
            'customer_phone'=>$request->customer_phone,
            'customer_email'=>$request->customer_email,
            'delivery_address'=>$request->delivery_address,
            'order_type'=>$request->order_type,
            'order_items'=>$orderItems,
            'total_amount'=>$totalAmount,
            'status'=>'pending',
            'notes'=>$request->notes,
        ]);

        return back()->with('order_success','Pesanan '. $orderNumber .' Berhasil dikirim !!');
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
