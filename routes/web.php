<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

Route::get("/", [UserController::class, "index"]);
Route::get("/reg", [UserController::class, "reg"]);
Route::get("/auth", [UserController::class, "auth"]);
Route::post("/reg", [AuthController::class, "reg"])->name('reg');
Route::post("/auth", [AuthController::class, "auth"])->name('auth');
Route::middleware("auth")->group(function () {
    Route::get("/logout", [AuthController::class, "logout"]);
    Route::get("/add_post", [UserController::class, "add_post"]);
    Route::post("/create_post", [UserController::class, "create_post"])->name('create_post');
    Route::delete("/delete_post/{id}", [UserController::class, "delete"])->name('delete_post');
});
