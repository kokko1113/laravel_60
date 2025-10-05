<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect(route("item.index"));
        }
        return view("login");
    }

    public function check(Request $request)
    {
        $check = $request->only("account", "password");
        if (Auth::guard('shop')->attempt($check)) {
            $request->session()->regenerate();
            return redirect(route("item.index"));
        }
        return back()->withErrors(["error" => "アカウントまたはパスワードが正しくありません"]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->flush();
        return redirect(route("login"));
    }
}
