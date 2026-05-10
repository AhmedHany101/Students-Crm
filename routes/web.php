<?php

use App\Http\Controllers\Admin\AdminCtrl;
use Illuminate\Support\Facades\Route;
//login route
Route::get('/', [AdminCtrl::class, 'loginPage'])->name('login');
//create user 
Route::post('/create/user', [AdminCtrl::class, 'createUser'])->name('createuser');
//check user login data

Route::post('/login', [AdminCtrl::class, 'checkUser'])->name('checkuser');
Route::group(['middleware' => ['isAdmin'], 'prefix' => 'admin'], function () {
    //retrun dashboard
    Route::get('/dashboard', [AdminCtrl::class, 'dashboard'])->name('dashboard');
    //retrun services page
    Route::get('/services', [AdminCtrl::class, 'ServicesPage'])->name('services');
    //retrun add Student page
    Route::get('/student/add', [AdminCtrl::class, 'addStudent']);
    //logout
    Route::get('/logout', [AdminCtrl::class, 'logout'])->name('logout');
    //save student data
    Route::post('/save/student/data', [AdminCtrl::class, 'saveStudent']);
    //add service 
    Route::post('/add/service', [AdminCtrl::class, 'addService']);
    //add service 
    Route::post('/edite/service', [AdminCtrl::class, 'editeService']);
    //delete service
    Route::get('/delete/service/{encryptedId}', [AdminCtrl::class, 'deleteService']);
    //edite student
    Route::get('/edite/student/{encryptedId}', [AdminCtrl::class, 'editStudentData']);
    //save edite student
    Route::post('/edite/student/data', [AdminCtrl::class, 'saveEditeStudent']);
    //mony repeprts
    Route::get('/mony/reports', [AdminCtrl::class, 'monyReports']);
    //make Withdraw
    Route::post('/make/withdraw', [AdminCtrl::class, 'makeWithdraw']);
    //students page
    Route::get('/students', [AdminCtrl::class, 'students']);
    //users
    Route::get('/users', [AdminCtrl::class, 'usersPage']);
    //edite user data
    Route::post('/edite/user', [AdminCtrl::class, 'editeuser']);
    //delete user 
    Route::get('/delete/user/{encryptedId}', [AdminCtrl::class, 'deleteUser']);
    //change student statues
    Route::get('/change/student/statues/{encryptedId}', [AdminCtrl::class, 'changeStudentStatus']);
    Route::get('/admin/mony-reports', [AdminCtrl::class, 'monyReportsFilter'])->name('monyReportsFilter');
    //create invoice 
    Route::get('/create/invoice/{encryptedId}', [AdminCtrl::class, 'generateInvoice']);
    //change invoice satsues
    Route::get('/change/invoice/statues/{encryptedId}', [AdminCtrl::class,'changeInvoiceStatus']);
    //get servicePrice
    Route::get('/get/service/price', [AdminCtrl::class, 'getServicePrice'])->name('servicePrice');
    //admin make deposite
    Route::post('/make/deposite', [AdminCtrl::class, 'makeDeposit']);
    //get delteded user  
    Route::get('/trash', [AdminCtrl::class, 'studentTrash']);
    //delete Withdraw
    Route::get('/delete/withdraw/{transactionId}', [AdminCtrl::class, 'deleteWithdraw']);
    //student payment 
    Route::get('/student/payments/{encryptedId}', [AdminCtrl::class, 'studentPayment']);
    
    
});
