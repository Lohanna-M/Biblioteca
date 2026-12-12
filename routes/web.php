<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;



Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'postLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/', [IndexController::class, "index"]);

    Route::prefix("livros")->group(function () {
        Route::get("/", [LivroController::class, "index"]);
        Route::get("/cadastro", [LivroController::class, "create"]);
        Route::post("/cadastro", [LivroController::class, "store"]);
        Route::get("/editar/{id}", [LivroController::class, "edit"]);
        Route::put("/editar/{id}", [LivroController::class, "update"]);
        Route::delete("/{id}", [LivroController::class, "destroy"]);
    });

    Route::prefix("clientes")->group(function () {
        Route::get("/", [ClienteController::class, "index"]);
        Route::get("/cadastro", [ClienteController::class, "create"]);
        Route::post("/cadastro", [ClienteController::class, "store"]);
        Route::get("/editar/{id}", [ClienteController::class, "edit"]);
        Route::put("/editar/{id}", [ClienteController::class, "update"]);
        Route::delete("/{id}", [ClienteController::class, "destroy"]);
    });

    Route::prefix("reservas")->group(function () {
        Route::get("/", [ReservaController::class, "index"]);
        Route::get("/cadastro", [ReservaController::class, "create"]);
        Route::post("/cadastro", [ReservaController::class, "store"]);
        Route::get("/editar/{id}", [ReservaController::class, "edit"]);
        Route::put("/editar/{id}", [ReservaController::class, "update"]);
        Route::delete("/{id}", [ReservaController::class, "destroy"]);
    });
});
