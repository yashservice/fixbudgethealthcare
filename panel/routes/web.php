<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\AmbulanceController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\PatientBookingController;
use App\Http\Controllers\WebsiteController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('', function () {
    return view('web.index');
});

Route::get('/', [WebsiteController::class, 'index'])->name('web.index');
Route::get('/hospital-list', [WebsiteController::class, 'getHospitalList'])->name('web.hospitals');
Route::get('/hospital-package-list', [WebsiteController::class, 'getHospitalPackageList'])->name('web.hospital.packages');
Route::get('/select-package', [WebsiteController::class, 'selectPackage'])->name('web.select.package');

Auth::routes([
    'register' => false, // Registration Routes...
    'reset' => false, // Password Reset Routes...
    'verify' => false, // Email Verification Routes...
]);

Route::resource('products', ProductController::class);

Route::middleware(['auth'])->group(function () {
    Route::get('logout', [HomeController::class, 'logout'])->name('logout');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/change-password', [HomeController::class, 'getChangePassword'])->name('password.change.get');
    Route::post('/change-password', [HomeController::class, 'postChangePassword'])->name('password.change.post');
    Route::resource('hospitals', HospitalController::class);
    Route::resource('departments', DepartmentController::class);
    Route::resource('designations', DesignationController::class);
    Route::resource('doctors', DoctorController::class);
    Route::get('doctors_list', [DoctorController::class, 'list'])->name('doctors.list');
    Route::post('/doctors/modal-update/{id}', [DoctorController::class, 'modalUpdate'])->name('doctors.modalUpdate');


    Route::resource('packages', PackageController::class);
    Route::resource('ambulances', AmbulanceController::class);
    Route::resource('drivers', DriverController::class);
    Route::resource('agents', AgentController::class);
    Route::resource('patient-bookings', PatientBookingController::class);

    Route::get('get-packages-by-hospital-id', [HomeController::class, 'getPackagesByHospitalID'])->name('get-packages-by-hospital-id');
    Route::get('get-doctors-by-hospital-id', [HomeController::class, 'getDoctorsByHospitalID'])->name('get-doctors-by-hospital-id');
    Route::get('get-doctors-by-package-id', [HomeController::class, 'getDoctorsByPackageID'])->name('get-doctors-by-package-id');
});

Route::get('users', [UserController::class, 'index'])->name('users.index');
// Route::get('login', [AuthController::class, 'index'])->name('login');
// Route::post('post-login', [AuthController::class, 'postLogin'])->name('login.post');
// Route::get('registration', [AuthController::class, 'registration'])->name('register');
// Route::post('post-registration', [AuthController::class, 'postRegistration'])->name('register.post');
// Route::get('dashboard', [AuthController::class, 'dashboard']);
// Route::get('logout', [AuthController::class, 'logout'])->name('logout');

// /*------------------------------------------
// --------------------------------------------
// All Normal Users Routes List
// --------------------------------------------
// --------------------------------------------*/
// Route::middleware(['auth', 'user-access:user'])->group(function () {

//     Route::get('/home', [HomeController::class, 'index'])->name('home');
// });

/*------------------------------------------
--------------------------------------------
All Admin Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:Admin'])->group(function () {
    Route::get('/admin/dashboard', [HomeController::class, 'adminHome'])->name('admin.home');
});

/*------------------------------------------
--------------------------------------------
All Agent Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:Agent'])->group(function () {
    Route::get('/agent/dashboard', [HomeController::class, 'agentHome'])->name('agent.home');
});
