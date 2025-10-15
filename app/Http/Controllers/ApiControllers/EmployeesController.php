<?php

namespace App\Http\Controllers\ApiControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Suspend ; 
use App\User ;
use Auth ;  
use App\Managers_employee ; 
use App\Office ; 

class EmployeesController extends Controller
{

	protected $logged_user ;

	public function __construct(){

		$this->middleware(function ($request, $next) {
			$this->logged_user = auth()->user();
			date_default_timezone_set(Office::find(2)->time_zone);
            

			return $next($request);
		});
	}

	public function allEmployees(Request $request){


		$suspended = Suspend::where('start_date', '<=', date('Y-m-d H:i:s', time()))
		->where('admin_show', 1)
		->where(function($q){
			$q ->where('end_date', null)
			->orWhere('end_date', '>=', date('Y-m-d H:i:s', time())) ; 
		}) ->get() ->pluck('user_id')->toArray() ; 


        // Non business partner
        if($this->logged_user->office_id !=0){
            $employees = User::where('id', '!=', $this ->logged_user ->id)-> where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)->get();

            if($this->logged_user->getRole ->name == 'Manager'){

                $employees_copied_manager=Managers_employee::where("manager_id",$this->logged_user->id)->pluck("employee_id");

                $employees = User::where('id', '!=', $this ->logged_user ->id)->where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)
                     ->whereIn('id',$employees_copied_manager)->orWhere('manager_id',$this->logged_user->id)->get();
            }
        }
        // business partner
        else{
            $employees = User::where('id', '!=', $this ->logged_user ->id)->where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where(function($q) use ($request){
            	if(isset($request ->office_id))
            		$q ->where('users.office_id', $request ->office_id)  ; 
            	if(isset($request ->department_id))
            		$q ->where('users.department_id', $request ->department_id)  ; 

            })
            ->get();
        }


        $data = [] ;
        foreach($employees as $employeeObject){

        	if(!in_array($employeeObject ->id, $suspended))
	        array_push($data, User::getUserDataDetails($employeeObject ->id)) ;
        }

        return response($data) ; 
     
	
	}

	public function managedEmployees(Request $request){

		$suspended = Suspend::where('start_date', '<=', date('Y-m-d H:i:s', time()))
		->where('admin_show', 1)
		->where(function($q){
			$q ->where('end_date', null)
			->orWhere('end_date', '>=', date('Y-m-d H:i:s', time())) ; 
		}) ->get() ->pluck('user_id')->toArray() ; 

		$employees_copied_manager=Managers_employee::where("manager_id",$this->logged_user->id)->pluck("employee_id");

		$employees = User::where('id', '!=', $this ->logged_user ->id)->where('admin_show',1)
		->where(function($q) use ($employees_copied_manager) {
			$q->whereIn('id',$employees_copied_manager)
			->orWhere('manager_id',$this->logged_user->id) ; 
		})
		
		->where(function($q) use ($request){

			if(isset($request ->office_id))
				$q ->where('users.office_id', $request ->office_id)  ; 
			if(isset($request ->department_id))
				$q ->where('users.department_id', $request ->department_id)  ; 

		})->get();
		
		$data = [] ;
		foreach($employees as $employeeObject){

			if(!in_array($employeeObject ->id, $suspended))
				array_push($data, User::getUserDataDetails($employeeObject ->id)) ;
		}

		return response($data) ; 
				
	}

	public function get(Requset $request){

			if(!empty($request ->id))
				return $this ->failure('Missing parameter') ; 

			return response(User::getUserDataDetails($request ->id)) ; 		

	}

}
