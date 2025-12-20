<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContentTypeController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\GovernmentFacilityController;
use App\Http\Controllers\PartnerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Redirect root to dashboard if authenticated, otherwise to login
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard Routes (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // User Management Routes
    Route::resource('users', UserController::class);
    Route::post('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    
    // Request Management Routes
    Route::resource('requests', RequestController::class);
    Route::post('/requests/{request}/update-status', [RequestController::class, 'updateStatus'])->name('requests.update-status');
    
    // Project Management Routes
    Route::resource('projects', ProjectController::class);
    Route::post('/projects/{project}/toggle-active', [ProjectController::class, 'toggleActive'])->name('projects.toggle-active');
    Route::post('/projects/{project}/toggle-featured', [ProjectController::class, 'toggleFeatured'])->name('projects.toggle-featured');
    
    // News Management Routes
    Route::resource('news', NewsController::class);
    Route::post('/news/{news}/toggle-featured', [NewsController::class, 'toggleFeatured'])->name('news.toggle-featured');
    
    // Advertisement Management Routes
    Route::resource('advertisements', AdvertisementController::class);
    Route::post('/advertisements/{advertisement}/toggle-active', [AdvertisementController::class, 'toggleActive'])->name('advertisements.toggle-active');
    
    // Service Management Routes
    Route::resource('services', ServiceController::class);
    Route::post('/services/{service}/toggle-featured', [ServiceController::class, 'toggleFeatured'])->name('services.toggle-featured');
    
    // Content Management Routes
    Route::resource('pages', PageController::class);
    Route::post('/pages/{page}/toggle-active', [PageController::class, 'toggleActive'])->name('pages.toggle-active');
    
    Route::resource('content-types', ContentTypeController::class);
    Route::post('/content-types/{contentType}/toggle-active', [ContentTypeController::class, 'toggleActive'])->name('content-types.toggle-active');
    
    Route::resource('contents', ContentController::class);
    Route::post('/contents/{content}/toggle-active', [ContentController::class, 'toggleActive'])->name('contents.toggle-active');
    
    // Government Facilities Management Routes
    Route::resource('government-facilities', GovernmentFacilityController::class);
    Route::post('/government-facilities/{governmentFacility}/toggle-featured', [GovernmentFacilityController::class, 'toggleFeatured'])->name('government-facilities.toggle-featured');
    Route::post('/government-facilities/{governmentFacility}/toggle-active', [GovernmentFacilityController::class, 'toggleActive'])->name('government-facilities.toggle-active');
    
    // Partners Management Routes
    Route::resource('partners', PartnerController::class);
    Route::post('/partners/{partner}/toggle-featured', [PartnerController::class, 'toggleFeatured'])->name('partners.toggle-featured');
    Route::post('/partners/{partner}/toggle-active', [PartnerController::class, 'toggleActive'])->name('partners.toggle-active');
});
