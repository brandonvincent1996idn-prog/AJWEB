<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('home', ['title' => 'Home - Akademi Juara']);
})->name('home');

Route::get('/about', function () {
    return view('about', ['title' => 'About Us - Akademi Juara']);
})->name('about');

Route::get('/classes', function () {
    return view('classes', ['title' => 'Classes - Akademi Juara']);
})->name('classes');

Route::get('/community', function () {
    return view('community', ['title' => 'Community - Akademi Juara']);
})->name('community');

Route::get('/blog', function () {
    return view('blog', ['title' => 'Blog - Akademi Juara']);
})->name('blog');

// Blog Category Routes
Route::get('/blog/education', function () {
    return view('blog.education', ['title' => 'Education - Akademi Juara Blog']);
})->name('blog.education');

Route::get('/blog/success', function () {
    return view('blog.success', ['title' => 'Success Stories - Akademi Juara Blog']);
})->name('blog.success');

Route::get('/blog/tips', function () {
    return view('blog.tips', ['title' => 'Tips & Tricks - Akademi Juara Blog']);
})->name('blog.tips');

Route::get('/blog/community', function () {
    return view('blog.community', ['title' => 'Community - Akademi Juara Blog']);
})->name('blog.community');

Route::get('/blog/news', function () {
    return view('blog.news', ['title' => 'News - Akademi Juara Blog']);
})->name('blog.news');

Route::get('/events', function () {
    return view('events');
})->name('events');

// Event Category Routes
Route::get('/events/featured', function () {
    return view('events.featured', ['title' => 'Featured Events - Akademi Juara']);
})->name('events.featured');

Route::get('/events/popular', function () {
    return view('events.popular', ['title' => 'Popular Events - Akademi Juara']);
})->name('events.popular');

Route::get('/events/soon', function () {
    return view('events.soon', ['title' => 'Coming Soon Events - Akademi Juara']);
})->name('events.soon');

// Test page route - Akademi Juara Business Profile
Route::get('/test', function () {
    return view('test', ['title' => 'Akademi Juara - Excellence in Education']);
})->name('test');

// routes untuk navigasi section home



// Admin Routes
Route::prefix('admin')->group(function () {
    // Login routes (guest only)
    Route::get('/login', [AdminController::class, 'showLogin'])->name('admin.login')->middleware('guest.admin');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.post')->middleware('guest.admin');

    // Protected admin routes (requires auth)
    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    });
});
