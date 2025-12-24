<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\DoctorsController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\BillingController;
use App\Http\Controllers\Api\BillingItemController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\AdmissionController;





Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/doctors-lists', [DoctorsController::class, 'index2']);
Route::get('/doctor-details/{id}', [DoctorsController::class, 'details']);

// Route::middleware('auth:Api')->group(function () {
//     Route::get('/user', [AuthController::class, 'user']);
// });

Route::middleware('jwt')->group(function () {
    
 Route::get('/users', [UserController::class, 'index']);
 Route::get('/doctors', [DoctorsController::class, 'index']);
 Route::post('/create-doctor', [DoctorsController::class, 'store']);
 Route::delete('/doctor/{id}', [DoctorsController::class, 'destroy']);


Route::get('/patients', [PatientController::class, 'index']);
Route::post('/patients', [PatientController::class, 'store']);
Route::get('/patients/{id}', [PatientController::class, 'show']);
Route::put('/patients/{id}', [PatientController::class, 'update']);
Route::delete('/patients/{id}', [PatientController::class, 'destroy']);



Route::get('/invoice/{id}', [InvoiceController::class, 'show']);
Route::post('/invoice', [InvoiceController::class, 'store']);
Route::put('/invoice/{id}', [InvoiceController::class, 'update']);
Route::delete('/invoice/{id}', [InvoiceController::class, 'destroy']);


Route::get('/appointments', [AppointmentController::class, 'index']);
Route::get('/appointments/{id}', [AppointmentController::class, 'show']);
Route::post('/appointments-create', [AppointmentController::class, 'store']);
Route::put('/appointments/{id}', [AppointmentController::class, 'update']);
Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']);

Route::get('/billings', [BillingController::class, 'index']);
Route::post('/billing/create', [BillingController::class, 'store']);
Route::get('/billings/{id}', [BillingController::class, 'show']);
Route::get('/billings2', [InvoiceController::class, 'index']);


Route::get('patients', [PatientController::class, 'index']); // List all patients
Route::post('patients', [PatientController::class, 'store']); // Create patient
Route::get('patients/{id}', [PatientController::class, 'show']); // Get single patient
Route::put('patients/{id}', [PatientController::class, 'update']); // Update patient
Route::delete('patients/{id}', [PatientController::class, 'destroy']); // Delete patient


Route::get('/rooms', [RoomController::class, 'index']);
Route::post('/rooms', [RoomController::class, 'store']);


Route::get('/admissions', [AdmissionController::class, 'index']);
Route::post('/admissions/create', [AdmissionController::class, 'store']);
Route::get('/admissions/{id}', [AdmissionController::class, 'show']);
Route::put('/admissions/update/{id}', [AdmissionController::class, 'update']);
Route::delete('/admissions/delete/{id}', [AdmissionController::class, 'destroy']);



// Billing Items Routes
Route::get('/billing-items', [BillingItemController::class, 'index']);
Route::post('/billing-items', [BillingItemController::class, 'store']);
Route::get('/billing-items/{id}', [BillingItemController::class, 'show']);
Route::put('/billing-items/{id}', [BillingItemController::class, 'update']);
Route::delete('/billing-items/{id}', [BillingItemController::class, 'destroy']);



   
});

