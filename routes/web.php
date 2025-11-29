<?php

use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\CustomerController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\SystemPermissionController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\VendorMenuPermissionController;
use App\Http\Middleware\HybridAuthMiddleware;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Contracts\Role;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (No Authentication Required)
|--------------------------------------------------------------------------
*/

Route::get('/', [UserController::class, 'UserLoginPage'])->name('login.page');
Route::get('/registration-page', [UserController::class, 'RegistrationPage'])->name('registration.page');
Route::post('/user-login', [UserController::class, 'UserLogin'])->name('userlogin');

Route::get('/otp-send', [UserController::class, 'OtpSendPage'])->name('otp.send');
Route::get('/otp-verify', [UserController::class, 'OtpVerifyPage'])->name('otp.verify');
Route::post('/userSend-otp', [UserController::class, 'sendOTPCode'])->name('send.otp');
Route::post('/otp-varification', [UserController::class, 'VerifyOTP'])->name('otp.varification');
    Route::post('/user-registration', [UserController::class, 'UserRegistration'])->name('user.registration');


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES (HybridAuthMiddleware)
|--------------------------------------------------------------------------
*/

Route::middleware([\App\Http\Middleware\HybridAuthMiddleware::class])->group(function () {

    // DASHBOARD
    Route::get('/dashboard-page', [DashboardController::class, 'dashboardPage'])->name('dashboard.page');


    /*
    |--------------------------------------------------------------------------
    | USER MANAGEMENT
    |--------------------------------------------------------------------------
    */
    Route::get('/user-logout', [UserController::class, 'UserLogOut'])->name('user.logout');
    Route::post('/user-update', [UserController::class, 'UserProfileUpdate'])->name('user.update');
    Route::get('/user-profile', [UserController::class, 'UserProfilePage'])->name('user.profile');
    Route::get('/password-reset', [UserController::class, 'PasswordResetPage'])->name('password.reset');
    Route::post('/password-reset', [UserController::class, 'resetPassword']);


    /*
    |--------------------------------------------------------------------------
    | CATEGORY (Permission Based)
    |--------------------------------------------------------------------------
    */
    Route::prefix('category')->group(function () {
        Route::get('/page', [CategoryController::class, 'CategoryPage'])->name('category.page');
        Route::get('/list', [CategoryController::class, 'CategoryListShow'])->name('category.list.show');
        Route::post('/create', [CategoryController::class, 'CreateCategory'])->name('create.category');
        Route::get('/edit-by-id', [CategoryController::class, 'CategoryEditId'])->name('category.edit.byid');
        Route::post('/update', [CategoryController::class, 'CategoryUpdate'])->name('category.update');
        Route::post('/delete', [CategoryController::class, 'CategoryDelete'])->name('category.delete');
    });


    /*
    |--------------------------------------------------------------------------
    | CUSTOMER (Permission Based)
    |--------------------------------------------------------------------------
    */
    Route::prefix('customer')->group(function () {
        Route::get('/page', [CustomerController::class, 'CustomerPage'])->name('customer.page');
        Route::get('/list', [CustomerController::class, 'CustomerListShow'])->name('customer.list.show');
        Route::post('/create', [CustomerController::class, 'CreateCustomer'])->name('create.customer');
        Route::get('/edit-by-id', [CustomerController::class, 'CustomerEditId'])->name('customer.edit.byid');
        Route::post('/update', [CustomerController::class, 'CustomerUpdate'])->name('customer.update');
        Route::post('/delete', [CustomerController::class, 'CustomerDelete'])->name('customer.delete');
    });


    /*
    |--------------------------------------------------------------------------
    | PERMISSION MANAGEMENT (Super Admin + Vendor Admin)
    |--------------------------------------------------------------------------
    */
    Route::prefix('permission')->controller(RoleController::class)->group(function () {
        Route::get('/list', 'AllPermission')->name('permission.list');
        Route::post('/store', 'PermissionStore')->name('permission.store');
        Route::get('/edit-by-id', 'PermissionEdit')->name('permission.edit');
        Route::post('/update', 'PermissionUpdate')->name('permission.update');
        Route::post('/delete', 'PermissionDelete')->name('permission.delete');
        Route::get('/api/list', 'PermissionList')->name('permission.api.list');
         Route::get('export', 'PermissionExport')->name('permission.export');
    });


    /*
    |--------------------------------------------------------------------------
    | ROLE MANAGEMENT (Super Admin + Vendor Admin)
    |--------------------------------------------------------------------------
    */
    Route::prefix('role')->controller(RoleController::class)->group(function () {
        Route::get('/list', 'AllRole')->name('role.list');
        Route::get('/api/list', 'RoleList')->name('role.api.list');
        Route::post('/store', 'RoleStore')->name('role.store');
        Route::get('/edit-by-id', 'RoleEdit')->name('role.edit');
        Route::post('/update', 'RoleUpdate')->name('role.update');
        Route::post('/delete', 'RoleDelete')->name('role.delete');
    });


    /*
    |--------------------------------------------------------------------------
    | ROLE PERMISSION ASSIGN (Super Admin + Vendor Admin)
    |--------------------------------------------------------------------------
    */
    Route::prefix('roles')->controller(RoleController::class)->group(function () {
        Route::get('/add-permission', 'AddRolesPermission')->name('add.roles.permission');
        Route::post('/permission/store', 'RoleStorepermission')->name('roles.permission.store');
        Route::get('/all-permissions/view', 'allPermissionViewPage')->name('all.permission.view.page');
        Route::post('/all-permissions', 'AllRolePermission')->name('all.roles.permission');
        Route::get('/permission/edit/{id}', 'RolePermissionEdit')->name('admin.role.permission.editbyid');
        Route::post('/permission/update/{id}', 'RolePermissionUpdate')->name('admin.role.permission.update');
        Route::delete('/permission/delete/{id}', 'RolePermissionDelete')->name('admin.role.permission.delete');
        
    });

Route::prefix('system')->controller(SystemPermissionController::class)->group(function(){
    Route::get('/vendor-permission', 'VendorSystemPermission')->name('vendor.system.permission');
    Route::get('/vendor-permission-get', 'VendorSystemPermissionGet')->name('vendor.system.permission.get');
Route::post('/vendor-permission-status', 'VendorSystemPermissionStatus')->name('vendor.system.permission.status');
Route::post('/vendor-user-delete', 'VendorUserDataDelete')->name('vendor.user.data.delete');
});



    /*
    |--------------------------------------------------------------------------
    | ADMIN USER MANAGEMENT (Super Admin + Vendor Admin)
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->controller(RoleController::class)->group(function () {
        Route::get('users/view', 'AdminUserViewPage')->name('all.admin.user.view.page');
        Route::get('all/admin/user/', 'AllAdminUser')->name('all.admin.user');
        Route::post('admin/user/store', 'AdminUserStore')->name('admin.user.store');
        Route::get('user/edit/{id}', 'AdminUserEdit')->name('admin.user.editbyid');
        Route::post('user/update', 'AdminUserUpdate')->name('admin.user.update');
        Route::get('user/delete/{id}', 'AdminUserDelete')->name('admin.user.delete');
    });


    /*
    |--------------------------------------------------------------------------
    | VENDOR MENU PERMISSIONS (Super Admin Only)
    |--------------------------------------------------------------------------
    */
    Route::prefix('vendor/menu')->controller(VendorMenuPermissionController::class)->group(function () {
        Route::get('/permissions', 'index')->name('vendor.menu.permissions');
        Route::get('/permission/list', 'getAllVendorPermissions')->name('vendor.menu.permission.list');
        Route::get('/permission/edit/{vendorId}', 'getVendorPermissions')->name('vendor.menu.permission.edit');
        Route::post('/permission/store', 'storeVendorPermissions')->name('vendor.menu.permission.store');
        Route::delete('/permission/delete/{vendorId}', 'deleteVendorPermissions')->name('vendor.menu.permission.delete');
    });

});


/*
|--------------------------------------------------------------------------
| LEGACY ROUTES (Still Protected)
|--------------------------------------------------------------------------
*/

Route::middleware(['hybrid.auth'])->group(function () {

    // Category Legacy
    Route::get('/get-category-list', [CategoryController::class, 'CategoryListShow']);
    Route::post('/create-category', [CategoryController::class, 'CreateCategory']);
    Route::post('/category-delete', [CategoryController::class, 'CategoryDelete']);
    Route::get('/category-edit-ById', [CategoryController::class, 'CategoryEditId']);
    Route::post('/category-update', [CategoryController::class, 'CategoryUpdate']);
    Route::get('/category-page', [CategoryController::class, 'CategoryPage']);

    // Customer Legacy
    Route::post('/create-customer', [CustomerController::class, 'CreateCustomer']);
    Route::get('/get-customer-list', [CustomerController::class, 'CustomerListShow']);
    Route::post('/customer-delete', [CustomerController::class, 'CustomerDelete']);
    Route::get('/customer-edit-ById', [CustomerController::class, 'CustomerEditId']);
    Route::post('/customer-update', [CustomerController::class, 'CustomerUpdate']);
    Route::get('/customer-page', [CustomerController::class, 'CustomerPage']);
});
