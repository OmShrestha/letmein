<?php

use App\Http\Controllers\Admin\SummernoteController;
use App\Http\Controllers\Frontend\BlogsController;
use App\Http\Controllers\Frontend\MemberController;
use App\Http\Controllers\Frontend\TeamController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\DynamicController;
use App\Http\Controllers\Frontend\PagesController;
use App\Http\Controllers\Frontend\PortfoliosController;
use App\Http\Controllers\Frontend\ServicesController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Frontend\WelcomeController;
use App\Http\Controllers\Frontend\LanguageController;
use App\Http\Controllers\Frontend\SupportController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;
use UniSharp\LaravelFilemanager\Lfm;

/**
 * Routes for Website Visitors
 */

Route::get('/', [WelcomeController::class, 'index'])->name('homepage');
Route::get('/about', 'App\Http\Controllers\Frontend\MainController@about')->name('about');
Route::get('/gallery', [GalleryController::class, 'index'])->name('frontend.index');


Route::get('lang/{lang}', [LanguageController::class, 'change'])->name('frontend.changeLanguage');

Route::group(['prefix' => 'services'], function () {
    Route::get('/', 'App\Http\Controllers\Frontend\ServiceController@index')->name('services');
    Route::get('/{service}', 'App\Http\Controllers\Frontend\ServiceController@show')->name('services.single');
});

Route::get('/faqs', [SupportController::class, 'faqs'])->name('faqs');
Route::get('/contact', [SupportController::class, 'contact'])->name('contact');
Route::get('/appointment-booking', [SupportController::class, 'appointment'])->name('appointment');
Route::post('/appointment/ajax', [SupportController::class, 'ajaxSubmit'])->name('appointment.ajax.submit');

Route::get('/bmi-calculator', function () {
    return view('frontend.bmi-calculator');
});

/**
 * Portfolios Routes
 */
Route::group(['as' => 'frontend.', 'middleware' => ['web', 'set.lang']], function () {
    Route::resource('/portfolios', PortfoliosController::class)->only(['index', 'show']);
});

Route::post('/subscribe', [ContactController::class, 'subscribe'])->name('subscribe');

/**
 * File and Media Manager Routes
 */
Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth:admin', 'setLfmPath']], function () {
    Lfm::routes();
    Route::post('summernote/upload', [SummernoteController::class, 'uploadFileManager'])->name('lfm.summernote.upload');
});

Route::get('/category/{category}', [BlogsController::class, 'category'])->name('blogs.category');

/**
 * Blogs routes
 */
// Specific blogs listing route must come before catch-all slug route
Route::get('/blogs', [BlogsController::class, 'index'])->name('blogs');

Route::get('/{slug}', [SupportController::class, 'handle'])->name('universal.route');


