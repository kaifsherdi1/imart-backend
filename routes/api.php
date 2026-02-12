<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
RegisterController, ProductController, CategoryController,
StateController, DistrictController, CityController,
ZoneController, DashboardController, WalletController,
PayoutController, ComboController, UnitController,
AddressController, BrandController, OrderController,
NotificationController, ReviewController, CouponController,
AttributeController, PaymentController, BankController,
UserController, ProfessionController, ComboCategoryController,
ComboProductController, UserDetailsController, BuyProductController,
RazorpayController, ResetPasswordSmsController,
PhoneNumberVerificationOtpController, ProductItemController,
RoleController, ExcelExportController, ExcelImportController,
UsersController, CartController, WishlistController
};



// --- 1. Public & Auth Routes ---
Route::controller(RegisterController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('distributor-ByAdmin', 'Distributor_register_ByAdmin');
    Route::post('register/distributor', 'registerDistributor');
    Route::post('register-referral', 'registerWthReferral');
    Route::post('register-vendor', 'registerVendor');
    Route::post('login', 'login');
    Route::post('send-otp', 'sendOtp');
    Route::post('verify-otp', 'verifyOtp');
});

// Password reset & OTP routes (Public)
Route::post('password/sms/send-otp', [ResetPasswordSmsController::class , 'sendOtp']);
Route::post('password/sms/verify-otp', [ResetPasswordSmsController::class , 'verifyOtp']);
Route::post('phone-verification/send-otp', [PhoneNumberVerificationOtpController::class , 'sendOtp']);
Route::post('phone-verification/verify-otp', [PhoneNumberVerificationOtpController::class , 'verifyOtp']);

// Public Lookups & Location Data
Route::get('states', [StateController::class , 'index'])->name('states.index');
Route::get('professions', [ProfessionController::class , 'index'])->name('professions.index');
Route::get('state_districts', [DistrictController::class , 'getDistrictByStateID'])->name('districts.getDistrictByStateID');
Route::get('district_cities', [CityController::class , 'getCityByDistrictID'])->name('cities.getCityByDistrictID');
Route::get('city_zones', [ZoneController::class , 'getZoneByCityID'])->name('zones.getZoneByCityID');

// Cart Management (Guest & Authenticated)
Route::get('cart', [CartController::class , 'index']);
Route::post('cart', [CartController::class , 'store']);
Route::put('cart/{itemId}', [CartController::class , 'update']);
Route::delete('cart/{itemId}', [CartController::class , 'destroy']);
Route::delete('cart-clear', [CartController::class , 'clear']);


// --- 2. Protected Routes (Authenticated) ---
Route::middleware('auth:sanctum')->group(function () {

    Route::post('logout', [RegisterController::class , 'logout']);
    Route::get('me', [RegisterController::class , 'me']);

    // --- A. Admin & Operator Module (Management) ---
    Route::middleware(['role:admin|operator'])->group(function () {

            // Location Management (Explicit CRUD)
            Route::get('statesByFilter', [StateController::class , 'getALLPaginated'])->name('states.getALLPaginated');
            Route::post('states', [StateController::class , 'store']);
            Route::get('states/{state}', [StateController::class , 'show']);
            Route::put('states/{state}', [StateController::class , 'update']);
            Route::delete('states/{state}', [StateController::class , 'destroy']);

            Route::get('districtsByFilter', [DistrictController::class , 'getALLPaginated']);
            Route::post('districts', [DistrictController::class , 'store']);
            Route::get('districts/{district}', [DistrictController::class , 'show']);
            Route::put('districts/{district}', [DistrictController::class , 'update']);
            Route::delete('districts/{district}', [DistrictController::class , 'destroy']);

            Route::get('citiesByFilter', [CityController::class , 'getALLPaginated']);
            Route::post('cities', [CityController::class , 'store']);
            Route::get('cities/{city}', [CityController::class , 'show']);
            Route::put('cities/{city}', [CityController::class , 'update']);
            Route::delete('cities/{city}', [CityController::class , 'destroy']);

            Route::get('zonesByFilter', [ZoneController::class , 'getALLPaginated']);
            Route::post('zones', [ZoneController::class , 'store']);
            Route::get('zones/{zone}', [ZoneController::class , 'show']);
            Route::put('zones/{zone}', [ZoneController::class , 'update']);
            Route::delete('zones/{zone}', [ZoneController::class , 'destroy']);

            // Product & Category Management
            Route::get('category-get-all-paginated', [CategoryController::class , 'getALLPaginated']);
            Route::get('categoriesByFilter', [CategoryController::class , 'getALLPaginated']);
            Route::post('category', [CategoryController::class , 'store']);
            Route::get('category/{category}', [CategoryController::class , 'show']);
            Route::put('category/{id}', [CategoryController::class , 'update']);
            Route::post('categoryupdate/{id}', [CategoryController::class , 'updatecategory']);
            Route::delete('category/{category}', [CategoryController::class , 'destroy']);

            Route::get('products', [ProductController::class , 'index']);
            Route::get('productsByFilter', [ProductController::class , 'getALLPaginated']);
            Route::get('products_Bycategory_id', [ProductController::class , 'getProductsBycategoryID']);
            Route::post('products', [ProductController::class , 'store']);
            Route::get('product/{id}', [ProductController::class , 'show']);
            Route::post('products/update/{id}', [ProductController::class , 'update']);
            Route::post('products/bulk-delete', [ProductController::class , 'bulkDelete']);
            Route::delete('products/{id}', [ProductController::class , 'destroy']);

            // Specialized Modules
            Route::get('unit-get-all-paginated', [UnitController::class , 'getALLPaginated']);
            Route::apiResource('units', UnitController::class);

            Route::get('combosByFilter', [ComboController::class , 'getALLPaginated']);
            Route::apiResource('combos', ComboController::class);

            Route::get('combo-categories/ByFilter', [ComboCategoryController::class , 'getALLPaginated']);
            Route::get('combo-products/ByFilter', [ComboProductController::class , 'getALLPaginated']);

            // Items
            Route::get('product-items', [ProductItemController::class , 'index']);

            // Exports & Imports
            Route::get('export/products', [ExcelExportController::class , 'exportProducts']);
            Route::get('export/categories', [ExcelExportController::class , 'exportCategories']);
            Route::post('import/products', [ExcelImportController::class , 'importProducts']);
            Route::post('import/categories', [ExcelImportController::class , 'importCategories']);
        }
        );

        // --- B. User/Distributor/Customer Specific ---
        Route::middleware(['role:admin|operator|distributor|customer'])->group(function () {
            Route::post('address', [AddressController::class , 'store']);
            Route::get('address/{address}', [AddressController::class , 'show']);
            Route::put('address/{id}', [AddressController::class , 'update']);

            Route::get('banks', [BankController::class , 'index']);
            Route::post('banks', [BankController::class , 'store']);

            Route::get('wallet/balance', [WalletController::class , 'balance']);
            Route::get('wallet/transactions', [WalletController::class , 'transactions']);

            Route::post('user/BuyProduct', [BuyProductController::class , 'BuyProduct']);
            Route::post('payment/create-order', [RazorpayController::class , 'createOrder']);

            // Wishlist Management
            Route::get('wishlist', [WishlistController::class , 'index']);
            Route::post('wishlist', [WishlistController::class , 'store']);
            Route::delete('wishlist/{id}', [WishlistController::class , 'destroy']);

            // Order Management
            Route::get('orders', [OrderController::class , 'index']);
            Route::get('orders/{id}', [OrderController::class , 'show']);
            Route::get('orders/{id}/invoice', [OrderController::class , 'downloadInvoice']);
        }
        );

        // --- C. Admin/Accountant Module ---
        Route::middleware(['role:admin|accountant'])->group(function () {
            Route::get('admin/payouts', [PayoutController::class , 'getAdminPayouts']);
            Route::post('payouts/{id}/approve', [PayoutController::class , 'approve']);
            Route::get('reports/financial', [DashboardController::class , 'admin']);
        }
        );

        // --- D. Sales & Orders ---
        Route::middleware(['role:admin|product_manager'])->group(function () {
            Route::get('orders', [OrderController::class , 'index']);
            Route::get('orders/{order}', [OrderController::class , 'show']);
            Route::put('orders/{order}', [OrderController::class , 'update']);
            Route::get('admin/orders', [OrderController::class , 'getAdminOrders']);
            Route::post('admin/update-order-status/{order}', [OrderController::class , 'updateOrderStatus']);
        }
        );

        // Roles & User Management
        Route::middleware(['role:admin'])->group(function () {
            Route::post('/admin/createuser', [RegisterController::class , 'CreateUserByAdmin']);
            Route::get('/roles', [RoleController::class , 'getAllRoles']);
            Route::get('/users', [UsersController::class , 'index']);
            Route::get('/users/{id}/details', [UserDetailsController::class , 'show']);
        }
        );
    });
