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
use App\Http\Controllers\FormController;
use App\Http\Controllers\ProcessHistoryController;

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
    
    // User Management Routes - Admin only
    Route::middleware(['permission:all'])->group(function () {
        Route::resource('users', UserController::class);
        Route::post('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    });
    
    // Request Management Routes
    // View routes - Admin, Employee, User can view (Employee has insert permission)
    Route::get('/requests', [RequestController::class, 'index'])->middleware('permission:view,all,insert')->name('requests.index');
    // Create routes must come before the wildcard route to avoid 404 on /requests/create
    // Admin and Employee routes (create, edit, update, delete, update-status)
    Route::middleware(['permission:all,insert'])->group(function () {
        Route::get('/requests/create', [RequestController::class, 'create'])->name('requests.create');
        Route::post('/requests', [RequestController::class, 'store'])->name('requests.store');
        Route::get('/requests/{request}/edit', [RequestController::class, 'edit'])->name('requests.edit');
        Route::put('/requests/{request}', [RequestController::class, 'update'])->name('requests.update');
        Route::delete('/requests/{request}', [RequestController::class, 'destroy'])->name('requests.destroy');
        Route::post('/requests/{request}/update-status', [RequestController::class, 'updateStatus'])->name('requests.update-status');
    });
    // Show route after create to prevent collision - All authenticated users can view
    Route::get('/requests/{request}', [RequestController::class, 'show'])->middleware('permission:view,all,insert')->name('requests.show');
    
    // Project Management Routes
    // View routes - All authenticated users (Admin, Employee, User) can view
    Route::get('/projects', [ProjectController::class, 'index'])->middleware('permission:view,all')->name('projects.index');
    // Create routes before wildcard show - Admin only
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    });
    // Admin only routes (edit, update, delete)
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
        Route::post('/projects/{project}/toggle-active', [ProjectController::class, 'toggleActive'])->name('projects.toggle-active');
        Route::post('/projects/{project}/toggle-featured', [ProjectController::class, 'toggleFeatured'])->name('projects.toggle-featured');
    });
    // Show route after create
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->middleware('permission:view,all')->name('projects.show');
    
    // News Management Routes
    Route::get('/news', [NewsController::class, 'index'])->middleware('permission:view,all')->name('news.index');
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
        Route::post('/news', [NewsController::class, 'store'])->name('news.store');
    });
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/news/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
        Route::put('/news/{news}', [NewsController::class, 'update'])->name('news.update');
        Route::delete('/news/{news}', [NewsController::class, 'destroy'])->name('news.destroy');
        Route::post('/news/{news}/toggle-featured', [NewsController::class, 'toggleFeatured'])->name('news.toggle-featured');
    });
    Route::get('/news/{news}', [NewsController::class, 'show'])->middleware('permission:view,all')->name('news.show');
    Route::post('/news/ajax-search', [NewsController::class, 'ajax_search'])->middleware('permission:view,all')->name('news.ajax-search');
    
    // Advertisement Management Routes
    Route::get('/advertisements', [AdvertisementController::class, 'index'])->middleware('permission:view,all')->name('advertisements.index');
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/advertisements/create', [AdvertisementController::class, 'create'])->name('advertisements.create');
        Route::post('/advertisements', [AdvertisementController::class, 'store'])->name('advertisements.store');
    });
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/advertisements/{advertisement}/edit', [AdvertisementController::class, 'edit'])->name('advertisements.edit');
        Route::put('/advertisements/{advertisement}', [AdvertisementController::class, 'update'])->name('advertisements.update');
        Route::delete('/advertisements/{advertisement}', [AdvertisementController::class, 'destroy'])->name('advertisements.destroy');
        Route::post('/advertisements/{advertisement}/toggle-active', [AdvertisementController::class, 'toggleActive'])->name('advertisements.toggle-active');
    });
    Route::get('/advertisements/{advertisement}', [AdvertisementController::class, 'show'])->middleware('permission:view,all')->name('advertisements.show');
    Route::post('/advertisements/ajax-search', [AdvertisementController::class, 'ajax_search'])->middleware('permission:view,all')->name('advertisements.ajax-search');
    
    // Service Management Routes
    Route::get('/services', [ServiceController::class, 'index'])->middleware('permission:view,all')->name('services.index');
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    });
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
        Route::post('/services/{service}/toggle-featured', [ServiceController::class, 'toggleFeatured'])->name('services.toggle-featured');
    });
    Route::get('/services/{service}', [ServiceController::class, 'show'])->middleware('permission:view,all')->name('services.show');
    Route::post('/services/ajax-search', [ServiceController::class, 'ajax_search'])->middleware('permission:view,all')->name('services.ajax-search');
    
    // Content Management Routes
    Route::get('/pages', [PageController::class, 'index'])->middleware('permission:view,all')->name('pages.index');
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/pages/create', [PageController::class, 'create'])->name('pages.create');
        Route::post('/pages', [PageController::class, 'store'])->name('pages.store');
    });
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [PageController::class, 'update'])->name('pages.update');
        Route::delete('/pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy');
        Route::post('/pages/{page}/toggle-active', [PageController::class, 'toggleActive'])->name('pages.toggle-active');
    });
    Route::get('/pages/{page}', [PageController::class, 'show'])->middleware('permission:view,all')->name('pages.show');
    Route::post('/pages/ajax-search', [PageController::class, 'ajax_search'])->middleware('permission:view,all')->name('pages.ajax-search');
    
    Route::get('/content-types', [ContentTypeController::class, 'index'])->middleware('permission:view,all')->name('content-types.index');
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/content-types/create', [ContentTypeController::class, 'create'])->name('content-types.create');
        Route::post('/content-types', [ContentTypeController::class, 'store'])->name('content-types.store');
    });
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/content-types/{contentType}/edit', [ContentTypeController::class, 'edit'])->name('content-types.edit');
        Route::put('/content-types/{contentType}', [ContentTypeController::class, 'update'])->name('content-types.update');
        Route::delete('/content-types/{contentType}', [ContentTypeController::class, 'destroy'])->name('content-types.destroy');
        Route::post('/content-types/{contentType}/toggle-active', [ContentTypeController::class, 'toggleActive'])->name('content-types.toggle-active');
    });
    Route::get('/content-types/{contentType}', [ContentTypeController::class, 'show'])->middleware('permission:view,all')->name('content-types.show');
    
    Route::get('/contents', [ContentController::class, 'index'])->middleware('permission:view,all')->name('contents.index');
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/contents/create', [ContentController::class, 'create'])->name('contents.create');
        Route::post('/contents', [ContentController::class, 'store'])->name('contents.store');
    });
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/contents/{content}/edit', [ContentController::class, 'edit'])->name('contents.edit');
        Route::put('/contents/{content}', [ContentController::class, 'update'])->name('contents.update');
        Route::delete('/contents/{content}', [ContentController::class, 'destroy'])->name('contents.destroy');
        Route::post('/contents/{content}/toggle-active', [ContentController::class, 'toggleActive'])->name('contents.toggle-active');
    });
    Route::get('/contents/{content}', [ContentController::class, 'show'])->middleware('permission:view,all')->name('contents.show');
    Route::post('/contents/ajax-search', [ContentController::class, 'ajax_search'])->middleware('permission:view,all')->name('contents.ajax-search');
    
    // Government Facilities Management Routes
    Route::get('/government-facilities', [GovernmentFacilityController::class, 'index'])->middleware('permission:view,all')->name('government-facilities.index');
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/government-facilities/create', [GovernmentFacilityController::class, 'create'])->name('government-facilities.create');
        Route::post('/government-facilities', [GovernmentFacilityController::class, 'store'])->name('government-facilities.store');
    });
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/government-facilities/{governmentFacility}/edit', [GovernmentFacilityController::class, 'edit'])->name('government-facilities.edit');
        Route::put('/government-facilities/{governmentFacility}', [GovernmentFacilityController::class, 'update'])->name('government-facilities.update');
        Route::delete('/government-facilities/{governmentFacility}', [GovernmentFacilityController::class, 'destroy'])->name('government-facilities.destroy');
        Route::post('/government-facilities/{governmentFacility}/toggle-featured', [GovernmentFacilityController::class, 'toggleFeatured'])->name('government-facilities.toggle-featured');
        Route::post('/government-facilities/{governmentFacility}/toggle-active', [GovernmentFacilityController::class, 'toggleActive'])->name('government-facilities.toggle-active');
    });
    Route::get('/government-facilities/{governmentFacility}', [GovernmentFacilityController::class, 'show'])->middleware('permission:view,all')->name('government-facilities.show');
    Route::post('/government-facilities/ajax-search', [GovernmentFacilityController::class, 'ajax_search'])->middleware('permission:view,all')->name('government-facilities.ajax-search');
    
    // Partners Management Routes
    Route::get('/partners', [PartnerController::class, 'index'])->middleware('permission:view,all')->name('partners.index');
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/partners/create', [PartnerController::class, 'create'])->name('partners.create');
        Route::post('/partners', [PartnerController::class, 'store'])->name('partners.store');
    });
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/partners/{partner}/edit', [PartnerController::class, 'edit'])->name('partners.edit');
        Route::put('/partners/{partner}', [PartnerController::class, 'update'])->name('partners.update');
        Route::delete('/partners/{partner}', [PartnerController::class, 'destroy'])->name('partners.destroy');
        Route::post('/partners/{partner}/toggle-featured', [PartnerController::class, 'toggleFeatured'])->name('partners.toggle-featured');
        Route::post('/partners/{partner}/toggle-active', [PartnerController::class, 'toggleActive'])->name('partners.toggle-active');
    });
    Route::get('/partners/{partner}', [PartnerController::class, 'show'])->middleware('permission:view,all')->name('partners.show');
    Route::post('/partners/ajax-search', [PartnerController::class, 'ajax_search'])->middleware('permission:view,all')->name('partners.ajax-search');
    
    // Projects AJAX Search Route
    Route::post('/projects/ajax-search', [ProjectController::class, 'ajax_search'])->middleware('permission:view,all')->name('projects.ajax-search');
    
    // Forms Management Routes
    Route::get('/forms', [FormController::class, 'index'])->middleware('permission:view,all')->name('forms.index');
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/forms/create', [FormController::class, 'create'])->name('forms.create');
        Route::post('/forms', [FormController::class, 'store'])->name('forms.store');
    });
    Route::middleware(['permission:all'])->group(function () {
        Route::get('/forms/{form}/edit', [FormController::class, 'edit'])->name('forms.edit');
        Route::put('/forms/{form}', [FormController::class, 'update'])->name('forms.update');
        Route::delete('/forms/{form}', [FormController::class, 'destroy'])->name('forms.destroy');
        Route::post('/forms/{form}/toggle-active', [FormController::class, 'toggleActive'])->name('forms.toggle-active');
    });
    Route::get('/forms/{form}', [FormController::class, 'show'])->middleware('permission:view,all')->name('forms.show');
    Route::post('/forms/{form}/submit', [FormController::class, 'submit'])->middleware('permission:view,all,insert')->name('forms.submit');
    Route::post('/forms/ajax-search', [FormController::class, 'ajax_search'])->middleware('permission:view,all')->name('forms.ajax-search');
    
    // Process History Routes
    Route::get('/process-history', [ProcessHistoryController::class, 'index'])->middleware('permission:view,all')->name('process-history.index');
    Route::get('/process-history/{processHistory}', [ProcessHistoryController::class, 'show'])->middleware('permission:view,all')->name('process-history.show');
    Route::post('/process-history/ajax-search', [ProcessHistoryController::class, 'ajax_search'])->middleware('permission:view,all')->name('process-history.ajax-search');
});
