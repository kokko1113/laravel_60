<?php

use App\Http\Controllers\CouponController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::prefix("admin")->group(function(){
    Route::get("/logout",[LoginController::class,"login"])->name("login");
    Route::post("/",[LoginController::class,"check"])->name("check");
    
    Route::middleware(["auth","cache.headers:no_store;max_age=0"])->group(function(){
        Route::get("/",[LoginController::class,"logout"])->name("logout");

        Route::prefix("item")->as("item.")->group(function (){
            Route::get("/",[ItemController::class,"index"])->name("index");
            Route::get("/create",[ItemController::class,"create"])->name("create");
            Route::post("/create",[ItemController::class,"store"])->name("store");
            Route::get("/{id}",[ItemController::class,"edit"])->name("edit");
            Route::patch("/{id}",[ItemController::class,"update"])->name("update");
            Route::delete("/{id}",[ItemController::class,"destroy"])->name("destroy");
        });

        Route::prefix("coupon")->as("coupon.")->group(function (){
            Route::get("/",[CouponController::class,"index"])->name("index");
            Route::get("/create",[CouponController::class,"create"])->name("create");
            Route::post("/create",[CouponController::class,"store"])->name("store");
            Route::delete("/{id}",[CouponController::class,"destroy"])->name("destroy");
        });
    });
});
