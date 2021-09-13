<?php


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

Route::get('login', function () {
    return redirect()->route('adminLogin');
    // return view('admin.tables');
})->name('login');


Route::match(['get', 'post'], 'logout', [\App\Http\Controllers\Auth\AdminAuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return redirect()->route('adminDashboard');
    // return view('admin.tables');
});
Route::get('form', function () {
    return view('admin.form');
});


Route::group(
    ['prefix' => 'admin'],
    function () {

        Route::get('/', function () {
            return redirect()->route('adminDashboard');
        });



        Route::group(['middleware' => 'guest'], function () {
            Route::match(['get', 'post'], 'login', [\App\Http\Controllers\Auth\AdminAuthController::class, 'login'])->name('adminLogin');

            // Route::post('/login', [App\Http\Controllers\Admin\AdminAuthController::class, 'loginAction'])->name('admin.login.action');

            Route::get('/forget-password', [\App\Http\Controllers\Auth\AdminAuthController::class, 'forgetPassword'])->name('admin.forgetPassword');
            Route::post('/forget-password', [\App\Http\Controllers\Auth\AdminAuthController::class, 'forgetPasswordAction'])->name('admin.forgetPassword.action');


            Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\AdminAuthController::class, 'resetPassword'])->name('admin.resetPassword');
            Route::post('/reset-password', [\App\Http\Controllers\Auth\AdminAuthController::class, 'resetPasswordAction'])->name('admin.resetPassword.action');


            //Route::get('/reset-password/{token}', 'Auth\AuthController@resetPasswordPage')->name('reset_password_page');
            //Route::post('/reset-password', 'Auth\AuthController@resetPasswordAction')->name('reset_password_action');



        });






        Route::group(
            ['middleware' => 'auth'],
            function () {
                Route::get('dashboard', 'AdminDashboard@index')->name('adminDashboard');

                Route::resource('user', UserController::class);
                Route::resource('campaign', CampaignController::class);

                Route::match(['get', 'post'], 'admin-update-profile', [\App\Http\Controllers\Auth\AdminAuthController::class, 'adminUpdateProfile'])->name('adminUpdateProfile');

                Route::match(['get', 'post'], 'admin-change-password', [\App\Http\Controllers\Auth\AdminAuthController::class, 'adminChangePassword'])->name('adminChangePassword');



                Route::match(['get', 'post'], 'campaign-payment/{campId}', [\App\Http\Controllers\CampaignController::class, 'payment'])->name('payment');


                Route::match(['get', 'post'], 'download-camp-payment-list/{campId}', [\App\Http\Controllers\CampaignController::class, 'downloadPayment'])->name('downloadPayment');

                Route::match(['get', 'post'], 'download-user-list', [\App\Http\Controllers\CampaignController::class, 'downloadUser'])->name('downloadUser');
            }
        );
    }
);
