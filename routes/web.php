<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminChatController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminMaintenanceRequestController;
use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\AdvertisementViewController;
use App\Http\Controllers\AmenityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingAmenityController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CreateAdminController;
use App\Http\Controllers\FeedbaackRatingController;
use App\Http\Controllers\FeedbackAdminController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\FlatController;
use App\Http\Controllers\FlatTenantController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\GuestFlatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IncomeReportController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LeaseAgreementController;
use App\Http\Controllers\LeaseExtentionController;
use App\Http\Controllers\LeaseFlatAdminontroller;
use App\Http\Controllers\LeaseFlatController;
use App\Http\Controllers\LeasePaymentController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\TenantDetailsController;
use App\Http\Controllers\TenantReportController;
use App\Http\Controllers\TenantUpdateProfileController;

use Illuminate\Support\Facades\Route;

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


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about_us');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register/store', [RegisterController::class, 'store'])->name('register.store');
Route::resource('guest_flat', GuestFlatController::class);
Route::get('/forgotpassword', [ForgotPasswordController::class, 'edit'])->name('forgotpassword');
Route::post('/forgotpassword', [ForgotPasswordController::class, 'update'])->name('forgotpassword.update');
Route::resource('change_password', ChangePasswordController::class);

Route::group(['middleware' => 'auth.role_id:1'], function () {
    Route::resource('admindashboard', AdminDashboardController::class);
    Route::resource('flat', FlatController::class);
    Route::resource('admin', CreateAdminController::class);
    Route::resource('tenant_details', TenantDetailsController::class);
    Route::resource('amenity', AmenityController::class);
    Route::resource('advertisement', AdvertisementController::class);
    Route::resource('admin_chat', AdminChatController::class)->only(['index', 'create', 'store']);
    Route::put('admin_chat/{chat_id}/update-read', [AdminChatController::class, 'updateRead'])->name('admin_chat.update_read');
    Route::resource('lease_admin_flat', LeaseFlatAdminontroller::class);
    Route::get('/check-payments', [PaymentController::class, 'checkPaymentsForOngoingMonth'])->name('lease_payment.status');
    Route::resource('annual_tenant', TenantReportController::class);
    Route::resource('annual_income', IncomeReportController::class);
    Route::resource('feedbaack_rating', FeedbaackRatingController::class);
});

Route::group(['middleware' => 'auth.role_id:3'], function () {
    Route::resource('flat_tenant', FlatTenantController::class);
    Route::resource('tenant_update_profile', TenantUpdateProfileController::class);
    Route::resource('maintenance_request', MaintenanceRequestController::class);
    Route::resource('feedback', FeedbackController::class);
    Route::resource('advertisement_view', AdvertisementViewController::class);
    Route::resource('tenant_chat', ChatController::class)->only(['create', 'store']);
    Route::post('update_user_read_status', [ChatController::class, 'updateUserReadStatus'])->name('update_user_read_status');
    Route::resource('lease_flat', LeaseFlatController::class);
    Route::resource('lease_extention', LeaseExtentionController::class);
    Route::get('/payment', [PaymentController::class, 'showPaymentForm'])->name('payment.form');
    Route::post('/process-payment', [PaymentController::class, 'processPayment'])->name('payment.process');
    Route::resource('invoice', InvoiceController::class);
});

Route::group(['middleware' => 'auth.role_id:1||2'], function () {
    Route::resource('admin_maintenance_request', AdminMaintenanceRequestController::class);
    Route::resource('feedback_admin', FeedbackAdminController::class);
});


Route::group(['middleware' => 'auth.role_id:2'], function () {
    Route::resource('staffdashboard', StaffDashboardController::class);
    Route::put('/maintenances/{id}/done', '\App\Http\Controllers\AdminMaintenanceRequestController@updateStatus')->name('maintenances.done');
});

Route::group(['middleware' => 'auth.role_id:1||3'], function () {
    Route::resource('amenity_booking', BookingAmenityController::class);
    Route::resource('lease_agreement', LeaseAgreementController::class);
    Route::resource('lease_payment', LeasePaymentController::class);
});
