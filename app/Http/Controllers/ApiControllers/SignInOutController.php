<?php

namespace App\Http\Controllers\ApiControllers;

use Illuminate\Http\Request;

use Auth ; 
use App\Http\Helpers\SignInOut ; 
use App\Http\Requests;
use App\Http\Helpers\Helpers ; 
use App\Http\Controllers\Controller;
use Carbon ; 
use App\User ; 
use App\Traits\ApiStatusCodeHandler ; 
use App\Sign_in_out ; 
use App\Req ; 

class SignInOutController extends Controller
{
    use ApiStatusCodeHandler ; 

    protected $logged_user ;

    public function __construct()
    {
            $this->middleware(function ($request, $next) {
            $this->logged_user = Auth::guard('api')->user();

            if($this ->logged_user ->getRole ->name != "Owner")
            {

            $this->normal_profile =$this->logged_user->getProfile; 
            date_default_timezone_set($this->logged_user->getOffice->time_zone);

            }
            $this->date = date("Y-m-d");
            $this->dateTime = date("Y-m-d H:i:s");
            return $next($request);
        });


    }

	/**
	 *	Sign in 
	 */
	public function sign_in(Request $request){

		$sign_in = SignInOut::sign_in("now",$this->logged_user->id, '', '', '', null, null, null, 0, array('lng' => $request ->lng, 'lat' => $request ->lat));

        
        $data = [];
        $data['status'] = $sign_in['status'];
        
        if(isset($sign_in['confirm'])){
            $data['confirm'] = $sign_in['confirm'];
        }
        if(isset($sign_in['confirm_msg'])){
            $data['confirm_msg'] = $sign_in['confirm_msg'];
        }
        
        if(isset($sign_in['msg'])){
            $data['msg'] = $sign_in['msg'];
        }
        
        if(isset($data ['confirm']) && $data ['confirm'] == 1)

            return response([
                'status' => 'error',
                'msg' => $data ['confirm_msg'],
                'confirm' => 1
            ], 422) ; 
        else {
            if ($data ['status'] == 'error')
                return $this ->failure($data ['msg']) ; 
        else 
                return response() ->json($data) ; 
        }
	}


    //Edit sign_in_out .

    public function update(Request $request)
    {


        $data = $request->input();
    
        if(empty($data ['sign_in_time']) || empty($data ['sign_out_time']) || empty($data ['id']))
            return $this ->failure('Missing parameters')         ; 
        $data['day_type'] = "normal";
        
        $sign_in = Sign_in_out::find($data['id']);

        if(!$sign_in)
            return $this ->failure('Sign in record not found') ; ;

        $data ['emp_id']  = $sign_in ->emp_id ;

        $data['sign_in_time'] = date("Y-m-d H:i:s",strtotime($data['sign_in_time']));
        
        $sign_in_time_data = Helpers::getFullDayData($data['sign_in_time'],$data['emp_id'],$data['day_type']);
        $sign_in_date = $sign_in_time_data['date'];
        if($sign_in->date != $sign_in_date){
            $data = [];
            $data['status'] = 'error';
            $data['page'] = 'none';
            $data['msg'] = "The sign in time is in another workday";
            return $this ->failure($data ['msg']) ; 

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
                return $this ->failure($data ['msg']) ;                 
                }
            $sign_out_date = $sign_out_time_data['date'];
            if($sign_in->date != $sign_out_date ){
                $data = [];
                $data['status'] = 'error';
                $data['page'] = 'none';
                $data['msg'] = "The sign out time is in another workday";
                return $this ->failure($data ['msg']) ; 

            }
            if(strtotime($data['sign_out_time']) < strtotime($data['sign_in_time'])  ){
                $data = [];
                $data['status'] = 'error';
                $data['page'] = 'none';
                $data['msg'] = "The sign out time is before the sign in time";
                return $this ->failure($data ['msg']) ; 

            }
        }

            $overRide = SignInOut::overRideSignInOut($sign_in->id,$data['sign_in_time'],$data['sign_out_time'],"",$data['day_type']);
 
        
        
        
            $data = [];
            $data['status'] = 'success';
            $data['page'] = '/admin/sign_ins';
            $data['msg'] = "Saved Successfully";
            return response()->json(
                        $data
            );  
        
            
    }

	/**
	 * 	Sign out 
	 */
	public function sign_out(Request $request){


        if(!isset($request ->force_confirm))
            return $this ->failure('Missing parameter') ;
        
        $force_confirm = $request ->force_confirm ; 
		$sign_out = SignInOut::sign_out("now",$this->logged_user->id,'employee',$force_confirm,null);

        $data = [];
        $data['status'] = $sign_out['status'];
        if(isset($sign_out['page'])){
            $data['page'] = $sign_out['page'];
        }
        if(isset($sign_out['confirm'])){
            $data['confirm'] = $sign_out['confirm'];
        }
        if(isset($sign_out['confirm_msg'])){
            $data['confirm_msg'] = $sign_out['confirm_msg'];
        }
        if(isset($sign_out['route'])){
            $data['route'] = $sign_out['route'];
        }
        if(isset($sign_out['msg'])){
            $data['msg'] = $sign_out['msg'];
        }
        // dd($data ['confirm']) ; 

        if(isset($data ['confirm'] ) && $data ['confirm'] == 0){
            // return $this ->failure($data ['confirm_msg']) ;
            return response([
                'status' => 'error',
                'confirm' => 1, 
                'msg' => $data ['confirm_msg']
            ]);

        }else{
            if($data ['status'] == 'error')
                return $this ->failure($data ['msg']) ; 
            else return $this ->success($data ['msg']) ;
        }

        /*
        return response()->json(
                    $data
        );*/
	}

    public function checkSignInOutStatus(Request $request)
    {
        return Helpers::signInOutButtonStatus($this->logged_user->id,"now");
    }

    public function report(Request $request)  {


        $history = [] ; 

        $month = !empty($request ->month) ? $request ->month : Carbon::now()->month ; 
        $year = !empty($request ->year) ? $request ->year : Carbon::now() ->year ; 


        if ($request->has('user_id')) {

            $history = User::find($request->user_id)->userSignInOutHistory($month, $year)
            ->get([
                'id',
                'date', 
                'sign_in_time', 
                'sign_out_time', 
                'status', 
                'from_home',
                'created_date'
            ]) ;
        }
        else {

         $history = $this->logged_user->userSignInOutHistory($month, $year)
         ->get([
            'id', 
            'date', 
            'sign_in_time', 
            'sign_out_time', 
            'status', 
            'from_home',
            'created_date'
        ]) ; 
     }


     return response($history ->map(function ($sign_in){

        $sign_in ->sign_in_weekday = Carbon::parse($sign_in->date)->format('l') ; 
        return $sign_in ;
    }));

 }

 public function noSignOuts(Request $request){
    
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
            //->select('users.name','sign_in.*','creator.name as creator')
        ->get([
            'users.name',
            'sign_in.sign_in_time', 
            'status', 
            'day_type',
            'from_home',
        ]);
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
        ->get();


    }

    return response($sign_ins);
    
 }

 public function dismissWorkFromHome (Request $request)         
 {
    $home_record = Sign_in_out::where('emp_id',$this->logged_user->id)->orderBy('id','desc')->first(); 
    $home_record->from_home =0;
    $home_record->save();

    $sign_in_lng = $home_record->sign_in_lng;
    $sign_in_lat = $home_record->sign_in_lat;
    $sign_in_ip = $home_record->sign_in_ip_address;

    $work_from_home_request = Helpers::isThisDate($this->date,"Accepted","Home",$this->logged_user->id);
    if($work_from_home_request){
        $request = Req::where('emp_id',$this->logged_user->id)->where('type','Home')->where('req_day',$this->date)->first();
        $request->status = 0;
        $request->taken = 0;
        $request->save();
    }

    Helpers::rollbackSignInOut($home_record ->id) ; 
    $data = SignInOut::sign_in("now",$this ->logged_user ->id,"0", '', '', $sign_in_lng, $sign_in_lat, $sign_in_ip, 1, array('lng' => $request ->lng, 'lat' => $request ->lat)) ; 
    
    if($data ['status'] == 'error') {

        $work_from_home_request = Helpers::isThisDate($this->date,"Accepted","Home",$this->logged_user->id);
        if($work_from_home_request){            $request = Req::where('emp_id',$this->logged_user->id)->where('type','Home')->where('req_day',$this->date)->first();
            $request->status = 1;
            $request->taken = 0;
            $request->save();
        }
    }

    return($data) ;
 }

}
