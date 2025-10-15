<?php

namespace App\Http\Controllers\ApiControllers;

use App\User ; 
use App\Http\Helpers\Helpers ;
use Illuminate\Http\Request;
use Auth ; 
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Managers_employee ; 
use DB ; 

class ReportsController extends Controller
{

	protected $logged_user ; 

	public function __construct()
	{
        $this->middleware(function ($request, $next) {
            $this->logged_user = auth() ->user();
            return $next($request);
        });
	}

    
    public function userSignIns(Request  $request)
    {

        $history = [] ; 

        if ($request->has('user_id')) {

            $history = User::find($request->user_id)->userSignInOutHistory($request ->month, $request ->year)
            ->get([
                'id',
                'date', 
                'sign_in_time', 
                'sign_out_time', 
                'status', 
                'from_home'
            ]) ;
        }
        else {

         $history = $this->logged_user->userSignInOutHistory($request ->month, $request ->year)
         ->get([
            'id', 
            'date', 
            'sign_in_time', 
            'sign_out_time', 
            'status', 
            'from_home'
        ]) ; 
     }


     return response([$history ->map(function ($sign_in){

        $sign_in ->sign_in_weekday = date('l', time($sign_in ->sign_in_time)) ; 
        $sign_in ->sign_out_weekday = date('l', time($sign_in ->sign_out_time)) ; 
        return $sign_in ;
    })->toArray()]);

 }

/*
    public function getAttendanceReport(Request $request)
    {
        dd(Helpers::getFullDayData('now', 8, "normal"));
        $all = []; 
        $present = []; 
        $absent = [];  
        $late = [];
        $onleave = []; 
    }

*/  public function listNoSignOuts(Request $request)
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

    public function userPenalties(Request $request)
    {

    	if ($request->has('user_id')) {

    		return response(User::find($request->user_id)->userPenaltiesHistory()->get([
            'date', 
            'quantity', 
            'deducted_from', 
            'penalty_reason', 

        ])) ; 	
    	}


    	return response($this->logged_user->userPenaltiesHistory()->get([
            'date', 
            'quantity', 
            'deducted_from', 
            'penalty_reason', 
        ])) ; 
    }


}
