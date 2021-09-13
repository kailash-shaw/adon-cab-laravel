<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignUser;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;
use DB;

use Illuminate\Support\Facades\Validator;
use App\Excel\Exports\CampPaymentExport;
use App\Excel\Exports\UserExport;
use Excel;

class CampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $dataBag = [];

        if ($request->ajax()) {
            return   $this->listing($request);
        }
        return view('admin.campaign.list', $dataBag);
    }

    public function listing($request)
    {
        $data = Campaign::with('userCampaign')->where('status', '!=', 3);


        $order = $request->input('order');

        if (is_null($order)) {
            $data->orderByRaw('CASE WHEN id =1 THEN 0 ELSE 1 END, id desc');
        }
        return DataTables::of($data)
            /*:- add new column -:*/
            ->addColumn('action', function ($data) {
                if ($data->id == 1) {
                    $action_buttion = '<a data-toggle="tooltip" data-placement="top"
                                title="Welcome Payment" class="arcs-action" href="' . route('payment', [encodeC($data->id)]) . '"><i class="fa fa-credit-card "></i></a> ';
                } else {
                    $action_buttion = '<a data-toggle="tooltip" data-placement="top"
                                title="Edit" class="arcs-action" href="' . route('campaign.edit', [encodeC($data->id)]) . '"><i class="fa fa-pencil-square-o"></i></a> | <a  onclick="deleteFromList(this)" class="arcs-action" data-href="' . route('campaign.destroy', [encodeC($data->id)]) . '"><i data-toggle="tooltip" data-placement="top"
                                title="Delete" class="fa fa-trash"></i></a> | <a data-toggle="tooltip" data-placement="top"
                                title="Uploaded File List" class="arcs-action" href="' . route('campaign.show', [encodeC($data->id)]) . '"><i class="fa fa-images"></i></a> | <a data-toggle="tooltip" data-placement="top"
                                title="campaign Payment" class="arcs-action" href="' . route('payment', [encodeC($data->id)]) . '"><i class="fa fa-credit-card "></i></a> ';
                }



                return $action_buttion;
            })
            ->addColumn('user_count', function ($data) {

                // dd($data->userCampaign);
                $action_buttion = '';
                if ($data->id != 1) {
                    $action_buttion = '<span class="badge badge-sm bg-gradient-info">' . count($data->userCampaign) . '</span>';
                }

                return $action_buttion;
            })
            ->addColumn('rate', function ($data) {

                // dd($data->userCampaign);
                $rate = '';
                if ($data->id != 1) {
                    $rate = '<span class="badge badge-sm bg-gradient-secondary">' . $data->rate . '</span>';
                }

                return $rate;
            })

            /*:- edit column -:*/
            ->editColumn('status', function ($data) {
                $status = '';
                $status_color = '';
                if ($data->id != 1) {
                    if (!is_null($data->end_date)) {
                        $date1 = date('m/d/Y h:iA', strtotime($data->end_date));
                        $date2 = date('m/d/Y h:iA');
                        if ($date1 > $date2) {
                            $status =  'On Going';
                            $status_color =  'warning';
                        } else {
                            $status =  'Completed';
                            $status_color = 'success';
                        }
                    }


                    return  '<span class="badge badge-sm bg-gradient-' . $status_color . '">' . $status . '</span> ';
                } else {
                    return '';
                }
            })
            ->editColumn('start_date', function ($data) {
                $createdAt = '';
                if (!is_null($data->start_date)) {
                    $createdAt = date('m/d/Y h:iA', strtotime($data->start_date));
                }

                return ' <p class="text-nowrap">' .  $createdAt . '</p>';
            })
            ->editColumn('end_date', function ($data) {
                $createdAt = '';
                if (!is_null($data->end_date)) {
                    $createdAt = date('m/d/Y h:iA', strtotime($data->end_date));
                }

                return ' <p class="text-nowrap">' .  $createdAt . '</p>';
            })

            ->rawColumns(['user_count', 'rate', 'action', 'status', 'start_date', 'end_date'])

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
        $data['userList'] = User::with(['vehicleTypeWithName'])
            ->whereHas('vehicleTypeWithName', function ($query) {
                $query->where('user_vehicle_types.vehicle_number', '>', 0);
            })->where('status', 1)->get();

        return view('admin.campaign.campaign', $data);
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
            'name' => 'required|min:3|max:255',
            'start_date' => 'required|min:3|max:255',
            'end_date' => 'required|min:3|max:255',
        ], []);

        $data = $request->except('_token', 'list_length', 'assignUserId', 'vehicle_req');

        $data['start_date'] = date('Y-m-d H:m:s', strtotime($data['start_date']));
        $data['end_date'] = date('Y-m-d H:m:s', strtotime($data['end_date']));
        $data['status'] = 1;
        $data['rate'] = number_format($request->input('rate'), 2);

        $campaign = Campaign::create($data);

        if ($campaign) {
            if ($request->input('assignUserId')) {
                $vehicle_req = $request->input('vehicle_req');
                foreach ($request->input('assignUserId') as $key => $value) {
                    CampaignUser::create([
                        'user_id' => $value,
                        'campaign_id' =>  $campaign->id,
                        'vehicle_req' => $vehicle_req[$value]
                    ]);
                }
            }

            return redirect()->route('campaign.index')->with('msg', 'Campaign created successfully.')
                ->with('color', 'success');
        } else {
            return back()->with('msg', 'Failed to create Campaign.')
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
        $dataBag = [];

        $id = decodeC($id);
        $dataBag['pageInfo'] = Campaign::findOrFail($id);

        $dataBag['userList'] = User::with(['vehicleTypeWithName', 'getCampaignFileList'])

            ->whereHas('getAssingedCamplaignList', function ($query) use ($id) {
                $query->where('campaign_users.campaign_id', $id);
            })
            ->where('status', 1)->get();

        // dd($dataBag['userList']);

        return view('admin.campaign.campaign_file', $dataBag);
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
        $dataBag['pageInfo'] = Campaign::findOrFail($id);

        $dataBag['userList'] = User::with(['vehicleTypeWithName'])
            ->whereHas('vehicleTypeWithName', function ($query) {
                $query->where('user_vehicle_types.vehicle_number', '>', 0);
            })
            ->where('status', 1)->get();

        $dataBag['campaignUsers'] = [];
        $campaign_users = CampaignUser::where('campaign_id', $id)->select('user_id', 'vehicle_req')->get();

        if (count($campaign_users) > 0) {
            $dataBag['campaignUsers'] =  $campaign_users->pluck('vehicle_req', 'user_id')->toArray();
        }

        return view('admin.campaign.campaign', $dataBag);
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

        $user = Campaign::findOrFail($id);


        // dd($request->all());
        $request->validate(
            [
                'name' => 'required|min:3|max:255',
                'start_date' => 'required|min:3|max:255',
                'end_date' => 'required|min:3|max:255',
            ],
            []
        );


        $data = $request->except('_token', 'list_length', 'assignUserId', 'vehicle_req');


        $data['start_date'] = date('Y-m-d H:m:s', strtotime($data['start_date']));
        $data['end_date'] = date('Y-m-d H:m:s', strtotime($data['end_date']));

        $data['rate'] = number_format($request->input('rate'), 2);

        if ($user->update($data)) {
            //dd($request->input('assignUserId'));
            CampaignUser::where('campaign_id', $id)->delete();
            $vehicle_req = $request->input('vehicle_req');
            if ($request->input('assignUserId')) {
                foreach ($request->input('assignUserId') as $key => $value) {
                    CampaignUser::create([
                        'user_id' => $value,
                        'campaign_id' =>  $id,
                        'vehicle_req' => $vehicle_req[$value]
                    ]);
                }
            }


            return redirect()->route('campaign.index')->with('msg', 'Campaign updated successfully.')
                ->with('color', 'success');
        } else {
            return back()->with('msg', 'Failed to update Campaign.')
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
        $user = Campaign::findOrFail(decodeC($id));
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






    public function payment(Request $request, $id)
    {
        $dataBag = [];

        $id = decodeC($id);
        $dataBag['pageInfo'] = Campaign::findOrFail($id);





        if ($request->isMethod('post')) {

            $validator = Validator::make($request->all(), [
                'amount' => 'required',
                'userId' => 'required',
            ]);

            if ($validator->fails()) {
                return response([
                    'error' => $validator->errors(),
                    'status' => 0,
                    'msg' => 'Please provide the valid input field data.'
                ]);
            }


            $userId = User::findOrfail(decodeC($request->input('userId')));
            Payment::create([
                'amount' => $request->input('amount'),
                'user_id' => $userId->id,
                'campaign_id' =>  $dataBag['pageInfo']->id
            ]);


            /***:- get total amount -:***/
            $total_sum = Payment::where([
                'user_id' => $userId->id,
                'campaign_id' =>  $dataBag['pageInfo']->id
            ])->sum('amount');

            /***:- update total amount for campagin -:***/

            $campUserPayment =   CampaignUser::where([
                'user_id' => $userId->id,
                'campaign_id' =>  $dataBag['pageInfo']->id,
            ])->update(['amount' => $total_sum, 'paid_date' => date('Y-m-d H:i:s')]);

            // dd($campUserPayment, [
            //     'user_id' => $userId->id,
            //     'campaign_id' =>  $dataBag['pageInfo']->id,
            //     'paid_date' => date('Y-m-d H:i:s'),
            // ], ['amount' => $total_sum]);


            return response()->json([
                'status' => 1,
                'msg' => 'Payment successfully.'
            ]);
        }

        $dataBag['userList'] = User::with(['vehicleTypeWithName', 'getCampaignFileList' => function ($q) use ($id) {
            $q->where('campaign_images.campaign_id', $id);
        }, 'getCampaignPaymentList' => function ($q) use ($id) {
            $q->where('payments.campaign_id', $id);
        }, 'getAssingedCamplaignList' => function ($q) use ($id) {
            $q->where('campaign_users.campaign_id', $id);
        }])

            ->whereHas('getAssingedCamplaignList', function ($query) use ($id) {
                $query->where('campaign_users.campaign_id', $id);
            })
            ->where('status', 1)->get();

        // dd($dataBag['userList']->toArray());

        // $dataBag['campaignUsers'] = [];
        // $campaign_users = CampaignUser::where('campaign_id', $id)->select('user_id')->get();
        // if (count($campaign_users) > 0) {
        //     $dataBag['campaignUsers'] =  $campaign_users->pluck('user_id')->toArray();
        // }

        return view('admin.campaign.campaign_payment', $dataBag);
    }




    public function downloadPayment(Request $request, $id)
    {
        //dd($request->all(), $id);

        $id = decodeC($id);

        // dd($user_id);
        $camp = Campaign::findOrFail($id);

        $fileName = $camp->name . ".xlsx";


        $userList = User::with(['vehicleTypeWithName', 'getCampaignPaymentList' => function ($q) use ($id) {
            $q->where('payments.campaign_id', $id);
        }, 'getAssingedCamplaignList' => function ($q) use ($id) {
            $q->where('campaign_users.campaign_id', $id);
        }])

            ->whereHas('getAssingedCamplaignList', function ($query) use ($id) {
                $query->where('campaign_users.campaign_id', $id);
            })
            ->where('status', 1)->get();

        // dd([
        //     'user' =>  $userList,
        //     'camp' => $camp
        // ]);
        view()->share([
            'users' =>  $userList,
            'camp' => $camp
        ]);
        return Excel::download(new CampPaymentExport(), $fileName);
    }

    public function downloadUser()
    {
        $fileName = "users.xlsx";

        $userList = User::where('status', 1)->get();



        $userList = User::with(['vehicleTypeWithName', 'getCampaignPaymentList', 'getAssingedCamplaignList'])

            ->where('status', 1)->get();


        view()->share([
            'users' =>  $userList
        ]);
        return Excel::download(new UserExport(), $fileName);
    }
}
