<?php

namespace App\Http\Controllers\ApiControllers;

use DB ; 
use Auth ; 
use App\Req ; 
use App\User ; 
use Illuminate\Http\Request;
use App\Http\Helpers\Helpers ; 
use App\Http\Helpers\SignInOut ; 
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Managers_employee;
use App\Traits\ApiStatusCodeHandler ; 
use App\Sign_in_out ; 
use App\Suspend ; 
use App\Balance ;

class RequestsController extends Controller
{
    use ApiStatusCodeHandler ;

    protected $logged_user ; 

        
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->logged_user = auth() ->guard('api') ->user();
            return $next($request);
        });
    }


    public function saveEmergency(Request $request)
    {

        $request ->validate([
            'emergency_from' => 'required', 
            'emergency_to' => 'required',
        ]);

        $data = $request->input();

        //Start End Validations
        $to = strtotime($data['emergency_to']);
        $from = strtotime($data['emergency_from']);
        if($to<$from){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "The end date is before the start date";
             return $this ->failure($data['msg']) ; 
        }
        //Same year Validation
        $year_to = date("Y",strtotime($data['emergency_to']));
        $year_from = date("Y",strtotime($data['emergency_from']));
        if($year_to != $year_from){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "Request period must be in the same year";
            return $this ->failure($data['msg']) ; 
        }
        // Check if this leave starts on a hoilday or a weekend
        $weekend_holiday = Helpers::isThisRequestHolidayWeekend($this->logged_user->id,$data['emergency_from']);
        if($weekend_holiday){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You are trying to request a leave  on a day off";
            return $this ->failure($data['msg']) ; 
        }

        // check Intersecting requests
        $intersecting_requests = Helpers::validateIntersectingIntervalsRequests($this->logged_user->id,$data['emergency_from'],$data['emergency_to'],"Emergency Leave");
        $emergency_date = $data['emergency_from'];
        if(!$intersecting_requests['response']){
            $data = [];
            $data['status'] = 'error';
            $data['ids'] = [];
            // $data['msg'] = "This request conflicts with the interval of a previous request";
            $data['msg'] = 'You have ';
            foreach ($intersecting_requests['requests'] as $key => $request) {
                $data['msg'] .= $request->type.' on '.date('l d-M-Y',strtotime($emergency_date)).', ';
                array_push($data['ids'], $request->id);
            }
            $data['msg'] .= 'do you want to cancel it ?';
            $data['parameters'] = [$data['msg'],$data['ids']];
            $data['action_chain'] = 'Run function:conflictRequestsOnRequestingEmergencyLeave,Toaster:false';
            return $this ->failure($data['msg']) ; 
        }

        $total_requested_days = Helpers::getCountOfDaysBetween($data['emergency_from'],$data['emergency_to']);
        $total_requested_days = $total_requested_days;
        $holidays_weekends_with_the_requested_dates = Helpers::getWeekendsHolidaysWithin($data['emergency_from'],$data['emergency_to'],$this->logged_user->id);
        $net_requested_day_count = $total_requested_days - $holidays_weekends_with_the_requested_dates ;

        //Exceeding annual leaves Validations
        $remaining_leaves = Helpers::getRemainingLeaves($this->logged_user->id,date("Y",strtotime($data['emergency_from'])),"Emergency",$profile_type="normal");
        
        if($net_requested_day_count>$remaining_leaves){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You only have ".$remaining_leaves." Emergency leave days remaining this year";
            return $this ->failure($data['msg']) ; 

        }
        $profile = Helpers::getProfile($this->logged_user->id,"normal");
        $actual_time_from = date("Y-m-d H:i:s",strtotime($data['emergency_from']." ".$profile->sign_in_start_time));
        $dayLimits = Helpers::getDayLimits($data['emergency_to']." ".$profile->sign_in_start_time,$this->logged_user->id);
        
        $actual_time_to = $dayLimits['end_of_day'];
        $time_to = date("Y-m-d H:i:s",strtotime($data['emergency_to']." 23:59:59"));

        $req = new Req();
        if($profile->emergency_leave_without_permission == 1){
            $sign_in_out = Sign_in_out::where('date',date('Y-m-d',strtotime($data['emergency_from'])))->where('emp_id',$this->logged_user->id)->first();
            if($sign_in_out)
            {
            $rollback = Helpers::rollbackSignInOut($sign_in_out->id);
            Helpers::createSigninWithDayOffStatus($sign_in_out->date,$sign_in_out->emp_id,"Leave",$this->logged_user->id);
            // $new_sign_in = new Sign_in_out();
            // $new_sign_in->date = $sign_in_out->date;

            // $new_sign_in->emp_id = $sign_in_out->emp_id;
            // $new_sign_in->status = "Leave";
            // $new_sign_in->day_type = "normal";
            // $new_sign_in->save();
        }
            $req->status = 1;
        }
        $req->emp_id = $this->logged_user->id;
        $req->type = "Emergency Leaves";
        $req->time_from = date("Y-m-d H:i:s",strtotime($data['emergency_from']));
        $req->time_to = $time_to;
        $req->actual_time_from = $actual_time_from;
        $req->actual_time_to = $actual_time_to;
        $req->interval_in_days = $net_requested_day_count;
        
        
        
        
        if($req->save()){
            Helpers::sendReqEmail($req);
            Helpers::NotifyNewRequest($req) ; 

            $data = [];
            $data['status'] = 'success';
            $data['page'] = 'none';
            $data['msg'] = "Saved Successfully";
            return $this ->success($data['msg']) ; 

        }else{
            $data = [];
            $data['status'] = 'error';
            $data['page'] = 'none';
            $data['msg'] = "There was an error";
            return $this ->failure($data['msg']) ; 

        }
        
        

        
        
    
    }

    public function saveHalfDay(Request $request)
    {
        $request ->validate([
            'half_day' => 'required',
            'half' => 'required',
            'leave_type' => 'required'
        ]);

        $data = $request->input();

        $leave_type = $data['leave_type'];

        $req_half_day = strtotime($data['half_day']." ".$this->logged_user->getProfile->sign_in_end_time);
        $weekend_holiday = Helpers::isThisRequestHolidayWeekend($this->logged_user->id,$data['half_day']);
        if($weekend_holiday){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You are trying to request a half day on a day off";
            return $this ->failure($data ['msg']) ;
        }
        //Cutt-off time Validations
        $now = strtotime(date("Y-m-d H:i:s"));
        
        $required_cuttoff = $req_half_day - $now ;
        $cuttoff_time =$this->logged_user->getProfile->normal_leave_cuttoff;
        $parts = explode(":",$cuttoff_time);
        $hours = $parts[0];
        $mins = $parts[1];
        $secs = $parts[2];
        $real_cuttoff = $secs + $mins*60 + $hours*60*60;

        if($leave_type == 'normal' && $required_cuttoff<$real_cuttoff){
            $data = [];
            $data['status'] = 'error';
            $data['msg'] = "You must request a half day leave at least ".$hours .":".$mins." hours prior to the requested day";

            return $this ->failure($data ['msg']) ;
        }
        //Exceeding annual leave Validations
        // $previous_intervals = 18; //Days
        $current_interval = 0.5;
        // $total = $previous_intervals + $current_interval;
        // $max_allowed_leaves = $this->logged_user->getProfile->allowed_normal_leaves ;
        if($leave_type == 'normal')
            $remaining_leaves = Helpers::getRemainingLeaves($this->logged_user->id,date('Y'),'Normal');
        else
            $remaining_leaves = Helpers::getRemainingLeaves($this->logged_user->id,date('Y'),'Emergency');

        // $this->logged_user->getProfile->allowed_normal_leaves - $previous_intervals;
        $total = $remaining_leaves - $current_interval;
        if($total < 0){
            $data = [];
            $data['status'] = 'error';
            $data['msg'] = "You don't have any ".$leave_type." Leaves remaining this year";
            
            return $this ->failure($data ['msg']) ;
        }
        // validate intersecting requests
        $intersecting_requests = Helpers::validateIntersectingDayRequests($this->logged_user->id,$data['half_day'],"Half Day");
        $half_day = $data['half_day'];
        if(!$intersecting_requests['response']){
            $data = [];
            $data['status'] = 'error';
            $data['msg'] = 'you have ';
            foreach ($intersecting_requests['requests'] as $key => $request) {
                $data['msg'] .= $request->type.' on '.date('l d-M-Y',strtotime($half_day)).' ,';
            }
            $data['msg'] .= ' delete them first and try again';
            $data['parameters'] = $data['msg'];
            $data['action_chain'] = 'Run function:conflictRequestsOnRequesting,Toaster:false';
            // $data['msg'] = "This request conflicts with the interval of a previous request";
            
            // $data['msg'] = "This request conflicts with the interval of a previous request";
            return $this ->failure($data ['msg']) ;
        }

        if($data['half'] == 'First Half')
        {
            $data['half'] = 'First';
        }
        elseif($data['half'] == 'Second Half')
        {
            $data['half'] = 'Second';
        }

        $req = new Req();
        $req->emp_id = $this->logged_user->id;
        $req->type = "Half Day";
        $req->sub_type = $leave_type;
        $req->req_day = date("Y-m-d",strtotime($data['half_day']));
        $req->add_info = $data['half'];
        $req->interval_in_days = 0.5;
 
        if($req->save()){
            Helpers::sendReqEmail($req);
            Helpers::NotifyNewRequest($req) ; 

            $data = [];
            $data['status'] = 'success';
            $data['page'] = 'none';
            $data['msg'] = "Saved Successfully";
            return response()->json(
                        $data
            );  
        }else{
            $data = [];
            $data['status'] = 'error';
            $data['page'] = 'none';
            $data['msg'] = "There was an error";
            return $this ->failure($data ['msg']) ;
        }
        
    
    }
    public function saveNormal(Request $request)
    {

        $request ->validate([
            'normal_from'  => 'required',
            'normal_to' => 'required',
        ]);

        $data = $request->input();

        //Start End Validations
        $to = strtotime($data['normal_to']);
        $from = strtotime($data['normal_from']);
/*
            return response([
                'status' => 'error',
                'msg' => 'invalid time'
            ]) ; 
*/
        if($to<$from){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "The end date is before the start date";
            return $this ->failure($data['msg']) ; 

        }
        
        //Same year Validation
        $year_to = date("Y",strtotime($data['normal_to']));
        $year_from = date("Y",strtotime($data['normal_from']));
        if($year_to != $year_from){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "Request period must be in the same year";
            return $this ->failure($data['msg']) ; 
        }
        
        // Check if leave starts on holiday or weekend
        $weekend_holiday = Helpers::isThisRequestHolidayWeekend($this->logged_user->id,$data['normal_from']);
        // $weekend_holiday = Helpers::isThisRequestHolidayWeekend($this->logged_user->id,$data['normal_to']);
        if($weekend_holiday){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You are trying to request a leave on a day off";
         return $this ->failure($data['msg']) ; 
        }
        $from = strtotime($data['normal_from']." ".$this->logged_user->getProfile->sign_in_end_time);


        //Cutt-off time Validations
        $now = strtotime(date("Y-m-d H:i:s"));
        
        $required_cuttoff = $from - $now ;
        $cuttoff_time =$this->logged_user->getProfile->normal_leave_cuttoff;
        $parts = explode(":",$cuttoff_time);
        $hours = $parts[0];
        $mins = $parts[1];
        $secs = $parts[2];
        $real_cuttoff = $secs + $mins*60 + $hours*60*60;

        if($required_cuttoff<$real_cuttoff){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You must request a normal leave at least ".$hours .":".$mins." hours prior to the start of the leave";
            return $this ->failure($data['msg']) ; 

        }
        
        // validate intersectiong requests
        $intersecting_requests = Helpers::validateIntersectingIntervalsRequests($this->logged_user->id,$data['normal_from'],$data['normal_to'],"Normal Leave");
        $normal_leave = $data['normal_from'];
        if(!$intersecting_requests['response']){
            $data = [];
            $data['status'] = 'error';
            $data['msg'] = 'you have ';
            foreach ($intersecting_requests['requests'] as $key => $request) {
                $data['msg'] .= $request->type.' on '.date('l d-M-Y',strtotime($normal_leave)).' ,';
            }
            $data['msg'] .= ' delete them first and try again';
            $data['parameters'] = $data['msg'];
            $data['action_chain'] = 'Run function:conflictRequestsOnRequesting,Toaster:false';
            // $data['msg'] = "This request conflicts with the interval of a previous request";
            return $this ->failure($data['msg']) ;    
        }

        $total_requested_days = Helpers::getCountOfDaysBetween($data['normal_from'],$data['normal_to']);
        $holidays_weekends_with_the_requested_dates = Helpers::getWeekendsHolidaysWithin($data['normal_from'],$data['normal_to'],$this->logged_user->id);
        $net_requested_day_count = $total_requested_days - $holidays_weekends_with_the_requested_dates ;

        //Exceeding annual leaves Validations
        $remaining_leaves = Helpers::getRemainingLeaves($this->logged_user->id,date("Y",strtotime($data['normal_from'])),"Normal",$profile_type="normal");
        
        if($net_requested_day_count>$remaining_leaves){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You only have ".$remaining_leaves." normal leave days remaining this year";
            return $this ->failure($data['msg']) ; 

        }
        $profile = Helpers::getProfile($this->logged_user->id,"normal");
        $actual_time_from = date("Y-m-d H:i:s",strtotime($data['normal_from']." ".$profile->sign_in_start_time));
        $dayLimits = Helpers::getDayLimits($data['normal_to']." ".$profile->sign_in_start_time,$this->logged_user->id);
        $actual_time_to = $dayLimits['end_of_day'];
        $time_to = date("Y-m-d H:i:s",strtotime($data['normal_to']." 23:59:59"));
        $req = new Req();
        $req->emp_id = $this->logged_user->id;
        $req->type = "Normal Leaves";
        $req->time_from = date("Y-m-d H:i:s",strtotime($data['normal_from']." 00:00:00"));
        $req->time_to = $time_to;
        $req->actual_time_from = $actual_time_from;
        $req->actual_time_to = $actual_time_to;
        $req->interval_in_days = $net_requested_day_count;
        
        
        if($req->save()){
            Helpers::sendReqEmail($req);
            Helpers::NotifyNewRequest($req) ; 
 
            $data = [];
            $data['status'] = 'success';
            $data['page'] = 'none';
            $data['msg'] = "Saved Successfully";
            return $this ->success($data ['msg']) ; 
        }else{
            $data = [];
            $data['status'] = 'error';
            $data['page'] = 'none';
            $data['msg'] = "There was an error";
            return $this ->failure($data['msg']) ; 

        }
        
        

        
        
    
    }
    /**
     *
     * Save user request -- Permission . 
     */
    public function savePermission(Request $request){



        $request->validate([
            'permission_from' => 'required',
            'permission_to' => 'required',
        ]);


        $data = $request->input();


        
        //Start End Validations
        $to = strtotime($data['permission_to']);
        $from = strtotime($data['permission_from']);

        if($to<$from){
        	$data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "The end time is before the start time";
            return $this ->failure($data['msg']) ; 

        }
        $remaining_permissions_this_day_in_minutes = Helpers::getRemainingPermissions($this->logged_user->id,$data['permission_from'],"day");
        $remaining_permissions_this_month_in_minutes = Helpers::getRemainingPermissions($this->logged_user->id,$data['permission_from'],"month");
        if($remaining_permissions_this_day_in_minutes == Null){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You are requesting a permission out of the range of your normal workday";
            return $this ->failure($data['msg']) ; 
        }
        // validate weekend or holidays
        $weekend_holiday = Helpers::isThisRequestHolidayWeekend($this->logged_user->id,$data['permission_from']);
        if($weekend_holiday){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You are trying to request a permission on a day off";
            return $this ->failure($data['msg']) ; 
        }
      
        //permission unit validation

        $diff = $to - $from;
        $diff_mins = $diff/60;
        $permission_unit = $this->logged_user->getProfile->min_permission_unit;
        $permission_unit_mins = Helpers::timeToSeconds($permission_unit)/60;
        if($permission_unit_mins > 0){
            if(!is_int($diff_mins/$permission_unit_mins)){
                $data = [];
                $data['status'] = 'error';
                
                $data['msg'] = "The duration for your permission must be in multiples of ".$permission_unit_mins." minutes";
                return $this ->failure($data['msg']) ; 
            }
        }
        //Same day Validations
        $current_interval_in_minutes = ($to - $from)/60;
        if($current_interval_in_minutes>$remaining_permissions_this_day_in_minutes){
        	$data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You have exceeded the maximum permission duration acceptable per day";
            return $this ->failure($data['msg']) ; 

        }
        //Exceeding monthly permissions Validations
        
        if($current_interval_in_minutes>$remaining_permissions_this_month_in_minutes){
        	$data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You only have ".$remaining_permissions_this_month_in_minutes." permission minutes remaining this month";
            return $this ->failure($data['msg']) ; 

        }
        // validate intersectiong requests
        $intersecting_requests = Helpers::validateIntersectingIntervalsRequests($this->logged_user->id,$data['permission_from'],$data['permission_to'],"Permission");
        
        $permission_day = $data['permission_from'];
        if(!$intersecting_requests['response']){
            $data = [];
            $data['status'] = 'error';
            $data['msg'] = 'you have ';
            foreach ($intersecting_requests['requests'] as $key => $request) {
                $data['msg'] .= $request->type.' on '.date('l d-M-Y',strtotime($permission_day)).' ,';
            }
            $data['msg'] .= ' delete them first and try again';
            $data['parameters'] = $data['msg'];
            $data['action_chain'] = 'Run function:conflictRequestsOnRequesting,Toaster:false';
            $data['msg'] = "This request conflicts with the interval of a previous request";
            return $this ->failure($data['msg']) ; 
        }


        $req_day = Helpers::getDayLimits($data['permission_from'],$this->logged_user->id,"normal");
        $req_day = $req_day['start_of_day'];
        $req = new Req();
        $req->emp_id = $this->logged_user->id;
        $req->type = "Permissions";
        $req->req_day = $req_day;
        $req->time_from = $data['permission_from'];
        $req->time_to = $data['permission_to'];
        $req->actual_time_from = $data['permission_from'];
        $req->actual_time_to = $data['permission_to'];
        $req->interval_in_time = Helpers::subtractDates($data['permission_to'],$data['permission_from']);
        
        if($req->save()){
            
            Helpers::sendReqEmail($req);
            Helpers::NotifyNewRequest($req) ; 

            $data = [];
            $data['status'] = 'success';
            $data['page'] = 'none';
            $data['msg'] = "Saved Successfully";
            return $this ->success($data['msg']) ; 
        }else{
        	$data = [];
            $data['status'] = 'error';
            $data['page'] = 'none';
            $data['msg'] = "There was an error";
            return $this ->failure($data['msg']) ; 

        }
        
        

        
        
    
    }


	/**
     * Get auth user's requests  
     * @param      \Illuminate\Http\Request  $request  The request
     * @return     <type>                    ( description_of_the_return_value ) */
    public function report(Request $request)
    {
                if(!isset($request ->month)||empty($request ->year) )
        {
            return $this ->failure('Missing parameters') ; 

        }

       
        $month = $request ->month ; 
        $year  = $request ->year ; 

        $all = array() ; 
        $pending  = array() ; 


        $q = $this->logged_user->getRequests() ; 

        $pending_requests_q =   clone $q ; 
        $all_requests_q = clone $q  ; 

        
        
        $pending =   $pending_requests_q
        ->where('requests.status','=', '2')
        ->get([

            'requests.id as req_id', 
            'emp_id',
            'requests.type', 
            'requests.status', 
            'requests.time_from', 
            'requests.time_to', 
            'requests.req_day', 
            'taken' ,
            'users.name' ,
            'requests.add_info'
        ]) ; 


        $all = $all_requests_q
        ->where(function($query) use( $year, $month){

            return $query ->where(function($q) use ($year, $month){

                 return $q -> where('requests.type', '!=', 'Half Day')
               ->where('requests.type', '!=', 'Home')
               ->where('requests.type', '!=', 'Overtime') 
               ->whereYear('requests.time_from', '>=', $year)
               ->whereYear('requests.time_to', '<=', $year)
               ->whereMonth('requests.time_from', ($month == 0) ? '!=' : '>=', $month)
               ->whereMonth('requests.time_to', ($month == 0) ? '!=' : '<=', $month) ; 

            })
            ->orWhere(function($q) use($year, $month){

               
                    return $q ->where(function ($query) use ($year ,$month){

                        return $query 
                        ->where('requests.type', '=', 'Half Day')
                        ->orWhere('requests.type', '=', 'Home')
                        ->orWhere('requests.type', '=', 'Overtime') ; 
                    })
                
               
               ->whereYear('requests.req_day', '=', $year)
               ->whereMonth('requests.req_day', ($month == 0) ? '!=' : '=', $month) ; 
  
               }) ; 
           

        }) 
        ->get([

            'requests.id as req_id', 
            'emp_id',
            'requests.type', 
            'requests.status', 
            'requests.time_from', 
            'requests.time_to', 
            'requests.req_day', 
            'taken' ,
            'users.name' ,
            'requests.add_info'
        ]); 



        

        $data ['pending']  = $pending ; 
        $data ['all']  = $all ; 
        return response($data) ;

    }

    
    /**
     * Get inbound requests if the user ['HR', 'Manager'] 
     * Get inbound requests for specific user -- user_id
     * @param      \Illuminate\Http\Request  $request  The request
     * @return      array of requests    
     */


    public function inboundRequests(Request $request)
    {
        if(!isset($request ->month)||empty($request ->year))
        {
            return $this ->failure('Missing parameters') ; 

        }
        $month = $request ->month ; 
        $year  = $request ->year ; 

        $suspended = Suspend::where('start_date', '<=', date('Y-m-d H:i:s', time()))
        ->where('admin_show', 1) 
        ->where(function($q){
            $q ->where('end_date', null)
            ->orWhere('end_date', '>=', date('Y-m-d H:i:s', time())) ; 
        }) 
        ->get() 
        ->pluck('user_id')
        ->toArray() ; 

        
         if($request ->user_id){
            $q = User::find($request ->user_id)->getRequests()

                            ->select(
                                'requests.id', 
                                'requests.type', 
                                'requests.status', 
                                'requests.time_from', 
                                'requests.time_to', 
                                'requests.req_day', 
                                'taken' ,
                                'users.name',
                                'requests.type',
                                'requests.add_info',
                                'requests.interval_in_time'
                            ) ; 

        }
        else 

        $q  = $this ->logged_user ->getInboundRequests()
        ->where(function($query) use ($request){
            if(isset($request ->office_id))
                $query ->where('users.office_id', $request ->office_id)  ; 
            if(isset($request ->department_id))
                $query ->where('users.department_id', $request ->department_id)  ; 

        })  ; 

        $all = array(); 
        $pending  = array(); 

        $pending_requests_q =   clone $q ; 
        $all_requests_q = clone $q  ; 

        
        
        $pending =   $pending_requests_q
        ->where('requests.status','=', '2')
        ->get([

            'requests.id as req_id', 
            'emp_id',
            'requests.type', 
            'requests.status', 
            'requests.time_from', 
            'requests.time_to', 
            'requests.req_day', 
            'taken' ,
            'users.name' ,
            'requests.add_info',
            'requests.interval_in_time'
        ]) ; 


        $all = $all_requests_q->whereNotIn('requests.emp_id', $suspended)
        ->where(function($query) use( $year, $month){

            return $query ->where(function($q) use ($year, $month){

                 return $q -> where('requests.type', '!=', 'Half Day')
               ->where('requests.type', '!=', 'Home')
               ->where('requests.type', '!=', 'Overtime') 
               ->whereYear('requests.time_from', '>=', $year)
               ->whereYear('requests.time_to', '<=', $year)
               ->whereMonth('requests.time_from', ($month == 0) ? '!=' : '>=', $month)
               ->whereMonth('requests.time_to', ($month == 0) ? '!=' : '<=', $month) ; 

            })
            ->orWhere(function($q) use($year, $month){

               
                    return $q ->where(function ($query) use ($year ,$month){

                        return $query 
                        ->where('requests.type', '=', 'Half Day')
                        ->orWhere('requests.type', '=', 'Home')
                        ->orWhere('requests.type', '=', 'Overtime') ; 
                    })
                
               
               ->whereYear('requests.req_day', '=', $year)
               ->whereMonth('requests.req_day', ($month == 0) ? '!=' : '=', $month) ; 
  
               }) ; 
           

        }) 
        ->get([

            'requests.id as req_id', 
            'emp_id',
            'requests.type', 
            'requests.status', 
            'requests.time_from', 
            'requests.time_to', 
            'requests.req_day', 
            'taken' ,
            'users.name' ,
            'requests.add_info',
            'requests.interval_in_time'
        ]); 



/*
        foreach($reqs as $req){

            // dd($reqs) ; 
           if($req ->status == 2 )
                array_push($pending, $req)  ; 

            if (($req ->type == "Half Day" || $req ->type == "Home" || $req ->type == "Overtime") && date('Y', strtotime($req ->req_day)) == $year && date('m', strtotime($req ->req_day)) == $month)

                 array_push($all, $req)  ; 

            else if (date('Y', strtotime($req ->time_from)) <= $year && date('m', strtotime($req ->time_from)) <= $month && date('Y', strtotime($req ->time_to)) >= $year && date('m', strtotime($req ->time_to)) >= $month) 
                array_push($all, $req)  ; 

        }
*/
        $data ['pending']  = $pending ; 
        $data ['all']  = $all ; 
        return response($data) ;
    	
    }

    public function cancelRequest(Request $request)
    {

        $req = Req::find($request->req_id);
        if(empty($req))
            return $this ->failure('Request not found') ; 
        
        $dayLimits = Helpers::getDayLimits(date('Y-m-d H:i:s'),$req->emp_id);
        $today = $dayLimits['start_of_day'];
        if($req->type == "Permissions" || $req->type == "Half Day" || $req->type == "Home")
        {
            $req->delete();
            return response(['status' => 'success']);
        }

        if($req->type == "Emergency Leaves" || $req->type == "Normal Leaves")
        {
            // if the user did not use any day from the leave 
            if(strtotime($req->time_from) > strtotime($today))
            {
                $req->delete();
                return response(['status' => 'success']);    

                // user has already  taken part of the leave
            }
            else
            {
                $total_taken_days = Helpers::getCountOfDaysBetween($req->time_from,$dayLimits['end_of_day']);
                $holidays_weekends_with_the_taken_dates = Helpers::getWeekendsHolidaysWithin($req->time_from,$dayLimits['end_of_day'],$this->logged_user->id);
                $net_taken_day_count = $total_taken_days - $holidays_weekends_with_the_taken_dates ;
                $req->time_to = $today;
                $req->actual_time_to = $dayLimits['end_of_day'];
                $req->interval_in_days = $net_taken_day_count;
                $req->save();
                
                return response([
                    'status' => 'success'
                ]) ; 
            }

        }
    }    

    public function acceptRequest(Request $request)
    {
        $id  = $request ->req_id ; 
        $req = Req::find($id);
        $req->status = 1;   
        $req->save(); 

        Helpers::sendReqEmail($req);
        Helpers::NotifyRequestActionTaken($req) ; 

        //get the sign in details of this day
        $sign_in_out = Sign_in_out::where('date',$req->req_day)->where('emp_id',$req->emp_id)->first();
        
        //if there is a recored already for the requested day
        if($sign_in_out)
        {
            if($req->type == "Permissions" || $req->type == "Half Day")
            {
                //All code that checks Permission cases are placed in Helpers/SignInOut.php 
                SignInOut::overRideSignInOut($sign_in_out->id,$sign_in_out->sign_in_time,$sign_in_out->sign_out_time,$sign_in_out->from_home);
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
        
        return $this ->success('Done') ; 
    }

    public function reject(Request $request){

        $req = Req::find($request ->req_id);
        $req->status = 0;
        $req->save();
        Helpers::sendReqEmail($req);
        Helpers::NotifyRequestActionTaken($req) ; 
        return $this ->success('Done') ; 

    }

    public function saveFlexHome(Request $request)
    {
        if(empty($request ->home_day))
            return $this ->failure('Missing parameters') ; 
        

        $data = $request->input();




        $weekend_holiday = Helpers::isThisRequestHolidayWeekend($this->logged_user->id,$data['home_day']);
        if($weekend_holiday){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You are trying to request a work from home day on a day off";
            
            return $this ->failure( $data ['msg']) ; 
        }
        //Week quota exceeded Validations
        $home_day = $data['home_day'];
        $req_day_order = date("N",strtotime($home_day));

        $req_day_order=$req_day_order+2;
        if($req_day_order >7){
            $req_day_order = $req_day_order -7; 
        }
        
        $req_day_week_offset = $req_day_order - $this->logged_user->getProfile->week_start_day;
        if($req_day_week_offset<0){
            $req_day_week_offset = $req_day_week_offset +7;
        }
        $week_start_date = date("Y-m-d",strtotime($home_day."- ".$req_day_week_offset." days"));
        $week_end_date = date("Y-m-d",strtotime($week_start_date."+ 6 days"));
        $previous_work_from_homes = Req::where('emp_id',$this->logged_user->id)->where('type','Home')->whereIn('status',array(1,2))->where('req_day','>=',$week_start_date)->where('req_day','<=',$week_end_date)->count();//Pending + Accepted
        $balance_added = Balance::where('emp_id',$this->logged_user->id)->where('type','Home')->where('date_from',$week_start_date)->where('date_to',$week_end_date)->sum('quantity');
        $total_to_check_against = $previous_work_from_homes + $balance_added+1;
        if($total_to_check_against > $this->logged_user->max_homeDays_per_week){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You have exceeded your work from home quota for this week";
            return $this ->failure( $data ['msg']) ; 

        }
        
    
        
        // validate intersecting requests
        $intersecting_requests = Helpers::validateIntersectingDayRequests($this->logged_user->id,$home_day,"Home");
        if(!$intersecting_requests['response']){
            $data = [];
            $data['status'] = 'error';
            $data['msg'] = 'you have ';
            foreach ($intersecting_requests['requests'] as $key => $request) {
                $data['msg'] .= $request->type.' on '.date('l d-M-Y',strtotime($home_day)).' ,';
            }
            $data['msg'] .= ' delete them first and try again';
            $data['parameters'] = $data['msg'];
            $data['action_chain'] = 'Run function:conflictRequestsOnRequesting,Toaster:false';
            // $data['msg'] = "This request conflicts with the interval of a previous request";
            
            // $data['msg'] = "This request conflicts with the interval of a previous request";
            return $this ->failure( $data ['msg']) ; 

        }
        
        
        
        $req = new Req();
        $req->emp_id = $this->logged_user->id;
        $req->type = "Home";
        $req->req_day = date("Y-m-d",strtotime($data['home_day']));
        
        if($req->save()){
            Helpers::sendReqEmail($req);
            Helpers::NotifyNewRequest($req) ; 
            $data = [];
            $data['status'] = 'success';
            $data['page'] = 'none';
            $data['msg'] = "Saved Successfully";
            return response()->json(
                        $data
            );  
        }else{
            $data = [];
            $data['status'] = 'error';
            $data['page'] = 'none';
            $data['msg'] = "There was an error";
            return $this ->failure( $data ['msg']) ; 

        }
    
    }

    public function saveExchangeHome(Request $request)
    {

     
        if(empty($request ->home_day) || empty($request ->instead))
            return $this ->failure('Missing parameters') ; 
        
       $data = $request->input();

        $weekend_holiday = Helpers::isThisRequestHolidayWeekend($this->logged_user->id,$data['home_day']);
        if($weekend_holiday){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You are trying to request a work from home day on a day off";
            return $this ->failure($data ['msg']) ; 
        }
        //Default work from home days Validations
        $home_day = $data['home_day'];
        $req_day_name = date("l",strtotime($home_day));
        $default_work_from_home_days = explode(",",$this->logged_user->home_days);

        if(in_array($req_day_name, $default_work_from_home_days)){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You cant not choose ".$req_day_name;
             return $this ->failure($data ['msg']) ; 
        }
        $req_day_order = date("N",strtotime($data['home_day']));
        $req_day_order=$req_day_order+2;
        if($req_day_order >7){
            $req_day_order = $req_day_order -7; 
        }
        
        $req_day_week_offset = $req_day_order - $this->logged_user->getProfile->week_start_day;
        if($req_day_week_offset<0){
            $req_day_week_offset = $req_day_week_offset +7;
        }
        $week_start_date = date("Y-m-d",strtotime($home_day."- ".$req_day_week_offset." days"));
        $week_end_date = date("Y-m-d",strtotime($week_start_date."+ 6 days"));
        $previous_work_from_homes = Req::where('emp_id',$this->logged_user->id)->where('type','Home')->whereIn('status',array(1,2))->where('req_day','>=',$week_start_date)->where('req_day','<=',$week_end_date);//Pending + Accepted
        $balance_added = Balance::where('emp_id',$this->logged_user->id)->where('type','Home')->where('date_from',$week_start_date)->where('date_to',$week_end_date)->sum('quantity');

        $instead = $data['instead'];

        if(in_array($instead, $previous_work_from_homes->pluck('add_info')->toArray()))
        {
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = $instead." is already exchanged this week.";
            return $this ->failure($data ['msg']); 
        }

        $total_to_check_against = $previous_work_from_homes->count() + $balance_added +1;
        //$total_to_check_against = $previous_work_from_homes + $balance_added +1;
        if($total_to_check_against > $this->logged_user->max_homeDays_per_week){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "You have exceeded your work from home quota for this week";
            return $this ->failure($data ['msg']) ; 

        }
        
        // validate intersecting requests
        $intersecting_requests = Helpers::validateIntersectingDayRequests($this->logged_user->id,$home_day,"Home");
        if(!$intersecting_requests['response']){
            $data = [];
            $data['status'] = 'error';
            $data['msg'] = 'you have ';
            foreach ($intersecting_requests['requests'] as $key => $request) {
                $data['msg'] .= $request->type.' on '.date('l d-M-Y',strtotime($home_day)).' ,';
            }
            $data['msg'] .= ' delete them first and try again';
            $data['parameters'] = $data['msg'];
            $data['action_chain'] = 'Run function:conflictRequestsOnRequesting,Toaster:false';
            // $data['msg'] = "This request conflicts with the interval of a previous request";
            
            // $data['msg'] = "This request conflicts with the interval of a previous request";
            return $this ->failure($data ['msg']) ; 

        }

        // validate exchanged day was not previously taken
        $weekLimits = Helpers::getWeekOfThis($data['home_day'],$this->logged_user->id);
        $week_start_date = $weekLimits['start_date'];
        $day_date = Helpers::moveUntillDayName($week_start_date,$data['instead']);
        
        $already_taken = Sign_in_out::where("date",$day_date)->where("emp_id",$this->logged_user->id)->where('from_home',1)->count();
        if($already_taken >0){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "The day you are trying to exchange has been previously taken this week";
            return $this ->failure($data ['msg']) ; 

        }


        $req = new Req();
        $req->emp_id = $this->logged_user->id;
        $req->type = "Home";
        $req->req_day = date("Y-m-d",strtotime($data['home_day']));
        $req->add_info = $data['instead'];
        
        
        
        if($req->save()){
            Helpers::sendReqEmail($req);
            Helpers::NotifyNewRequest($req) ; 
            $data = [];
            $data['status'] = 'success';
            $data['page'] = 'none';
            $data['msg'] = "Saved Successfully";
            return response()->json(
                        $data
            );  
        }else{
            $data = [];
            $data['status'] = 'error';
            $data['page'] = 'none';
            $data['msg'] = "There was an error";
            return $this ->failure($data ['msg']) ; 

        }
        
    
    }

    public function editSignoutInterval(Request $request)
    {
        $data = $request->input();
        
        if(empty($data ['id']) || empty($data ['interval_in_time'])){
            return $this ->failure('Missing parameters') ;
        }
        

        $req = Req::find($data['id']);


        $req->interval_in_time = $data['interval_in_time'];
        
        if($req->save())
        {
            $data = [];
            $data['status'] = 'success';
            $data['msg'] = "Saved Successfully";
            return response()->json($data);  
        }
        else
        {
            $data = [];
            $data['msg'] = "There was an error";
            return $this ->failure($data ['msg']) ; 
        }
    }


}
