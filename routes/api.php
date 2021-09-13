<?php
header('Access-Control-Allow-Methods: GET, POST, PATCH, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Origin, Content-Type, X-Auth-Token, Authorization, Accept,charset,boundary,Content-Length');
header('Access-Control-Allow-Origin: *');


use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/register', 'Auth\UserAuthController@register');
Route::post('/login', 'Auth\UserAuthController@login');
Route::post('/otp-verify', 'Auth\UserAuthController@otpVerify');

Route::post('resend-otp', 'Auth\UserAuthController@resendOTP');



Route::group(['middleware' => 'auth:api'], function () {
    Route::apiResource('/employee', 'EmployeeController');
    Route::post('update-user-info-vehicle', 'VehicleController@updateUserInfoVehicle');
    Route::post('update-user-bank-info', 'VehicleController@updateBankUserInfo');

    /**:campaign/job assign part:***/
    Route::get('campaign-list/{id?}', 'VehicleController@campaginList');
    Route::get('my-earning', 'VehicleController@myEarning');

    Route::post('upload-files', 'VehicleController@uploadFiles');
    Route::post('update-profile', 'VehicleController@updateProfile');
    Route::get('campaign-history/{campId}', 'VehicleController@campaginHistory');
    Route::get('get-user-vehicle-list', 'VehicleController@getUserVehicle');

    Route::get('logout', 'Auth\UserAuthController@apiLogout');
});
