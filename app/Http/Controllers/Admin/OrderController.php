<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index( Request $request)
    {
        $orders = Order::latest();

        if($request->filled('status')){
            $orders->where('status',$request->status);
        }
        $orders = $orders->get();
        return view('admin.orders.index',compact('orders'));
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
    public function update(Request $request, string $id)
    {
        $orders= Order::findOrFail($id);

        $request->validate([
            'status'=> 'required|in:pending,processing,delivered,completed,cancelled',
        ]);

        $orders->update([
            'status'=> $request->status
        ]);

        return redirect()->back()
        ->with('success','orderan sudah di update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $orders = Order::findOrFail($id);
        $orders->delete();

        return redirect()->back()
        ->with('success','orderan dah di hapus');
    }
}
