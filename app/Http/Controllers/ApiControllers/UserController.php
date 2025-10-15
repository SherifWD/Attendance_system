<?php

namespace App\Http\Controllers\ApiControllers;

use Illuminate\Http\Request;
use App\User ;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class UserController extends Controller
{

	protected $logged_user ; 

	public function __construct(Request $request)
	{
		$this->middleware(function ($request, $next) {
            $this->logged_user = auth() ->user();
            return $next($request);
        });
	}
	/**
	 *  Return user's profile details .
	 * 	
	 * 	-Name
	 * 	-Position
	 * 	-Role
	 * 	-Company
	 * 	-Office
	 *
	 **/
	public function userDataDetails(Request $request)
	{
		if(!$request->has('user_id'))
			return response(User::getUserDataDetails($this ->logged_user->id)) ; 
		else 
			return response($this->logged_user->getUserDataDetails($request ->user_id)) ; 

	}


	/**
	 * Return user's signing in and signing out history .
	 * 
	 **/
	public function userHistory()
	{

		return response($this->logged_user->userSignInOutHistory());
	}

	public function allEmployees()
    {

        // Non business partner
        if($this->logged_user->office_id !=0){
            $employees = User::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)->get();

            if($this->logged_user->role_id == 3){

                $employees_copied_manager=Managers_employee::where("manager_id",$this->logged_user->id)->pluck("employee_id");


                $employees = User::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)
                     ->whereIn('id',$employees_copied_manager)->orWhere('manager_id',$this->logged_user->id)->get();
            }
        }
        // business partner
        else{
            $employees = User::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->get();
        }

        $data = [] ;
        foreach($employees as $employeeObject){

			$employee = [] ;
	        $employee ['name'] = $employeeObject->name ;
	        $employee ['company'] = $employeeObject->getCompany->name ;
	        $employee ['office'] = $employeeObject->getOffice->name ; 
	        $employee ['role'] = $employeeObject->getRole->name ;
	        $employee ['position'] = $employeeObject->getPosition->name ;
	        $employee ['department'] = $employeeObject->getDepartment->name ; 
	        $employee ['email'] = $employeeObject->email ; 
	        $employee ['phone'] = $employeeObject->phone ;
	        $employee ['working_status'] = $employeeObject ->getWorkingStatus() ; 
	        $employee ['img_profile'] = '' ;
	     /*   $employee ['requests'] = $employeeObject ->getRequests()
	        ->get([
	         'requests.type',
	         'requests.status', 
	         'requests.time_from', 
	         'requests.time_to', 
	         'requests.req_day', 
	         'taken' ,
	         'users.name'
	     ])->map(function($record){

            if($record ->status == 2 && $record ->taken == 0)
                $record ->status = 'pending' ;
            else if ($record ->status == 1 && $record ->taken == 0)
                $record ->status = 'accepted' ; 
            else if ($record ->status == 0 && $record ->taken == 0)
                $record ->status = 'rejected' ; 
            else 
                $record ->status = 'completed' ; 

            return $record ;

        }) ;;
*/

/*	        $employee ['sign_ins'] = $employeeObject ->userSignInOutHistory()->get([
                'date', 
                'sign_in_time', 
                'sign_out_time', 
                'status', 
                'from_home'
            ]);
	        $employee ['penalties'] = $employeeObject ->userPenaltiesHistory()->get([
            'date', 
            'quantity', 
            'deducted_from', 
            'penalty_reason', 
        ]);
*/

	        array_push($data, $employee) ;
        }

        return response($data) ; 
        
    
    }	


}
