<?php

namespace App\Http\Controllers;

use App\Models\CampaignUser;
use App\Models\User;
use App\Models\UserVehicleType;
use App\Models\VehicleType;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;
use DB;




class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'allergyList';
        $dataBag['allRecords'] = User::where('status', '!=', '3')->count();

        if ($request->ajax()) {
            return   $this->listing($request);
        }
        return view('admin.user.list', $dataBag);
    }

    public function listing($request)
    {
        $data = User::where('status', '!=', 3)->where('id', '<>', 1)->select('users.*', DB::raw('CONCAT(first_name," ",last_name) as name'));
        $order = $request->input('order');

        if (is_null($order)) {
            $data->orderByRaw('id desc');
        }
        return DataTables::of($data)
            /*:- add new column -:*/
            ->addColumn('action', function ($data) {
                $action_buttion = '<a data-toggle="tooltip" data-placement="top"
                                title="Edit" class="arcs-action" href="' . route('user.edit', [encodeC($data->id)]) . '"><i class="fa fa-pencil-square-o"></i></a> | <a  onclick="deleteFromList(this)" class="arcs-action" data-href="' . route('user.destroy', [encodeC($data->id)]) . '"><i data-toggle="tooltip" data-placement="top"
                                title="Delete" class="fa fa-trash"></i></a> ';

                return $action_buttion;
            })

            /*:- edit column -:*/
            ->editColumn('status', function ($data) {
                $status = $data->status == '1' ? 'Active' : 'Inactive';
                $status_color = $data->status == '1' ? 'success' : 'danger';

                return  '<span class="badge badge-sm bg-gradient-' . $status_color . '">' . $status . '</span> ';
            })
            ->editColumn('created_at', function ($data) {
                $createdAt = '';
                if (!is_null($data->created_at)) {
                    $createdAt = date('m/d/Y h:iA', strtotime($data->created_at));
                }

                return ' <p class="text-nowrap">' .  $createdAt . '</p>';
            })

            ->rawColumns(['action', 'status', 'created_at'])

            /*:- add new html column -:*/
            ->filterColumn('status', function ($query, $keyword) {
                // echo $keyword;

                $query->whereRaw("if(status = '1' , 'Active' , IF(status = '0', 'Inactive', null) ) like ?", ["%$keyword%"]);
            })
            ->filterColumn('name', function ($query, $keyword) {
                $query->whereRaw("CONCAT(first_name,' ', last_name)  like ?", ["%$keyword%"]);
            })
            ->filterColumn('created_at', function ($query, $keyword) use ($request) {
                $create_at = $request->input('search')['value'];
                if (strtotime($create_at)) {
                    $create_at = date('Y-m-d', strtotime($create_at));
                    $query->whereDate('created_at',  $create_at);
                }
            })

            ->addIndexColumn()
            ->make(true);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = [];
        $data['vehicleType'] = VehicleType::orderBy('name', 'asc')->get();
        $data['district']  = $this->districtList();

        return view('admin.user.user', $data);
    }
    public function districtList()
    {
        return
            [
                "Alipurduar" => "Alipurduar",
                "Bankura" => "Bankura",
                "Birbhum" => "Birbhum",
                "Cooch Behar" => "Cooch Behar",
                "Dakshin Dinajpur" => "Dakshin Dinajpur",
                "Darjeeling" => "Darjeeling",
                "Hooghly" => "Hooghly",
                "Howrah" => "Howrah",
                "Jalpaiguri" => "Jalpaiguri",
                "Jhargram" => "Jhargram",
                "Kalimpong" => "Kalimpong",
                "Kolkata" => "Kolkata",
                "Maldah" => "Maldah",
                "Murshidabad" => "Murshidabad",
                "Nadia" => "Nadia",
                "North 24 Parganas" => "North 24 Parganas",
                "Paschim Medinipur" => "Paschim Medinipur",
                "Paschim Bardhaman" => "Paschim Bardhaman",
                "Purba Bardhaman" => "Purba Bardhaman",
                "Purba Medinipur" => "Purba Medinipur",
                "Purulia" => "Purulia",
                "South 24 Parganas" => "South 24 Parganas",
                "Uttar Dinajpur" => "Uttar Dinajpur",
            ];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'first_name' => 'alpha|min:3|max:255',
            'last_name' => 'alpha|min:3|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|unique:users',
            'status' => 'required',
            'profile' => 'mimes:jpeg,jpg,png|max:2048|dimensions:min_width=100,min_height=100'
        ], [
            'first_name' => 'Please enter the first name.',
            'last_name' => 'Please enter the last name.'
        ]);

        $data = $request->except('_token', 'profile', 'vehicle_type', 'vehicle_number');

        $data['password'] = bcrypt(123456);


        $profile = null;
        if ($request->hasFile('profile')) {
            $files = $request->file('profile');
            $profile = uploadMultiImages($files, 'profile', null, ['thumb' => [100, null]]);
        }
        $data['profile'] = $profile;




        $vehicle_type = $request->input('vehicle_type');
        $vehicle_number = $request->input('vehicle_number');
        $vehicle_id = [];
        foreach ($vehicle_type as $key => $vehId) {
            if (($vehId == 1 || $vehId == 2) && $vehicle_number[$key] > 0) {

                for ($i = 1; $i <= $vehicle_number[$key]; $i++) {
                    $vehicle_id[] = $request->input('phone') . '#' . $i;
                }
            }
        }
        $data['vehicle_id'] = implode(", ", $vehicle_id);
        $data['state'] = 'West Bengal';


        /***:- create new user -:***/
        $user = User::create($data);

        if ($user) {
            $vehicle_type = $request->input('vehicle_type');
            $vehicle_number = $request->input('vehicle_number');
            /***:- update n. of vehicle of user -:***/
            foreach ($vehicle_type as $key => $vehId) {
                $vehicle = [
                    'user_id' => $user->id,
                    'vehicle_type_id' => $vehId,
                    'vehicle_number' => $vehicle_number[$key]
                ];
                UserVehicleType::create($vehicle);
            }

            CampaignUser::create([
                'campaign_id' => 1,
                'user_id' =>   $user->id
            ]);

            return redirect()->route('user.index')->with('msg', 'User created successfully.')
                ->with('color', 'success');
        } else {
            return back()->with('msg', 'Failed to create user.')
                ->with('color', 'danger');;
        }
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $dataBag = [];
        $id = decodeC($id);
        $dataBag['pageInfo'] = User::findOrFail($id);
        $dataBag['vehicleType'] = VehicleType::orderBy('name', 'asc')->get();
        $vehicleType = UserVehicleType::where('user_id', $id)->select('vehicle_type_id', 'vehicle_number')->get();
        if (count($vehicleType) > 0) {
            $dataBag['vehicleCount']  = $vehicleType->pluck('vehicle_number', 'vehicle_type_id')->toArray();
        }
        $dataBag['district']  = $this->districtList();

        // dd($dataBag);

        return view('admin.user.user', $dataBag);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {


        $id = decodeC($id);

        $user = User::findOrFail($id);

        $request->validate([
            'first_name' => 'alpha|min:3|max:255',
            'last_name' => 'alpha|min:3|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|unique:users,phone,' . $id,
            'status' => 'required',
            'profile' => 'mimes:jpeg,jpg,png|max:2048|dimensions:min_width=100,min_height=100'
        ], [
            'first_name' => 'Please enter the first name.',
            'last_name' => 'Please enter the last name.'
        ]);

        $data = $request->except('_token');

        $data['password'] = bcrypt(123456);



        if ($request->hasFile('profile')) {
            $files = $request->file('profile');
            $img_name = uploadMultiImages($files, 'profile', $user->profile, ['thumb' => [100, null]]);
            $user->profile = $img_name;
        }
        // dd($request->all(), $user);

        $vehicle_type = $request->input('vehicle_type');
        $vehicle_number = $request->input('vehicle_number');

        $vehicle_id = [];
        foreach ($vehicle_type as $key => $vehId) {
            if (($vehId == 1 || $vehId == 2) && $vehicle_number[$key] > 0) {

                for ($i = 1; $i <= $vehicle_number[$key]; $i++) {
                    $vehicle_id[] = $request->input('phone') . '#' . $i;
                }
            }
        }

        $data['vehicle_id'] = implode(", ", $vehicle_id);
        $data['state'] = 'West Bengal';

        if ($user->update($data)) {

            /***:- update n. of vehicle of user -:***/
            foreach ($vehicle_type as $key => $vehId) {
                UserVehicleType::updateOrcreate(
                    [
                        'user_id' => $user->id,
                        'vehicle_type_id' => $vehId,
                    ],
                    [
                        'user_id' => $user->id,
                        'vehicle_type_id' => $vehId,
                        'vehicle_number' => $vehicle_number[$key]
                    ]
                );
            }


            return redirect()->route('user.index')->with('msg', 'User updated successfully.')
                ->with('color', 'success');
        } else {
            return back()->with('msg', 'Failed to update user.')
                ->with('color', 'danger');;
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail(decodeC($id));
        if ($user->profile) {
            deleteImage('profile', $user->profile,  ['original', 'thumb']);;
        }
        $user->delete();
        $request->flash('msg', 'User deleted successfully');
        $request->flash('color', 'success');
        return response()->json([
            'data' => 1,
            'status' => 1
        ]);
    }
}
