<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Models\Post;

Route::get('/', function () {
    return redirect('/blog');
});

// AUTH - hindi kailangan naka-login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// LAHAT NG NASA LOOB, KAILANGAN NAKA-LOGIN - ito yung 10 pts sa Auth
Route::middleware('auth')->group(function () {
    Route::resource('users', UserController::class);

    Route::get('/blog', function () {
        return view('blog.index');
    })->name('blog');

    Route::get('/my-posts', function () {
        return view('blog.my-posts');
    })->name('my-posts');

    Route::get('/community-posts', function () {
        $posts = Post::with('user')->latest()->get();
        return view('blog.community', compact('posts'));
    })->name('community-posts');
});