<?php

function getHeightName($id) {
    $arr = DB::table('height_master')->where('id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->name;
    }

    return "";
}

function getHairColortName($id) {
    $arr = DB::table('hair_color_master')->where('id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->name;
    }

    return "";
}

function getRegionName($id) {
    $arr = DB::table('location_master')->where('location_id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->location_name;
    }

    return "All region";
}

function getBodyTypetName($id) {
    $arr = DB::table('body_type_master')->where('id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->name;
    }

    return "";
}

function getEyeColorName($id) {
    $arr = DB::table('eye_color_master')->where('id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->name;
    }

    return "";
}

function getCityName($id) {
    $arr = DB::table('city_master')->where('city_id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->city_name;
    }

    return "";
}

function getMaritalStatus($id) {
    $arr = DB::table('marital_status_master')->where('id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->name;
    }

    return "";
}


function getTransportationName($id) {
    $arr = DB::table('transportation_master')->where('id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->name;
    }

    return "";
}


function getAge($dob) { 
    
    $diff = (date('Y') - date('Y',strtotime($dob)));
   // echo $diff;

    return $diff;
}

function getSettings($setting_id) {

    $arr = DB::table('settings')->where('setting_id', '=', $setting_id)->first();
    $result = "";
    if (!empty($arr)) {
        $result = trim($arr->content);
    }

    return $result;
}

function getWorkCategory() {

    $arr = DB::table('work_category')->where('status', '=', '1')->get();

    return $arr;
}

function getHeaderUserImage() {
    if (Auth::check()) {
        $uid = Auth::id();
        $uArr = DB::table('user_master')->where('id', '=', $uid)->first();
        if (!empty($uArr)) {
            if (trim($uArr->image) != null && trim($uArr->image) != NULL && trim($uArr->image) != "") {
                return trim($uArr->image);
            }
        }
    }

    return "no_image.png";
}

function getUserType() {
    if (Auth::check()) {
        $uid = Auth::id();
        $uArr = DB::table('user_master')->where('id', '=', $uid)->first();
        if (!empty($uArr)) {
            return trim($uArr->user_type);
        }
    }

    return 0;
}

function getHeaderMenuItems() {
    $menuItem = DB::table('work_category')
            ->where('status', '=', '1')
            ->where('show_in_header', '=', '1')
            ->orderBy('menu_order', 'ASC')
            ->take(config('constants.home_menu_no'))
            ->get();

    return $menuItem;
}

function time_elapsed_string($datetime, $full = false) {

    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full)
        $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}

function getTimeZoneName($tmID) {
    $arr = DB::table('timezone_master')->where('timezone_id', '=', $tmID)->first();
    if (!empty($arr)) {
        return $arr->name;
    }

    return "";
}

function getCountryName($cid) {
    $arr = DB::table('country_master')->where('id', '=', $cid)->first();
    if (!empty($arr)) {
        return $arr->country_name;
    }

    return "";
}

/* * ***************** FOR CHAT ************************ */

function getUserDetails($uid) {

    $uarr = array();

    if ($uid != "") {

        $uarr = DB::table('user_master')->where('id', '=', $uid)
                        ->where('status', '<>', '3')->first();
    }

    return $uarr;
}

function getLastMSGtime($my_id, $other_id) {

    if ($my_id != "" && $other_id != "") {

        $qry = DB::table('message_master')->where('status', '=', '1');
        $qry = $qry->where(function($qry) use($my_id, $other_id) {

            $qry->where('message_to', '=', $my_id);
            $qry->where('message_from', '=', $other_id);
        });
        $qry = $qry->orWhere(function($qry) use($my_id, $other_id) {

            $qry->where('message_from', '=', $my_id);
            $qry->where('message_to', '=', $other_id);
        });


        $qry = $qry->select('message_id', 'created_at')
                ->orderBy('created_at', 'desc')
                ->first();

        if (!empty($qry)) {

            return $qry->created_at;
        }
    }

    return "";
}

function getUserName($user_id) {

    $data = array();

    if ($user_id != '') {

        $data = DB::table('user_master')->where('id', '=', $user_id)->first();
    }

    return $data;
}

function getDisputName($disput_id) {

    $data = array();

    if ($disput_id != '') {

        $data = DB::table('disput_issues')->where('id', '=', $disput_id)->first();
    }

    return $data;
}

/** New * */
function getChatInfo_Proposal($proposal_id) {

    $data = array();

    if ($proposal_id != "") {

        $data = DB::table('project_proposal')->where('proposal_id', '=', $proposal_id)->first();
    }

    return $data;
}

function getMyProposalId_from_ProjectId($project_id) {

    $proposal_id = "";

    if ($project_id != "") {

        $data = DB::table('project_proposal')
                        ->where('project_id', '=', $project_id)->where('proposed_to', '=', Auth::id())->first();

        if (!empty($data)) {

            $proposal_id = $data->proposal_id;
        }
    }

    return $proposal_id;
}

function isUnread($project_id, $proposal_id) {

    $rtn = 0;
    if ($project_id != "" && $proposal_id != "") {

        $cnt = DB::table('message_master')->where('message_to_read', '=', '0')->where('message_to', '=', Auth::id())
                        ->where('project_id', '=', $project_id)->where('proposal_id', '=', $proposal_id)->get()->count();
        if ($cnt > 0) {

            $rtn = 1;
        }
    }

    return $rtn;
}

function getRatingByAgentId($agid) {

    if ($agid != "") {

        $rtn = DB::table('user_rating')->where('rating_user_id', '=', $agid)->avg('rate');

        return $rtn;
    }

    return 0;
}

function isInvited($job_id, $agent_id) {

    $rtn = 0;

    if ($job_id != "" && $agent_id != "") {

        $ck = DB::table('agent_invite')
                ->where('job_id', '=', $job_id)
                ->where('agent_id', '=', $agent_id)
                ->where('client_id', '=', Auth::id())
                ->first();

        if (!empty($ck)) {

            $rtn = 1;
        }
    }

    return $rtn;
}

/* function entryLogHis( $logDetails ) {

  if( $logDetails != "" && Auth::check() && Auth::id() != "" && Auth::id() != null) {

  $user_id = Auth::id();
  $user_type = Auth::user()->user_type;
  $details = trim(ucfirst($logDetails));
  $modify_date = date('Y-m-d H:i:s');

  $dataArr['user_id'] = $user_id;
  $dataArr['user_type'] = $user_type;
  $dataArr['details'] = $details;
  $dataArr['modify_date'] = $modify_date;

  DB::table('user_log_history')->insert($dataArr);
  }
  } */

function workdeliverTransactionRefNo() {

    $arr = array();
    $ref_no = '';
    $max = 0;

    $now = \Carbon\Carbon::now()->format('y');
    //$now = 19;
    $str_year = '0' . $now;
    $payment_statements = \App\Models\PaymentStatement::where('payment_id', 'like', "%{$str_year}")->select('payment_id')->get();

    if (count($payment_statements) > 0) {

        foreach ($payment_statements as $key => $value) {
            $expls = explode('-', $value->payment_id);

            array_push($arr, ltrim($expls[1], '0'));
        }
    }

    if (count($arr) > 0) {
        $max = max($arr);
    }

    $ref_no = 'WD-' . str_pad(($max + 1), 5, '0', STR_PAD_LEFT) . '-' . str_pad($now, 3, '0', STR_PAD_LEFT);

    return $ref_no;
}


function imageUploading($image,$original_dist,$thumb_dist,$width,$height,$scale) {
        
    $imagename = time().'.'.$image->getClientOriginalExtension();

    $destinationPath = public_path($thumb_dist);
    # $img = Image::make($image->getRealPath(),array(
    #         'width' => $width,
    #         'height' => $height,
    #         'grayscale' => $scale
    #     ));
    $img = Image::make($image->getRealPath());
    $img->resize($width, $height, function($constraint) {
                    $constraint->aspectRatio();
                });
    $img->save($destinationPath.'/'.$imagename);


    $destinationPath = public_path($original_dist);        
    if($image->move($destinationPath, $imagename)) { 
        return $imagename;
    } else {
        return '';
    } 
  
        
}


function getReligiousBeliefs($id) {
    $arr = DB::table('religious_beliefs_master')->where('id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->name;
    }

    return "";
}

function getSportsInterests($id) {
    $arr = DB::table('sports_interests_master')->where('id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->name;
    }

    return "";
}

function getEducationalLevel($id) {
    $arr = DB::table('educational_level_master')->where('id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->name;
    }

    return "";
}

function getPersonalIncome($id) {
    $arr = DB::table('personal_income_master')->where('id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->name;
    }

    return "";
}

function getRelationshipName($id) {
    $arr = DB::table('relationship_master')->where('id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->name;
    }

    return "";
}

function getDistanceMatchName($id) {
    $arr = DB::table('distance_match_master')->where('id', '=', $id)->first();
    if (!empty($arr)) {
        return $arr->name;
    }

    return "";
}

?>