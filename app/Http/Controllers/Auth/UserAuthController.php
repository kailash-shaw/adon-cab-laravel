<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Models\CampaignUser;
use Illuminate\Support\Facades\Validator;

use Illuminate\Http\Request;

use Tzsk\Otp\Facades\Otp;


class UserAuthController extends Controller
{

    public function register(Request $request)
    {
        $data = $request->all();

        $validator = Validator::make($data, [
            'first_name' => 'alpha|min:3|max:255',
            'last_name' => 'alpha|min:3|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        if ($validator->fails()) {
            return response(['error' => $validator->errors(), 'Validation Error']);
        }


        $data['password'] = bcrypt($request->password);

        $user = User::create($data);
        CampaignUser::create([
            'campaign_id' => 1,
            'user_id' =>   $user->id
        ]);
        $token = $user->createToken('API Token')->accessToken;

        return response(['user' => $user, 'token' => $token, 'message' => 'Registration Successful']);
    }

    public function login(Request $request)
    {
        $data = $request->all();
        $validator = Validator::make($data, [
            'mobile' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response([
                'error' => $validator->errors(),
                'status' => 0,
                'msg' => 'please provide the valid phone number.'
            ]);
        }

        $phone = $request->input('mobile');
        $user = User::where('phone', $phone)->first();

        if (!$user) {
            $user = User::create([
                'phone' => $phone,
                'email' => $phone . '@adoncabs.com',
                'status' => 0,
                'state' => 'West Bengal',
                'password' => bcrypt($phone)
            ]);
            CampaignUser::create([
                'campaign_id' => 1,
                'user_id' =>   $user->id
            ]);
            $unique_secret = md5($user->phone);
            $otp = Otp::digits(8)->expiry(5)->generate($unique_secret);
            return response()->json([
                'status' => 1,
                'user' =>  $user,
                'otp' => $otp,
                'message' => 'The phone number is not varified.'
            ]);
        } else {
            $user_id = decodeC($request->input('user_id'));
            if ($user->id == $user_id) {
                auth()->loginUsingId($user->id);
                $token = auth()->user()->createToken('API Token')->accessToken;

                $vehicleCount =
                    auth()->user()->vehicleType->sum('vehicle_number');;


                return response()->json([
                    'status' => 1,
                    'user' => auth()->user(),
                    'token' => $token,
                    'vehicle_count' => $vehicleCount,
                    'message' => 'Login Successful'
                ]);
            } else {
                $unique_secret = md5($user->phone);
                $otp = Otp::digits(8)->expiry(5)->generate($unique_secret);
                return response()->json([
                    'status' => 1,
                    'user' =>  $user,
                    'otp' => $otp,
                    'message' => 'The phone number is not varified.'
                ]);
            }
        }
    }

    public function resendOTP(Request $request)
    {
        $data = $request->all();
        $validator = Validator::make($data, [
            'mobile' => 'required|exists:users,phone'
        ]);

        if ($validator->fails()) {
            return response([
                'error' => $validator->errors(),
                'status' => 0,
                'msg' => 'please provide the valid phone number.'
            ]);
        }


        $user = User::where('phone', $request->input('mobile'))->first();

        if (!$user) {
            return response()->json(['msg' => 'Incorrect Details.
            Please try again', 'status' => 0]);
        } else {
            $unique_secret = md5($user->phone);
            $otp = Otp::digits(8)->expiry(5)->generate($unique_secret);
            return response()->json([
                'status' => 1,
                'user' =>  $user,
                'otp' => $otp,
                'message' => 'The otp send successfully.'
            ]);
        }
    }


    public function otpVerify(Request $request)
    {

        $data = $request->all();
        $validator = Validator::make($data, [
            'mobile' => 'required|exists:users,phone',
            'password' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response([
                'error' => $validator->errors(),
                'status' => 0,
                'msg' => 'please provide the valid phone number.'
            ]);
        }


        $user = User::where('phone', $request->input('mobile'))->first();

        if (!$user) {
            return response()->json(['msg' => 'Incorrect Details.
            Please try again', 'status' => 0]);
        } else {
            //$user_id = decodeC($request->input('user_id'));
            $unique_secret = md5($user->phone);
            $otp = $request->input('password');

            if (Otp::digits(8)->expiry(5)->check($otp, $unique_secret)) {
                auth()->loginUsingId($user->id);
                $token = auth()->user()->createToken('API Token')->accessToken;

                $authUser = auth()->user()->toArray();
                $authUser['id'] = encodeC(auth()->user()->id);

                $vehicleCount = auth()->user()->vehicleType->sum('vehicle_number');


                return response()->json([
                    'status' => 1,
                    'user' => $authUser,
                    'token' => $token,
                    'vehicle_count' => $vehicleCount,
                    'message' => 'Login Successful'
                ]);
            } else {

                return response()->json([
                    'status' => 0,
                    'message' => 'Otp Expired.'
                ]);
            }
        }
    }


    public function apiLogout()
    {
        $user = auth()->user()->token();
        $user->revoke();

        return response()->json([
            'status' => 1,
            'message' => 'You have successfully logout.'
        ]);
    }
}
