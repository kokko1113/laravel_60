<?php

use App\Http\Controllers\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get("/items",[ApiController::class,"getItem"])->name("getItem");
Route::post("/order",[ApiController::class,"postOrder"])->name("postOrder");