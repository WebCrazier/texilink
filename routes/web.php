<?php

use App\Http\Controllers\AssociationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\FeetypeController;
use App\Http\Controllers\AssociationFeeController;
use App\Http\Controllers\CityController;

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


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/logout', [App\Http\Controllers\HomeController::class, 'logout'])->name('logout');

// User Routes

Route::get('/user-list', [App\Http\Controllers\UserController::class, 'index'])->name('user-list');
Route::post('/user-store', [App\Http\Controllers\UserController::class, 'store'])->name('user-store');
Route::get('/user-delete/{id}', [App\Http\Controllers\UserController::class, 'delete'])->name('user-delete');
Route::post('/user-update/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('user-update');
Route::post('/user-avatar-update/{id}', [App\Http\Controllers\UserController::class, 'updateAvatar'])->name('user-update-avatar');

Route::get('/employee-list', [App\Http\Controllers\EmployeeController::class, 'index'])->name('employee-list');
Route::post('/employee-store', [App\Http\Controllers\EmployeeController::class, 'store'])->name('employee-store');
Route::get('/employee-delete/{id}', [App\Http\Controllers\EmployeeController::class, 'delete'])->name('employee-delete');
Route::post('/employee-update/{id}', [App\Http\Controllers\EmployeeController::class, 'update'])->name('employee-update');

Route::get('/association-list', [App\Http\Controllers\AssociationController::class, 'index'])->name('association-list');
Route::post('/association-store', [App\Http\Controllers\AssociationController::class, 'store'])->name('association-store');
Route::get('/association-delete/{id}', [App\Http\Controllers\AssociationController::class, 'delete'])->name('association-delete');
Route::post('/association-update/{id}', [App\Http\Controllers\AssociationController::class, 'update'])->name('association-update');


Route::get('/feetype-list', [FeetypeController::class, 'index'])->name('feetype-list');
Route::post('/feetype-store', [FeetypeController::class, 'store'])->name('feetype-store');
Route::post('/feetype-update/{id}', [FeetypeController::class, 'update'])->name('feetype-update');
Route::post('/feetype-delete/{id}', [FeetypeController::class, 'delete'])->name('feetype-delete');

Route::get('/vehicles-list', [App\Http\Controllers\VehiclesController::class, 'index'])->name('vehicles-list');
Route::post('/vehicles-store', [App\Http\Controllers\VehiclesController::class, 'store'])->name('vehicles-store');
Route::put('/vehicles-update/{id}', [App\Http\Controllers\VehiclesController::class, 'update'])->name('vehicles-update');
Route::delete('/vehicles-delete/{id}', [App\Http\Controllers\VehiclesController::class, 'delete'])->name('vehicles-delete'); // Updated to DELETE
Route::get('vehicles/toggle-status/{id}', [App\Http\Controllers\VehiclesController::class, 'toggleStatus'])->name('vehicles-toggle-status');
Route::post('vehicle-checkout/{id}', [\App\Http\Controllers\VehiclesController::class, 'VehicleCheckout'])->name('vehicles.checkout');
Route::get('/download-invoices', [\App\Http\Controllers\InvoiceController::class, 'downloadAllInvoices'])->name('download.invoices');
Route::get('/vehicles/{id}/invoice', [\App\Http\Controllers\InvoiceController::class, 'downloadInvoice'])->name('vehicles.invoice');

Route::get('/routes-modules-list', [App\Http\Controllers\RoutesModulesController::class, 'index'])->name('routes-modules-list');
Route::post('/routes-modules-store', [App\Http\Controllers\RoutesModulesController::class, 'store'])->name('routes-modules-store');
Route::get('/routes-modules-delete/{id}', [App\Http\Controllers\RoutesModulesController::class, 'delete'])->name('routes-modules-delete');
Route::post('/routes-modules-update/{id}', [App\Http\Controllers\RoutesModulesController::class, 'update'])->name('routes-modules-update');

Route::get('/rank-modules-list', [App\Http\Controllers\RankModulesController::class, 'index'])->name('rank-modules-list');
Route::post('/rank-modules-store', [App\Http\Controllers\RankModulesController::class, 'store'])->name('rank-modules-store');
Route::get('/rank-modules-delete/{id}', [App\Http\Controllers\RankModulesController::class, 'delete'])->name('rank-modules-delete');
Route::post('/rank-modules-update/{id}', [App\Http\Controllers\RankModulesController::class, 'update'])->name('rank-modules-update');

Route::post('/user/update-avatar', [AvatarController::class, 'updateAvatar'])->name('avatar.update');


Route::get('/owners-list', [OwnerController::class, 'index'])->name('owners-list');
Route::post('/owners-store', [OwnerController::class, 'store'])->name('owner-store');
Route::post('/owners-update/{id}', [OwnerController::class, 'update'])->name('owner-update');
Route::get('/owners-delete/{id}', [OwnerController::class, 'delete'])->name('owner-delete');

Route::get('/association-fee-list', [AssociationFeeController::class, 'index'])->name('association-fee-list');
Route::post('/association-fee-store', [AssociationFeeController::class, 'store'])->name('association-fee-store');
Route::post('/association-fee-update/{id}', [AssociationFeeController::class, 'update'])->name('association-fee-update');
Route::post('/association-fee-delete/{id}', [AssociationFeeController::class, 'delete'])->name('association-fee-delete');
Route::post('/association-fees/pay/{id}', [AssociationFeeController::class, 'pay'])->name('association-fee-pay');
Route::get('/association-fee/report/{associationId}', [AssociationFeeController::class, 'generateReport'])->name('association-fee-report');


Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
Route::post('/cities/store', [CityController::class, 'store'])->name('cities-store');
Route::post('/cities/update/{id}', [CityController::class, 'update'])->name('cities-update');
Route::get('/cities/delete/{id}', [CityController::class, 'delete'])->name('cities-delete');

Route::get('/cities/{province}', [AssociationController::class, 'getCities'])->name('get-cities');
