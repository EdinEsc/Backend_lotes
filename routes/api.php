<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\VideoController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\AdminImageController;
use App\Http\Controllers\Api\ReferenciaController;
use App\Http\Controllers\Api\AdminMessageController;
use App\Http\Controllers\Api\GalleryImageController;
use App\Http\Controllers\Api\SectionImageController;

Route::post('/contacto', [ContactController::class, 'store']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/admin/mensajes', [AdminMessageController::class, 'index']);
    Route::post('/admin/imagenes', [AdminImageController::class, 'store']);
    Route::post('/admin/videos', [VideoController::class, 'store']);
    Route::post('/admin/register', [AuthController::class, 'register']);
    Route::get('/admin/users', [UserController::class, 'index']);
    Route::get('/admin/mensajes', [ContactController::class, 'index']);
    Route::post('/admin/section-images', [SectionImageController::class, 'store']);
    Route::post('/admin/imagenes-gallery', [SectionImageController::class, 'store']);
    Route::post('/admin/imagenes-gallery/{id}', [SectionImageController::class, 'update']);
    Route::get('/admin/imagenes-gallery', [SectionImageController::class, 'index']);
    Route::post('/admin/gallery', [GalleryImageController::class, 'store']);
    Route::post('/admin/gallery/{id}', [GalleryImageController::class, 'update']);
    Route::post('/admin/referencias', [ReferenciaController::class, 'store']);
    Route::post('/admin/referencias/{id}', [ReferenciaController::class, 'update']);
    Route::delete('/admin/referencias/{id}', [ReferenciaController::class, 'destroy']);


});


Route::get('/page-image/{key}', [AdminImageController::class, 'getImage']);
Route::get('/section-images', [SectionImageController::class, 'index']);

Route::get('imagenes-gallery', [SectionImageController::class, 'index']);

Route::get('/gallery', [GalleryImageController::class, 'index']);
Route::get('/referencias', [ReferenciaController::class, 'index']);
