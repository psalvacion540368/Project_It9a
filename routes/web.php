<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\CarlistingController;
use App\Http\Controllers\CarDetailController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\AboutusController;
use App\Http\Controllers\FaqsController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;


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

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return view('pages.about');
})->name('about');


Route::get('/', function () {
    return view('index');
});
Route::get('index', function () {
    return view('index');
});

Route::get('about-us', function () {
    return view('about-us');
});

Route::get('contact', function () {
    return view('contact');
});

Route::get('adminlogin', function () {
    return view('admin/login');
});

Route::get('admin/dashboard', function () {
    return view('admin/dashboard');
});
Route::get('dashboard', function () {
    return view('admin/dashboard');
});
Route::resource('car_details',CarDetailController::class);


Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/reset-password', [AuthController::class, 'showResetForm'])->name('reset-password.form');
Route::post('/reset-password', [AuthController::class, 'reset-password'])->name('password.update');

Auth::routes();
 
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('upload-car',[CarDetailController::class,'create']);
Route::get('car-listing',[CarDetailController::class,'index']);
Route::get('cardetail/{car_details}',[CarDetailController::class,'show']);
Route::get('myposts/{car_details}',[CarDetailController::class,'userpost']);
Route::get('editcar/{CarDetail}',[CarDetailController::class,'edit']);
Route::get('deletecar/{car_details}',[CarDetailController::class,'destroy']);
Route::get('updatecar/{car_details}',[CarDetailController::class,'update']);
Route::get('withdriver',[CarDetailController::class,'withdriver']);
Route::get('withoutdriver',[CarDetailController::class,'withoutdriver']);
Route::get('allcars',[CarDetailController::class,'allcars']);

Route::get('reg-users',[RegisterController::class,'usersdata']);

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('brands/create', [BrandController::class, 'create'])->name('brands.create');
Route::get('brands/index', [BrandController::class, 'index'])->name('brands.index');
Route::get('vehicles/create', [BrandController::class, 'create'])->name('vehicles.create');
Route::get('vehicles/index', [BrandController::class, 'index'])->name('vehicles.index');
Route::get('bookings/index', [BrandController::class, 'index'])->name('bookings.index');
Route::get('testimonials/index', [BrandController::class, 'index'])->name('testimonials.index');
Route::get('contactqueries/index', [BrandController::class, 'index'])->name('contactqueries.index');
Route::get('users/index', [BrandController::class, 'index'])->name('users.index');
Route::get('pages/index', [BrandController::class, 'index'])->name('pages.index');
Route::get('contactinfo/index', [BrandController::class, 'edit'])->name('contactinfo.edit');
Route::get('subscribers/index', [BrandController::class, 'index'])->name('subscribers.index');



// Route::get('/about-us', [AboutusController::class, 'index'])->name('aboutus');

Route::get('/car-listing', [CarlistingController::class, 'index'])->name('car-listing');
Route::post('/search-car', [CarlistingController::class, 'search'])->name('search-car');
Route::get('/vehicle/{vhid}', [VehicleController::class, 'details'])->name('vehicle.details');
Route::get('/vehicles/{id}', [VehicleController::class, 'show'])->name('vehicles.show');
// Route::get('/faqs', [FaqsController::class, 'index'])->name('faqs');
Route::get('/contact', [FContactusController::class, 'index'])->name('contact-us');

Route::get('/about-us/{type}', [AboutusController::class, 'aboutus'])
    ->name('aboutus')
    // 2. *** The Fix: Constrain the {type} parameter ***
    // This ensures only the listed values are valid for the route.
    // Any other value will result in a 404, preventing unexpected database queries.
    ->where('type', 'aboutus|faqs|privacy|termOfUse');

Route::get('/aboutus', [PageController::class, 'aboutus'])->name('aboutus');
Route::get('/faqs', [PageController::class, 'faqs'])->name('faqs');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-of-use', [PageController::class, 'termsOfUse'])->name('term');
