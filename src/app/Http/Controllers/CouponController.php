<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Shop;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items=Coupon::get();
        return view("coupon.index",compact("items"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $shops=Shop::get();
        return view("coupon.create",compact("shops"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "shop_id"=>"required",
            "code"=>"required",
            "discount"=>"required",
        ],[
            "shop_id.required"=>"エラーが発生しました",
            "code.required"=>"エラーが発生しました",
            "discount.required"=>"エラーが発生しました",
        ]);

        Coupon::create([
            "shop_id"=>$request->shop_id,
            "code"=>$request->code,
            "discount"=>$request->discount,
        ]);
        return redirect(route("coupon.create"))->with(["message"=>"クーポンが登録されました"]);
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
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item=Coupon::find($id);
        $item->delete();
        return redirect(route("coupon.index"));
    }
}
