<?php

namespace App\Http\Controllers;
use App\Http\Helpers\SignInOut;
use App\Http\Helpers\Helpers;
use Illuminate\Http\Request;

use App\Http\Requests;
use Auth;
use App\Req;
use DB;
use App\Sign_in_out;
use App\Managers_employee;
use App\Penalty;

class inbound_requestController extends Controller
{
    public function __construct(){
        
            $this->logged_user = auth() ->user();

        //date_default_timezone_set($this->logged_user->getOffice->time_zone);
    }

    public function index($type)
    {
        $user_id = $this->logged_user->id;
        
        // get employees that the logged user is a copy manager for them
        $get_employees_of_manager = Managers_employee::where('manager_id',$this->logged_user->id)->get();
        $get_employees_of_manager_array = array();
        
        foreach($get_employees_of_manager as $employee)
        {
            array_push($get_employees_of_manager_array, $employee->employee_id);
        }

        $reqs = DB::table('requests')
        ->join('users', 'users.id', '=', 'requests.emp_id')
        ->where(function ($query) use ($get_employees_of_manager_array,$user_id,$type) {
            $query->whereIn('requests.emp_id',$get_employees_of_manager_array)
                  ->orWhere('users.manager_id',$user_id);
        })->where(function ($query) use ($get_employees_of_manager_array,$user_id,$type) {
            $query->where('requests.status',2)->where('requests.type',$type);
        })->select('requests.*','users.name')
        ->get();
        
        if($type == "Alls")
        {
            $reqs = DB::table('requests')
            ->join('users', 'users.id', '=', 'requests.emp_id')
            ->where(function ($query) use ($get_employees_of_manager_array,$user_id,$type) {
                $query->whereIn('requests.emp_id',$get_employees_of_manager_array)
                ->orWhere('users.manager_id',$user_id);
            })->where(function ($query) use ($get_employees_of_manager_array,$user_id,$type) {
                $query->whereIn('requests.status',array(0,1));
            })->select('requests.*','users.name')
            ->select('requests.*','users.name')
            ->get();
        }

        if($type == "Overtime_report")
        {
            $reqs = DB::table('requests')
            ->join('users', 'users.id', '=', 'requests.emp_id')
            ->join('att_profiles', 'users.att_profile_id', '=', 'att_profiles.id')
            ->where(function ($query) use ($get_employees_of_manager_array,$user_id,$type) {
                $query->whereIn('requests.emp_id',$get_employees_of_manager_array)
                 ->orWhere('users.manager_id',$user_id);
            })->where(function ($query) use ($get_employees_of_manager_array,$user_id,$type) {
                $query->where('requests.status',1)->where('requests.type',"Overtime");
            })->select(DB::raw('SEC_TO_TIME(SUM(TIME_TO_SEC(interval_in_time))) as overtime_interval'),'users.name','att_profiles.overtime_payment_factor')
            ->groupBy('requests.emp_id')
            ->whereMonth('req_day','=',$_GET['month'])
            ->whereYear('req_day','=',$_GET['year'])
            ->get();
        }
        
        $data = [];
        if($type == 'Alls')
        {
            $data['history'] = 'history';
        }
        $data['partialView'] = 'reqs.list';
        $data['reqs'] = $reqs;
        $data['type'] = $type;
        return view('reqs.base', $data);
    }

    public function userRequests($user_id,$status,$taken) 
    {
        $reqs = DB::table('requests')
        ->join('users', 'users.id', '=', 'requests.emp_id')
        ->where('requests.status',$status)
        ->where('users.id',$this->logged_user->id)
        ->where('taken',$taken)
        ->select('requests.*','users.name')
        ->get();

        $data = [];
        $data['partialView'] = 'reqs.list';
        $data['reqs'] = $reqs;
        $data['type'] = "All";
        $data['taken'] = $taken;
        $data['status'] = $status;
        return view('reqs.base', $data);
    }

    public function editSignoutInterval(Request $request)
    {
        $data = $request->input();
        $req = Req::find($data['id']);

        $req->interval_in_time = $data['interval_in_time'];
        
        if($req->save())
        {
            $data = [];
            $data['status'] = 'success';
            $data['page'] = '/admin/reqs/Overtime';
            $data['msg'] = "Saved Successfully";
            return response()->json($data);  
        }
        else
        {
            $data = [];
            $data['status'] = 'error';
            $data['page'] = 'none';
            $data['msg'] = "There was an error";
            return response()->json($data);  
        }
    }


    public function accept($id)
    {
        $req = Req::find($id);
        $req->status = 1;   
        $req->save(); 

        Helpers::sendReqEmail($req);
        Helpers::NotifyRequestActionTaken($req);

        //get the sign in details of this day
        $sign_in_out = Sign_in_out::where('date',$req->req_day)->where('emp_id',$req->emp_id)->first();
        
        //if there is a recored already for the requested day
        if($sign_in_out)
        {
            if($req->type == "Permissions")
            {
                //All code that checks Permission cases are placed in Helpers/SignInOut.php 
                SignInOut::overRideSignInOut($sign_in_out->id,$sign_in_out->sign_in_time,$sign_in_out->sign_out_time,$sign_in_out->from_home);
            }
            elseif($req->type == "Half Day")
            {
                //All code that checks Permission cases are placed in Helpers/SignInOut.php 
                SignInOut::overRideSignInOut($sign_in_out->id,$sign_in_out->sign_in_time,$sign_in_out->sign_out_time,$sign_in_out->from_home,$req->add_info == 'First'?'1st_half':'2nd_half',$req->sub_type);
            }
            elseif($req->type == "Home")
            {
                SignInOut::overRideSignInOut($sign_in_out->id,$sign_in_out->sign_in_time,$sign_in_out->sign_out_time,1); 
            }
        }

        if($req->type == "Normal Leaves" || $req->type == "Emergency Leaves")
        {
            $sign_in_out = Sign_in_out::where('date',date('Y-m-d',strtotime($req->time_from)))->where('emp_id',$req->emp_id)->first();
            if($sign_in_out)
            {
                $rollback = Helpers::rollbackSignInOut($sign_in_out->id);
                Helpers::createSigninWithDayOffStatus($sign_in_out->date,$sign_in_out->emp_id,"Leave",$this->logged_user->id);
                
            }
        }
    }

    public function reject($id)
    {
        $req = Req::find($id);
        $req->status = 0;
        $req->save();
        Helpers::sendReqEmail($req);
        Helpers::NotifyRequestActionTaken($req);
    }

    public function cancel($id,$end_date=null)
    {
                    
        $req = Req::find($id);
                
        $dayLimits = Helpers::getDayLimits(date('Y-m-d H:i:s'), $req->emp_id);
        $today = $dayLimits['start_of_day'];

        if($req->type == "Permissions" || $req->type == "Half Day" || $req->type == "Home")
        {
            $req->delete();
        }

        if($req->type == "Emergency Leaves" || $req->type == "Normal Leaves")
        {
            // if the user did not use any day from the leave 
            if(strtotime($req->time_from) > strtotime($today))
            {
                $req->delete();
            }
            // user has already taken part of the leave
            else
            {
                if($end_date==null)
                    $req->delete();
                else
                {   
                    // check Intersecting requests
                    $type = "Normal Leave";
                    if($req->type == "Emergency Leaves")
                        $type = "Emergency Leave";

                    $intersecting_requests = Helpers::validateIntersectingIntervalsRequests($this->logged_user->id, $req->time_from, $end_date, $type, $req->id);
                    $leave_date = $req->time_from;

                    if(!$intersecting_requests['response'])
                    {
                        $data = [];
                        $data['status'] = 'error';
                        $data['msg'] = 'You have ';
                        foreach ($intersecting_requests['requests'] as $key => $request) {
                            
                            $data['msg'] .= $request->type.' on '.date('l d-M-Y',strtotime($request->time_from)).', ';
                        }
                        $data['msg'] .= 'please cancel it first!';
                        return response()->json($data);    
                    }

                    $dayLimits = Helpers::getDayLimits($end_date." ".$req->getEmployee->getProfile->sign_in_start_time, $req->emp_id);
                    $today = $dayLimits['start_of_day'];

                    // $time_to = Helpers::moveUntill($end_date,"24:00:00",$req->getEmployee->getProfile->sign_in_start_time,"Forward");
                    $time_to = date("Y-m-d H:i:s",strtotime($end_date." 23:59:59"));
                    
                    $total_requested_days = Helpers::getCountOfDaysBetween($req->time_from,$time_to);
                    $holidays_weekends_with_the_requested_dates = Helpers::getWeekendsHolidaysWithin($req->time_from,$time_to,$this->logged_user->id);
                    $net_requested_day_count = $total_requested_days - $holidays_weekends_with_the_requested_dates;

        
                    // $total_taken_days = Helpers::getCountOfDaysBetween($req->time_from,$dayLimits['end_of_day']);
                    // $holidays_weekends_with_the_taken_dates = Helpers::getWeekendsHolidaysWithin($req->time_from,$dayLimits['end_of_day'],$this->logged_user->id);
                    // $net_taken_day_count = $total_taken_days - $holidays_weekends_with_the_taken_dates;

                    if($type == 'Normal Leave')
                        $remaining_leaves = Helpers::getRemainingLeaves($this->logged_user->id,date('Y'),'Normal');
                    else
                        $remaining_leaves = Helpers::getRemainingLeaves($this->logged_user->id,date('Y'),'Emergency');

                    if(($net_requested_day_count - $req->interval_in_days)>$remaining_leaves)
                    {
                        $data = [];
                        $data['status'] = 'error';
                        $data['msg'] = "You only have ".$remaining_leaves." Emergency leave days remaining this year";
                        return response()->json($data);    
                    }
                    elseif($time_to!=$req->time_to)
                    {
                        $req->time_to = $time_to;
                        $req->actual_time_to = $dayLimits['end_of_day'];
                        $req->interval_in_days = $net_requested_day_count;
                        $req->save();

                        $data = [];
                        $data['status'] = 'success';
                        $data['msg'] = "Changed";
                        return response()->json($data);
                    }
                }
            }
        }
    }
}