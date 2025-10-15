<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Helpers\Helpers;
use App\Http\Requests;
use App\Http\Helpers\SignInOut;
use Auth ;
use App\User;
use App\Office;
use DB;
use App\Sign_in_out;
use App\Att_profile;
use App\Managers_employee;
use App\Balance;
use App\Req;
use DataTables;
use Carbon\carbon;
class sign_in_editingController extends Controller
{
    public function __construct(){
        
            $this->logged_user = auth() ->user();
            
	}
    public function index() {
        // manager
    //     if($this->logged_user->office_id !=0 && $this->logged_user->role_id == 3)
    //     {
    //         $get_employees_of_manager = Managers_employee::where('manager_id',$this->logged_user->id)->pluck('employee_id')->toArray();
    //          $sign_ins = DB::table('sign_in')
    //         ->join('users', 'users.id', '=', 'sign_in.emp_id')
    //         ->where('users.office_id',$this->logged_user->office_id)
    //         ->where(function ($query) use ($get_employees_of_manager) {
    //             $query->whereIn('sign_in.emp_id',$get_employees_of_manager)
    //                   ->orWhere('users.manager_id',$this->logged_user->id);
    //         })
    //         ->leftjoin('users as creator','creator.id','=','sign_in.user_id')
    //         ->select('users.name','sign_in.*','creator.name as creator')
    //         ->get();             
    //     }
    //     // hr
    //     else if($this->logged_user->office_id !=0){
    //         $sign_ins = DB::table('sign_in')
	   //      ->join('users', 'users.id', '=', 'sign_in.emp_id')
	   //      ->where('users.office_id',$this->logged_user->office_id)
    //         ->leftjoin('users as creator','creator.id','=','sign_in.user_id')
	   //      ->select('users.name','sign_in.*','creator.name as creator')
	   //      ->get();
    //     }
    //     // Business partner
    //     else{
    //         $sign_ins = DB::table('sign_in')
	   //      ->join('users', 'users.id', '=', 'sign_in.emp_id')
	   //      ->where('users.company_id',$this->logged_user->company_id)
    //         ->leftjoin('users as creator','creator.id','=','sign_in.user_id')
	   //      ->select('users.name','sign_in.*','creator.name as creator')
	   //      ->get();
    //     }
    //     $data = [];
    //     foreach($sign_ins as $sign_in){
    //     $duration = Helpers::subtractDates($sign_in->sign_out_time,$sign_in->sign_in_time);
    //     $sign_in->duration = $duration;
    // }
        $data['partialView'] = 'sign_ins.list';
        // $data['sign_ins'] = $sign_ins; 
        $data['type'] = "sign_ins";
        return view('sign_ins.base', $data);
    }

    public function signinDatatable(Request $request)
    {
        $data=[];
        $url_array = explode('/',$_SERVER['HTTP_REFERER']);
        if($url_array[count($url_array)-1] == "sign_ins"){
         // manager
        if($this->logged_user->office_id !=0 && $this->logged_user->role_id == 3)
        {
            $get_employees_of_manager = Managers_employee::where('manager_id',$this->logged_user->id)->pluck('employee_id')->toArray();
             $sign_ins = DB::table('sign_in')
            ->join('users', 'users.id', '=', 'sign_in.emp_id')
            ->where('users.office_id',$this->logged_user->office_id)
            ->where(function ($query) use ($get_employees_of_manager) {
                $query->whereIn('sign_in.emp_id',$get_employees_of_manager)
                      ->orWhere('users.manager_id',$this->logged_user->id);
            })
            ->leftjoin('users as creator','creator.id','=','sign_in.user_id')
            ->pluck('sign_in.id');
            // ->toArray();             
        }
        // hr
        else if($this->logged_user->office_id !=0){
            $sign_ins = DB::table('sign_in')
            ->join('users', 'users.id', '=', 'sign_in.emp_id')
            ->where('users.office_id',$this->logged_user->office_id)
            ->leftjoin('users as creator','creator.id','=','sign_in.user_id')
            ->pluck('sign_in.id');
            // ->toArray();
        }
        // Business partner
        else{
            $sign_ins = DB::table('sign_in')
            ->join('users', 'users.id', '=', 'sign_in.emp_id')
            ->where('users.company_id',$this->logged_user->company_id)
            ->leftjoin('users as creator','creator.id','=','sign_in.user_id')
            ->pluck('sign_in.id');
            // ->toArray();
        }
        }
        else
        {
            $user_id = $this->logged_user->id;
        // get employees that the logged user is a copy manager for them
        $get_employees_of_manager = Managers_employee::where('manager_id',$this->logged_user->id)->get();
       
        $get_employees_of_manager_array = array();
        foreach($get_employees_of_manager as $employee){
            array_push($get_employees_of_manager_array, $employee->employee_id);
        }
        // Hr 
        if($this->logged_user->role_id == 2  ){
        $sign_ins = DB::table('sign_in')
            ->join('users', 'users.id', '=', 'sign_in.emp_id')
            ->leftjoin('users as creator', 'creator.id', '=', 'sign_in.user_id')
            ->where('users.office_id',$this->logged_user->office_id)
            ->whereNull('sign_in.sign_out_time')
            ->whereNotNull('sign_in.sign_in_time')
            ->select('users.name','sign_in.*','creator.name as creator')
            ->pluck('sign_in.id');
        }
        // Business Partner
        elseif ($this->logged_user->role_id == 1) {
            $sign_ins = DB::table('sign_in')
            ->join('users', 'users.id', '=', 'sign_in.emp_id')
            ->leftjoin('users as creator', 'creator.id', '=', 'sign_in.user_id')
            ->where('users.company_id',$this->logged_user->company_id)
            ->whereNull('sign_in.sign_out_time')
            ->whereNotNull('sign_in.sign_in_time')
            ->select('users.name','sign_in.*','creator.name as creator')
            ->pluck('sign_in.id');
        }
        // Manager
        else{

$sign_ins = DB::table('sign_in')
            ->join('users', 'users.id', '=', 'sign_in.emp_id')
            ->leftjoin('users as creator', 'creator.id', '=', 'sign_in.user_id')
            ->where(function ($query) use ($get_employees_of_manager_array,$user_id) {
                $query->whereIn('sign_in.emp_id',$get_employees_of_manager_array)
                      ->orWhere('users.manager_id',$user_id);
            })->where(function ($query) use ($get_employees_of_manager_array,$user_id) {
                $query->whereNull('sign_in.sign_out_time')
                    ->whereNotNull('sign_in.sign_in_time');
            })->select('users.name','sign_in.*','creator.name as creator')
            ->pluck('sign_in.id');


        }
        }
        $sign_ins = Sign_in_out::with(['getEmployee','creator'])->whereIn('id', $sign_ins)->orderBy('date', 'desc');
                return DataTables::eloquent($sign_ins)
                    ->addColumn('actions', function ($sign_in) {
                        if (Auth::user()->role_id == 2 || Auth::user()->role_id == 1) {
                            
                            $actions = '<a href="'.route("admin.sign_ins.edit",["id"=> $sign_in->id]).'" class="btn green pjax-link" ><i class="fa fa-edit"></i>Edit</a>';
                            //check if this is weekend or holiday and hide action button unless the user is allowed to work in weekends or holidays and require to sign in
                            $can_sign_in = 1;
                            $work_on_holiday_profile = Helpers::getProfile($sign_in->emp_id,"normal")->work_on_holiday_profile_id;
                            if($sign_in->status=="Weekend" || $sign_in->status=="Holiday")
                            {
                                $can_sign_in = 0;

                                if($work_on_holiday_profile!=0)
                                {
                                    $can_sign_in = Att_profile::where("id", $work_on_holiday_profile)->value('sign_in_req');
                                }
                            }

                            if($can_sign_in==1) 
                                return $actions;
                        }
                        return '' ;
                    })
                    ->addColumn('employee', function ($sign_in){
                        if($sign_in->getEmployee)
                        {
                            return $sign_in->getEmployee->name;
                        }
                        return '';
                    })
                    ->editColumn('sign_in_time', function ($sign_in) {
                     if(isset($sign_in->sign_in_time)) {
                  return carbon::parse($sign_in->sign_in_time)->format('l h:i:s A');
                    }
                        return '';
                    })->editColumn('sign_out_time', function ($sign_in) {
                   if(isset($sign_in->sign_out_time)){
                  return carbon::parse($sign_in->sign_out_time)->format('l h:i:s A')
                  ;}
                        return '';
                    })->addColumn('duration', function ($sign_in) {
                      return Helpers::subtractDates($sign_in->sign_out_time,$sign_in->sign_in_time);
                    })->editColumn('from_home', function ($sign_in) {
                        if($sign_in->from_home == 1){
                        return 'Yes'
                     ;}else{
                        return 'No'
                         ;}
                    })->addColumn('details', function ($sign_in) {
                     if(!is_null($sign_in->user_id)) {
                    return '<a  data-html="true" data-toggle="tooltip" title="'.($sign_in->user_id== 0?'System':$sign_in->creator->name).' created this sign in on '.carbon::parse($sign_in->created_date)->format('l d-M-Y h:i:s A').'">Details</a>';
                     } 
                    })
                    
                    //--@image-proccessing@--
            -> filter(function ($query) use ($request) {
        Sign_in_out::searchFiltration($query, $request);

        })
        ->rawColumns(['details', 'actions'])
        ->make(true);
    }
    public function noSignOuts() {
//         $user_id = $this->logged_user->id;
//         // get employees that the logged user is a copy manager for them
//         $get_employees_of_manager = Managers_employee::where('manager_id',$this->logged_user->id)->get();
       
//         $get_employees_of_manager_array = array();
//         foreach($get_employees_of_manager as $employee){
//             array_push($get_employees_of_manager_array, $employee->employee_id);
//         }
//         // Hr 
//         if($this->logged_user->role_id == 2  ){
//         $sign_ins = DB::table('sign_in')
//             ->join('users', 'users.id', '=', 'sign_in.emp_id')
//             ->leftjoin('users as creator', 'creator.id', '=', 'sign_in.user_id')
//             ->where('users.office_id',$this->logged_user->office_id)
//             ->whereNull('sign_in.sign_out_time')
//             ->whereNotNull('sign_in.sign_in_time')
//             ->select('users.name','sign_in.*','creator.name as creator')
//             ->get();
//         }
//         // Business Partner
//         elseif ($this->logged_user->role_id == 1) {
//             $sign_ins = DB::table('sign_in')
//             ->join('users', 'users.id', '=', 'sign_in.emp_id')
//             ->leftjoin('users as creator', 'creator.id', '=', 'sign_in.user_id')
//             ->where('users.company_id',$this->logged_user->company_id)
//             ->whereNull('sign_in.sign_out_time')
//             ->whereNotNull('sign_in.sign_in_time')
//             ->select('users.name','sign_in.*','creator.name as creator')
//             ->get();
//         }
//         // Manager
//         else{

// $sign_ins = DB::table('sign_in')
//             ->join('users', 'users.id', '=', 'sign_in.emp_id')
//             ->leftjoin('users as creator', 'creator.id', '=', 'sign_in.user_id')
//             ->where(function ($query) use ($get_employees_of_manager_array,$user_id) {
//                 $query->whereIn('sign_in.emp_id',$get_employees_of_manager_array)
//                       ->orWhere('users.manager_id',$user_id);
//             })->where(function ($query) use ($get_employees_of_manager_array,$user_id) {
//                 $query->whereNull('sign_in.sign_out_time')
//                     ->whereNotNull('sign_in.sign_in_time');
//             })->select('users.name','sign_in.*','creator.name as creator')
//             ->get();


//         }
        $data = [];
        $data['partialView'] = 'sign_ins.list';
        // $data['sign_ins'] = $sign_ins; 
        $data['type'] = "no_sign_outs";
        return view('sign_ins.base', $data);

    }

    public function init(){
    	$sign_in = new Sign_in_out();
    	$sign_in->save();
    	return redirect('/admin/sign_ins/'.$sign_in->id.'/edit');
    }

    public function edit($id){
    	$sign_in =  Sign_in_out::find($id);
    	
    	$offices = Office::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->orderBy('name')->get();
    	
    	if($this->logged_user->office_id !=0){
    		$employees = User::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)->orderBy('name')->get();
    	}else{
    		$employees = User::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->orderBy('name')->get();
    	}
    	
        $data = [];
        $data['offices'] = $offices;
        $data['employees'] = $employees;
        $data['sign_in'] = $sign_in;
        $data['partialView'] = 'sign_ins.form';
        $data['type'] = "sign_ins";
        return view('sign_ins.base', $data);
    }

    public function save(Request $request){
        $data = $request->input();
        if($data['day_type'] == ""){
            $data['day_type'] = "normal";
        }
        $sign_in = Sign_in_out::find($data['id']);

        if($sign_in->getEmployee->getProfile->sign_in_req)
        {
            $data['sign_in_time'] = date("Y-m-d H:i:s",strtotime($data['sign_in_time']));
            $sign_in_time_data = Helpers::getFullDayData($data['sign_in_time'],$data['emp_id'],$data['day_type']);
            $sign_in_date = $sign_in_time_data['date'];
        }
        else
        {
            $data['sign_in_time'] = date("Y-m-d H:i:s",strtotime($sign_in->date.' 00:00:00'));
            $data['sign_out_time'] = null;
        }

        if($sign_in->getEmployee->getProfile->sign_in_req)
        {
            if($sign_in->date != $sign_in_date && $data['user_status'] == "attended" ){
                $data = [];
                $data['status'] = 'error';
                $data['page'] = 'none';
                $data['msg'] = "The sign in time is in another workday";
                return response()->json($data); 
            }
            if($data['sign_out_time'] != ""){
                $data['sign_out_time'] = date("Y-m-d H:i:s",strtotime($data['sign_out_time']));
                $sign_out_time_data = Helpers::getFullDayData($data['sign_out_time'],$data['emp_id'],$data['day_type']);
                $user = User::find($data['emp_id']);
                date_default_timezone_set($user->getOffice->time_zone);
                if(strtotime($sign_out_time_data['end_of_day']) > strtotime(date('Y-m-d H:i')))
                {
                    $data = [];
                    $data['status'] = 'error';
                    $data['page'] = 'none';
                    $data['msg'] = "You cannot enter signout time during the working day hours";
                    return response()->json($data);                    
                }
                $sign_out_date = $sign_out_time_data['date'];
                if($sign_in->date != $sign_out_date ){
                    $data = [];
                    $data['status'] = 'error';
                    $data['page'] = 'none';
                    $data['msg'] = "The sign out time is in another workday";
                    return response()->json($data); 
                }
                if(strtotime($data['sign_out_time']) < strtotime($data['sign_in_time'])  ){
                    $data = [];
                    $data['status'] = 'error';
                    $data['page'] = 'none';
                    $data['msg'] = "The sign out time is before the sign in time";
                    return response()->json($data); 
                }
            }
        }

        if($data['user_status'] == "attended")
        {
            if($sign_in->status == 'Leave')
            {
                if(!$sign_in->getEmployee->getProfile->sign_in_req)
                    $sign_in_time = $sign_in->date." 00:00:01";
                else
                    $sign_in_time  = $data['sign_in_time'];
                // dd($sign_in_time);
                
                Helpers::removeLeavesFromSignin($sign_in->emp_id,$sign_in_time);
            }
            // if($sign_in->day_type != $data['day_type'])
            // {
                //remove req half days
            Req::where(['emp_id'=>$sign_in->emp_id,'type'=>'Half Day','req_day'=>$sign_in->date])->delete();

            if($data['day_type'] == '1st_half' || $data['day_type'] == '2nd_half')
            {
                if($data['day_sub_type'] == 'Normal')
                    $day_sub_type = "Normal";
                else
                    $day_sub_type = "Emergency";

                $remaining_leaves = Helpers::getRemainingLeaves($sign_in->emp_id,date('Y',strtotime($sign_in->date)),$day_sub_type);

                $total = $remaining_leaves - 0.5;
                if($total < 0)
                {
                    $data = [];
                    $data['status'] = 'error';

                    $data['msg'] = "You don't have any " .$day_sub_type. " leaves remaining this year";
                    return response()->json($data);
                }

                $req = new Req();
                $req->emp_id = $sign_in->emp_id;
                $req->type = "Half Day";
                $req->sub_type = $day_sub_type;
                $req->req_day = $sign_in->date;
                $req->add_info = $data['day_type']=='1st_half'?'First':'Second';
                $req->interval_in_days = 0.5;
                $req->taken = 1;
                $req->status = 1;
                $req->save();
            }
            
            $overRide = SignInOut::overRideSignInOut($sign_in->id,$data['sign_in_time'],$data['sign_out_time'],$data['home'],$data['day_type'],$data['day_sub_type']);
        }
        elseif($data['user_status'] == "Leave"){

            Helpers::removeLeavesFromSignin($sign_in->emp_id,$sign_in->date.' 00:00:00');
            $remaining_leaves = Helpers::getRemainingLeaves($sign_in->emp_id,date("Y",strtotime($sign_in->date)),"Normal",$profile_type="normal");
            if($remaining_leaves < 1){
                $data = [];
                $data['status'] = 'error';
                $data['page'] = 'none';
                $data['msg'] = "This user does not have enough normal leaves";
                return response()->json($data); 
            }
            $rollback = Helpers::rollbackSignInOut($sign_in->id);
            $new_sign_in = Helpers::createSigninWithDayOffStatus($sign_in->date,$sign_in->emp_id,"Leave",$this->logged_user->id);
            // $new_sign_in = new Sign_in_out();
            // $new_sign_in->date = $sign_in->date;

            // $new_sign_in->emp_id = $sign_in->emp_id;
            // $new_sign_in->status = "Leave";
            // $new_sign_in->day_type = "normal";
            // $new_sign_in->save();



            // $mine=Helpers::getDayLimits($new_sign_in->date,$new_sign_in->emp_id,"normal");

//////////////////////////////////////////////--------//////////////////////////////////////////////////
            $day_limits=Helpers::getFullDayData($new_sign_in->date,$new_sign_in->emp_id,"normal");
            
            //delete other requests on the same day
            $delete_day_requests = Req::where('req_day', $new_sign_in->date)
            ->where(function($q){
                $q->where('type', 'like', '%Half Day%')
                ->orWhere('type', 'like', '%Permissions%')
                ->orWhere('type', 'like', '%Home%');
            })
            ->where('emp_id', $new_sign_in->emp_id)
            ->delete();

            $new_request=new Req();
            $new_request->emp_id= $sign_in->emp_id;
            $new_request->type= "Normal Leaves";
            $new_request->status= 1;
            $new_request->taken=1;
            $new_request->time_from = date("Y-m-d H:i:s",strtotime($new_sign_in->date." 00:00:00"));
            $new_request->time_to = date("Y-m-d H:i:s",strtotime($new_sign_in->date." 23:59:59"));
            $new_request->actual_time_from = $day_limits['start_of_day'];
            $new_request->actual_time_to = $day_limits['end_of_day'];
            $new_request->interval_in_days = 1;
            $new_request->save();
            // dd($new_request->interval_in_days);
        }
        elseif($data['user_status'] == "Weekend"){
            
            $rollback = Helpers::rollbackSignInOut($sign_in->id);
            Helpers::createSigninWithDayOffStatus($sign_in->date,$sign_in->emp_id,"Weekend",$this->logged_user->id);
            // $new_sign_in = new Sign_in_out();
            // $new_sign_in->date = $sign_in->date;

            // $new_sign_in->emp_id = $sign_in->emp_id;
            // $new_sign_in->status = "Weekend";
            // $new_sign_in->day_type = "normal";
            // $new_sign_in->save();
        }
        elseif($data['user_status'] == "Absent"){
            $sign_in_date = $sign_in->date;
            $sign_in_emp_id = $sign_in->emp_id;

            $rollback = Helpers::rollbackSignInOut($sign_in->id);

            $sign_in_out = new Sign_in_out();
            $sign_in_out->emp_id = $sign_in_emp_id;
            $sign_in_out->status = $data['user_status'];
            $sign_in_out->date = $sign_in_date;
            $sign_in_out->user_id = 0;
            $sign_in_out->created_date = date("Y-m-d H:i:s");
            $sign_in_out->attended = 0;
            $sign_in_out->save();
        }
        
        $data = [];
        $data['status'] = 'success';
        $data['page'] = '/admin/sign_ins';
        $data['msg'] = "Saved Successfully";
        return response()->json($data);  
        
    	$data = [];
        $data['status'] = 'error';
        $data['page'] = 'none';
        $data['msg'] = "There was an error";
        return response()->json($data);  
    }
    
    public function delete($id){
       $delete = Sign_in_out::find($id)->delete();
    }





    public function addhalfDayRequests()
    {
        $sign_ins = Sign_in_out::whereIn('day_type',['1st_half','2nd_half'])->get();
        $reqs = Req::where('type','Half Day')->get();
        foreach ($sign_ins as $key => $sign_in) {
             if(!$reqs->contains(function($key,$value) use ($sign_in){
                return (
                $value->req_day == $sign_in->date &&
                $value->emp_id == $sign_in->emp_id  );
             }))
             {

                $req = new Req();
                $req->emp_id = $sign_in->emp_id;
                $req->type = "Half Day";
                $req->req_day = $sign_in->date;
                $req->add_info = $sign_in->day_type =='1st_half'?'First':'Second';
                $req->interval_in_days = 0.5;
                $req->taken = 1;
                $req->status = 1;
                $req->created_at = $sign_in->date; 
                $req->save();
             }
         } 
    }
}
