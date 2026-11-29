<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\admin\HomeController;
use App\Http\Controllers\admin\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\admin\HomeSliderController;
use App\Http\Controllers\admin\DestinationController;
use App\Http\Controllers\VisitorFeedbackController;
use App\Http\Controllers\admin\VisitorFeedbackAdminController;
use App\Http\Controllers\front\ContactController;
use App\Http\Controllers\SubscribeController;

// FRONTEND BLOG ROUTES
Route::get('/blog', [BlogController::class, 'index']);
Route::get('/blog/{slug}', [BlogController::class, 'show']);

// VISITOR FEEDBACK ROUTES
Route::get('/submit-feedback', [VisitorFeedbackController::class, 'create'])->name('visitor-feedback.create');
Route::post('/submit-feedback', [VisitorFeedbackController::class, 'store'])->name('visitor-feedback.store');

// CONTACT FORM ROUTE
Route::post('/contact-submit', [ContactController::class, 'contact_submit'])->name('contact.submit');
Route::post('/subscribe', [SubscribeController::class, 'store'])->name('subscribe.store');


// ADMIN BLOG ROUTES
Route::get('/admin/blog/create', [BlogController::class, 'create']);
Route::post('/admin/blog/store', [BlogController::class, 'store']);

// ADMIN HOME SLIDER ROUTES
Route::get('/admin/home-sliders', [HomeSliderController::class, 'index'])->name('home-sliders.index');
Route::get('/admin/home-sliders/create', [HomeSliderController::class, 'create'])->name('home-sliders.create');
Route::post('/admin/home-sliders/store', [HomeSliderController::class, 'store'])->name('home-sliders.store');
Route::delete('/admin/home-sliders/delete/{id}', [HomeSliderController::class, 'destroy'])->name('home-sliders.destroy');
Route::get('/admin/home-sliders/edit/{id}', [HomeSliderController::class, 'edit'])->name('home-sliders.edit');
Route::post('/admin/home-sliders/update/{id}', [HomeSliderController::class, 'update'])->name('home-sliders.update');

// ADMIN DESTINATION ROUTES
Route::get('/admin/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/admin/destinations/create', [DestinationController::class, 'create'])->name('destinations.create');
Route::post('/admin/destinations/store', [DestinationController::class, 'store'])->name('destinations.store');
Route::get('/admin/destinations/edit/{id}', [DestinationController::class, 'edit'])->name('destinations.edit');
Route::post('/admin/destinations/update/{id}', [DestinationController::class, 'update'])->name('destinations.update');
Route::delete('/admin/destinations/delete/{id}', [DestinationController::class, 'destroy'])->name('destinations.destroy');

// ADMIN VISITOR FEEDBACK ROUTES
Route::get('/admin/visitor-feedback', [VisitorFeedbackAdminController::class, 'index'])->name('visitor-feedback.index');
Route::post('/admin/visitor-feedback/approve/{id}', [VisitorFeedbackAdminController::class, 'approve'])->name('visitor-feedback.approve');
Route::post('/admin/visitor-feedback/reject/{id}', [VisitorFeedbackAdminController::class, 'reject'])->name('visitor-feedback.reject');
Route::delete('/admin/visitor-feedback/delete/{id}', [VisitorFeedbackAdminController::class, 'destroy'])->name('visitor-feedback.destroy');

Route::get('/test-now', function () {
    return 'web route is working';
});
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/',[AuthsController::class,'index']);

// Route::prefix("admin")->group(function(){
//     Route::get('/',[AuthController::class,'index']);
//     Route::get('/dashboard',[HomeController::class,'dashboard']);
//  });
