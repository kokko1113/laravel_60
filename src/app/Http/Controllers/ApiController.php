<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Order;
use Illuminate\Http\Request;

use function PHPUnit\Framework\isArray;

class ApiController extends Controller
{
    public function getItem(Request $request)
    {
        $query = Item::query();
        if ($request->shop_id) {
            $query->where("shop_id", $request->shop_id);
        }
        if ($request->price) {
            $query->where("price", "=", $request->price);
        }
        if ($request->title) {
            $query->where("name", "LIKE", "%" . $request->title . "%");
        }

        $items = $query->get();
        if (!$items) {
            return response()->json(["error" => "エラー"], 404);
        }
        return response()->json($items, 200);
    }

    public function postOrder(Request $request)
    {
        if (!$request->item_id || !$request->address || !$request->price) {
            return response()->json(["error" => "エラー"], 404);
        }
        // return "a";
        Order::create([
            "item_id" => $request->item_id,
            "code" => $request->coupon_code ? $request->coupon_code : null,
            "address" => $request->address,
            "price" => $request->price,
        ]);
        return response()->json(["message" => "成功"], 201);
    }
}
