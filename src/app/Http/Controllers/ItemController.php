<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Shop;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items=Item::get();
        return view("item.index",compact("items"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $shops=Shop::get();
        return view("item.create",compact("shops"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "shop_id"=>"required",
            "name"=>"required",
            "price"=>"required",
        ],[
            "shop_id.required"=>"エラーが発生しました",
            "name.required"=>"エラーが発生しました",
            "price.required"=>"エラーが発生しました",
        ]);

        Item::create([
            "shop_id"=>$request->shop_id,
            "name"=>$request->name,
            "price"=>$request->price,
        ]);
        return redirect(route("item.create"))->with(["message"=>"商品情報が登録されました"]);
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
        $shops=Shop::get();
        $item=Item::find($id);
        return view("item.edit",compact("shops","item"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "shop_id"=>"required",
            "name"=>"required",
            "price"=>"required",
        ],[
            "shop_id.required"=>"エラーが発生しました",
            "name.required"=>"エラーが発生しました",
            "price.required"=>"エラーが発生しました",
        ]);

        $item=Item::find($id);
        $item->update([
            "shop_id"=>$request->shop_id,
            "name"=>$request->name,
            "price"=>$request->price,
        ]);
        return redirect(route("item.edit",$id))->with(["message"=>"商品情報が更新されました"]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item=Item::find($id);
        $item->delete();
        return redirect(route("item.index"));
    }
}
