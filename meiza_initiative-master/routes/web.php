<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NewsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/blog', function () {
    return view('blog');
});

Route::get('/blog-detail/{id}', [NewsController::class, 'details']);


Route::get('/team', function () {
    return view('team');
});

Route::get('/partner', function () {
    return view('/partner');
});

Route::get('/center', function () {
    return view('center');
});

Route::get('/change', function () {
    return view('change');
});

Route::get('/alignment', function () {
    return view('alignment');
});


Route::get('/project', function () {
    return view('project');
});

Route::get('/program', function () {
    return view('program');
});

Route::get('/news', function () {
    return view('news');
});


Route::get('/success', function () {
    return view('success');
});

Route::get('/contact', function () {
    return view('contact');
});


Route::get('/climate', function () {
    return view('program/climate');
});

Route::get('/conflict', function () {
    return view('program/conflict');
});

Route::get('/congestion', function () {
    return view('program/congestion');
});

Route::get('/food', function () {
    return view('program/food');
});

Route::get('/gov', function () {
    return view('program/gov');
});

Route::get('/health', function () {
    return view('program/health');
});

Route::get('/tech', function () {
    return view('program/tech');
});

Route::get('/youth', function () {
    return view('program/youth');
});






Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


        Route::get('/news', function () {
            return view('admin/news');
        });

        Route::get('/category', function () {
            return view('admin/category');
        });

        Route::post('/category', [CategoryController::class, 'insert']);

        Route::get('/user', function () {
            return view('admin/users');
        });

        Route::get('/post_news', function () {
            return view('admin/post_news');
        });

        Route::post('/post_news', [NewsController::class, 'store']);
        Route::get('/delete/{id}', [App\Http\Controllers\NewsController::class, 'delete']);
        Route::get('/edit/{id}', [App\Http\Controllers\NewsController::class, 'edit']);
        Route::put('/edit/{id}', [App\Http\Controllers\NewsController::class, 'update']);


});


