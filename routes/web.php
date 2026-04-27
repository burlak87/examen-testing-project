<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return view("welcome");
});

Route::get("/dashboard", function () {
    $user = Auth::user();
    if ($user->isAdmin()) {
        return redirect()->route("admin.dashboard");
    } else {
        return redirect()->route("application.index");
    }
})->name("dashboard");

Route::middleware("auth")->group(function () {
    Route::get("/profile", [ProfileController::class, "edit"])->name(
        "profile.edit",
    );
    Route::patch("/profile", [ProfileController::class, "update"])->name(
        "profile.update",
    );
    Route::delete("/profile", [ProfileController::class, "destroy"])->name(
        "profile.destroy",
    );

    Route::get("/application", [ApplicationController::class, "index"])->name(
        "application.index",
    );
    Route::get("/application/create", [
        ApplicationController::class,
        "create",
    ])->name("application.create");
    Route::post("/application", [ApplicationController::class, "store"])->name(
        "application.store",
    );

    Route::post("/application/{application}/comment", [
        ApplicationController::class,
        "updateComment",
    ])->name("application.comment");

    Route::get("/admin", [AdminController::class, "dashboard"])->name(
        "admin.dashboard",
    );
    Route::post("/admin/application/{application}/status", [
        AdminController::class,
        "updateStatus",
    ])->name("admin.status");
});

require __DIR__ . "/auth.php";
