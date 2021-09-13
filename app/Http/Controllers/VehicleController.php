<?php

namespace App\Http\Controllers;

use App\Models\CampaignImage;
use App\Models\User;
use App\Models\UserVehicleType;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use DB;

class VehicleController extends Controller
{
    public function updateUserInfoVehicle(Request $request)
    {
        $data = $request->all();
        $validator = Validator::make($data, [
            'first_name' => 'required|alpha|min:3|max:255',
            'last_name' => 'required|alpha|min:3|max:255',
            'address' => 'required',
            'vehicle_type' => 'required',
            'vehicle_number' => 'required'
        ]);

        if ($validator->fails()) {
            return response([
                'error' => $validator->errors(),
                'status' => 0,
                'msg' => 'please provide the valid phone number.'
            ]);
        }

        $user = User::where('phone', $request->input('mobile'))->first();
        if ($user) {


            $vehicle_type = $request->input('vehicle_type');
            $vehicle_number = $request->input('vehicle_number');
            $vehicle_type_id = VehicleType::where('name', $vehicle_type)->first();


            $vehicle_id = [];


            if (($vehicle_type_id->id == 1 || $vehicle_type_id->id == 2) && $vehicle_number > 0) {

                for ($i = 1; $i <= $vehicle_number; $i++) {
                    $vehicle_id[] = auth()->user()->phone . '#' . $i;
                }
            }

            $vehicle_id = implode(", ", $vehicle_id);


            /***:- update usee -:***/
            $user = User::where('id', auth()->user()->id)->update([
                'first_name' => $request->input('first_name'),
                'last_name' => $request->input('last_name'),
                'address' => $request->input('address'),
                'district' => $request->input('district'),
                'pincode' => $request->input('pincode'),
                'license_no' => $request->input('license_no'),
                'state' => 'West Bengal',
                'vehicle_id' => $vehicle_id,
                'status' => 1,
            ]);




            /***:- vehicle id by name -:***/
            if ($vehicle_type_id) {
                UserVehicleType::updateOrCreate([
                    'user_id' => auth()->user()->id,
                    'vehicle_type_id' => $vehicle_type_id->id
                ], [
                    'user_id' => auth()->user()->id,
                    'vehicle_type_id' => $vehicle_type_id->id,
                    'vehicle_number' => $vehicle_number
                ]);
            }
            $authUser = User::where('id', auth()->user()->id)->first();
            $authUser['id'] = encodeC(auth()->user()->id);
            return response()->json([
                'status' => 1,
                'user' => $authUser,
                'msg' => 'user  vehicle and profile update successfully.'
            ]);
        } else {
            return response()->json([
                'error' => $validator->errors(),
                'status' => 0,
                'msg' => 'Please provide the valid phone number.'
            ]);
        }
    }

    public function updateBankUserInfo(Request $request)
    {
        $data = $request->all();
        $validator = Validator::make($data, [
            'account_number' => 'required',
            'account_holder_name' => 'required',
            'bank_name' => 'required',
            'ifsc_code' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors(),
                'status' => 0,
                'msg' => 'Please provide the valid phone number.'
            ]);
        }

        $user = User::where('phone', $request->input('mobile'))->first();
        if ($user) {

            /***:- update usee -:***/
            $user = User::where('id', auth()->user()->id)->update([
                'account_number' => $request->input('account_number'),
                'account_holder_name' => $request->input('account_holder_name'),
                'bank_name' => $request->input('bank_name'),
                'ifsc_code' => $request->input('ifsc_code'),
            ]);

            return response()->json([
                'status' => 1,
                'msg' => 'User account has been updated successfully.'
            ]);
        } else {
            return response()->json([
                'error' => $validator->errors(),
                'status' => 0,
                'msg' => 'Please provide the valid phone number.'
            ]);
        }
    }

    public function campaginList($id = null)
    {
        $camp = DB::table('campaigns')
            ->join('campaign_users', 'campaign_users.campaign_id', '=', 'campaigns.id')
            ->where('campaign_users.user_id', auth()->user()->id)
            ->where(function ($q) use ($id) {
                if ($id) {
                    return   $q->where('campaigns.id', $id);
                } else {
                    return   $q->where('campaigns.id', '!=', 1);
                }
            })
            ->whereDate('campaigns.end_date', '>=', date('Y-m-d H:i:s'))
            ->select('campaigns.*', 'campaign_users.amount', DB::raw("DATEDIFF(campaigns.end_date, campaigns.start_date) as camp_interval_day"))
            ->orderBy('campaigns.start_date', 'asc')
            ->get();

        // dd(auth()->user()->id, $camp);

        $campaginList = [];

        if ($camp) {
            $camp = $camp->toArray();
            $campaginList = $camp;
        }

        return response()->json([
            'status' => 1,
            'campaginList' => $campaginList,
            'total campagin found' => count($campaginList)
        ]);
    }
    public function myEarning()
    {
        $camp = DB::table('campaigns')
            ->join('campaign_users', 'campaign_users.campaign_id', '=', 'campaigns.id')
            ->where('campaign_users.user_id', auth()->user()->id)
            ->select('campaigns.*', 'campaign_users.amount', 'campaign_users.paid_date', DB::raw("DATEDIFF(campaigns.end_date, campaigns.start_date) as camp_interval_day"))


            ->orderByRaw('CASE WHEN campaigns.id =1 THEN 0 ELSE 1 END, campaigns.id desc')
            ->get();

        $campaginList = [];

        if ($camp) {
            $camp = $camp->toArray();
            $campaginList = $camp;
        }

        return response()->json([
            'status' => 1,
            'campaginList' => $campaginList,
            'total campagin found' => count($campaginList)
        ]);
    }

    public function uploadFiles(Request $request)
    {


        $data = $request->except('file');


        $validator = Validator::make($data, [
            'campaign_id' => 'required',
            'file' => 'mimes:jpeg,jpg,png|max:2048|dimensions:min_width=100,min_height=100'
        ]);



        if ($validator->fails()) {

            return response()->json([
                'error' => $validator->errors(),
                'status' => 0,
                'msg' => 'The upload file is not valid.'
            ]);
        }




        $campData = [];

        try {
            $file_name = 'default.png';
            if ($request->hasFile('file')) {


                $files = $request->file('file');

                $file_name = uploadMultiImages($files, 'campaign_images', null, ['thumb' => [100, 100]]);
            }
            $campData['original_path'] = url('uploads/campaign_images/original', $file_name);
            $campData['thumb_path'] = url('uploads/campaign_images/original', $file_name);
            $campData['name'] = $file_name;
            $campData['clicked_date'] = date('Y-m-d H:i:s', strtotime($request->input('clicked_date')));
            $campData['location'] = $request->input('clicked_date');
            $campData['user_id'] =  auth()->user()->id;
            $campData['campaign_id'] = $request->input('campaign_id');


            /***:- create new user -:***/
            $user = CampaignImage::create($campData);

            if ($user) {
                return response()->json([
                    'status' => 1,
                    'msg' => 'The file upload successfully'
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'msg' => 'File upload failed.'
                ]);
            }
        } catch (\Exception  $e) {
            return response()->json([
                'status' => 0,
                'msg' => $e->getMessage()
            ]);
        }
    }


    public function updateProfile(Request $request)
    {


        $data = $request->except('file');


        $validator = Validator::make($data, [
            'first_name' => 'alpha|min:3|max:255',
            'last_name' => 'alpha|min:3|max:255',
            'account_number' => 'required',
            'account_holder_name' => 'required',
            'bank_name' => 'required',
            'ifsc_code' => 'required',
            'file' => 'mimes:jpeg,jpg,png|max:2048|dimensions:min_width=100,min_height=100'
        ]);



        if ($validator->fails()) {

            return response()->json([
                'error' => $validator->errors(),
                'status' => 0,
                'msg' => 'Please provide valid input data.'
            ]);
        }




        $user = [];

        try {
            $file_name = null;

            $userInfo = User::findOrFail(auth()->user()->id);
            if ($request->hasFile('file')) {
                $files = $request->file('file');
                $file_name = uploadMultiImages($files, 'profile', $userInfo->profile, ['thumb' => [100, 100]]);
                $user['profile'] = url('uploads/profile/original', $file_name);
            }

            // dd($request->all());

            $user['first_name'] = $request->input('first_name');
            $user['last_name'] = $request->input('last_name');
            $user['address'] = $request->input('address');
            $user['account_number'] = $request->input('account_number');
            $user['account_holder_name'] = $request->input('account_holder_name');
            $user['bank_name'] = $request->input('bank_name');
            $user['ifsc_code'] = $request->input('ifsc_code');
            $user['pincode'] = $request->input('pincode');
            $user['district'] = $request->input('district');


            // dd($user);
            /***:- create new user -:***/
            $userInfo->update($user);

            $authUser = User::where('id', auth()->user()->id)->first();
            $authUser['id'] = encodeC(auth()->user()->id);
            return response()->json([
                'status' => 1,
                'user' => $authUser,
                'msg' => 'Your  profile update successfully.'
            ]);
        } catch (\Exception  $e) {
            return response()->json([
                'status' => 0,
                'msg' => $e->getMessage()
            ]);
        }
    }

    public function campaginHistory($id)
    {
        $camp = DB::table('campaign_users')
            ->join('campaign_images', 'campaign_images.campaign_id', '=', 'campaign_users.campaign_id')
            ->where('campaign_users.user_id', auth()->user()->id)
            ->where('campaign_images.user_id', auth()->user()->id)
            ->where('campaign_images.campaign_id', $id)
            // ->whereDate('campaigns.end_date', '>=', date('Y-m-d H:i:s'))
            ->select('campaign_images.*')
            ->orderBy('campaign_images.clicked_date', 'asc')
            ->get();


        $campaginList = [];

        if ($camp) {
            $camp = $camp->toArray();
            $campaginList = $camp;
        }

        return response()->json([
            'status' => 1,
            'campaginFileList' => $campaginList,
            'total campagin found' => count($campaginList)
        ]);
    }

    public function getUserVehicle(Request $request)
    {

        $camp = DB::table('user_vehicle_types')
            ->join('vehicle_types', 'vehicle_types.id', '=', 'user_vehicle_types.vehicle_type_id')
            ->where('user_vehicle_types.user_id', auth()->user()->id)


            ->select('user_vehicle_types.*', 'vehicle_types.name as vehicle_name')
            ->orderBy('vehicle_types.name', 'asc')
            ->get();
        $campaginList = [];

        if ($camp) {
            $camp = $camp->toArray();
            $campaginList = $camp;
        }

        return response()->json([
            'status' => 1,
            'vehicleList' => $campaginList
        ]);
    }
}
