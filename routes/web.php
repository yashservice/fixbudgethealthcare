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
use App\Http\Controllers\TestController;
use App\Http\Controllers\AdController;
use App\Http\Controllers\BlogController;

use App\Http\Controllers\UserLoginController;
use App\Http\Controllers\UserRegisterController;

Route::get('user/login', [UserLoginController::class, 'showLoginForm'])->name('user.login');
Route::post('user/login', [UserLoginController::class, 'login']);

Route::get('user/register', [UserRegisterController::class, 'showRegistrationForm'])->name('user.register');
Route::post('user/register', [UserRegisterController::class, 'register']);

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('', function () {
    return view('web.index');
});

Route::get('/', [WebsiteController::class, 'index'])->name('web.index');


Auth::routes([
    'register' => false, // Registration Routes...
    'reset' => false, // Password Reset Routes...
    'verify' => false, // Email Verification Routes...
]);

Route::resource('products', ProductController::class);

Route::get('/test', [TestController::class, 'index'])->name('test');

Route::get('/hospital-list', [WebsiteController::class, 'getHospitalList'])->name('web.hospitals');

Route::get('/diagnostics-list', [WebsiteController::class, 'getDiagnostiList'])->name('web.diagnostics');

Route::get('/blog/{slug}', [WebsiteController::class, 'blogDetail']);
Route::get('/blog-list', [WebsiteController::class, 'bloglist'])->name('web.bloglist');

Route::get('/department-wise-packages/{department_id}', [WebsiteController::class, 'getDepartmentWisePackages'])->name('web.department.packages');

Route::middleware(['auth'])->group(function () {
    Route::get('/hospital-doctor-list', [WebsiteController::class, 'getHospitalDoctorList'])->name('web.hospital.doctors');
    Route::get('/hospital-doctor-appointment', [WebsiteController::class, 'getHospitalDoctorAppointment'])->name('web.hospital.doctor.appointment');
    Route::get('/select-package', [WebsiteController::class, 'selectPackage'])->name('web.select.package');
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
    Route::resource('ads', AdController::class); 
    Route::resource('blogs', BlogController::class);

    Route::resource('patient-bookings', PatientBookingController::class);
    Route::post('add-patient-booking-log', [PatientBookingController::class, 'addPatientBookingLog'])->name('add-patient-booking-log');
    Route::get('get-states-by-country-id', [HomeController::class, 'getStatesByCountryID'])->name('get-states-by-country-id');
    Route::get('get-packages-by-hospital-id', [HomeController::class, 'getPackagesByHospitalID'])->name('get-packages-by-hospital-id');
    Route::get('get-doctors-by-hospital-id', [HomeController::class, 'getDoctorsByHospitalID'])->name('get-doctors-by-hospital-id');
    Route::get('get-doctors-by-package-id', [HomeController::class, 'getDoctorsByPackageID'])->name('get-doctors-by-package-id');

    //patient billing
    Route::get('/patient/{id}', [PatientBookingController::class, 'patientDetail'])->name('patient.patient_detail');

    Route::get('/hospitalopd/{id}/{vtype}', [HomeController::class, 'hospitalDetail'])->name('hospital.hospital_detail');

    Route::post('/patient/add-package', [PatientBookingController::class, 'addPackage'])
    ->name('patient.add.package');
    Route::put('patient/cancel-package/{id}', [PatientBookingController::class, 'cancelPackage'])->name('patient.cancel.package');

    Route::post('patient/add-receipt', [PatientBookingController::class, 'addReceipt'])->name('patient.add.receipt');

    Route::post('/patient/discharge', [PatientBookingController::class, 'discharge'])
    ->name('patient.discharge');
    
    Route::post('/patient/final', [PatientBookingController::class, 'final'])
    ->name('patient.final');

    Route::get('/patient/{id}/final-bill-print',
        [PatientBookingController::class, 'printFinalBill']
    )->name('patient.final.bill.print');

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

/*------------------------------------------
--------------------------------------------
All Agent Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:Hospital'])->group(function () {
    Route::get('/hospital/dashboard', [HomeController::class, 'hospitalHome'])->name('hospital.home');
});

/*------------------------------------------
--------------------------------------------
All User Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:User'])->group(function () {
    Route::get('/user/dashboard', [HomeController::class, 'userHome'])->name('user.home');
});
