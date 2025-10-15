<?php

namespace App\Http\Controllers\ApiControllers;

use App\Managers_employee ; 
use Illuminate\Http\Request;
use App\User ; 
use App\Suspend ; 
use DB ; 
use App\Http\Controllers\Controller ; 
use Carbon ; 


class PenaltiesController extends Controller
{
	protected $logged_user; 

		public function __construct()
	{
        $this->middleware(function ($request, $next) {
            $this->logged_user = auth()->guard('api') ->user();
            return $next($request);
        });
	}





	public function report(Request $request)
	{
		

		if(empty($request ->year) || !isset($request ->month))
		{
			return response([
				'status' => 'error',
				'msg' => 'Missing parameters'
			], 400) ; 

		}

		$year =$request ->year ; 
		$month = $request ->month ; 


    	return response($this ->logged_user ->getPenalties($month, $year)
			->join('users', 'penalties.emp_id', 'users.id')
    		->get([
    		'emp_id',
    		'users.name',
            'date', 
            'quantity', 
            'deducted_from', 
            'penalty_reason', 

        ])) ; 	


	}

	public function childrenPenalties(Request $request)
	{

		if(empty($request ->year) || !isset($request -> month))
		{
			return response([
				'status' => 'error',
				'msg' => 'Missing parameters'
			], 400) ; 

		}


		$year =$request ->year ; 
		$month = $request ->month ; 

		$suspended = Suspend::where('start_date', '<=', date('Y-m-d H:i:s', time()))
		->where('admin_show', 1)
		->where(function($q){
            $q ->where('end_date', null)
            ->orWhere('end_date', '>=', date('Y-m-d H:i:s', time())) ; 
        }) ->get() ->pluck('user_id')->toArray() ; 


    	if ($request->has('user_id')) {

    		return response(User::find($request->user_id)->getPenalties($month, $year)
			->join('users', 'penalties.emp_id', 'users.id')
    		->get([
    		'penalties.id',
    		'emp_id',
    		'users.name',
            'date', 
            'quantity', 
            'deducted_from', 
            'penalty_reason', 

        ])) ; 	
    	}

    		
    		if(in_array($this ->logged_user ->getRole ->name , ['Manager', 'HR', 'Owner']))

	 

			return User::getChildrenPenalties($this ->logged_user ->id, $month, $year)
            ->where('penalties.emp_id', '!=', $this ->logged_user ->id)
			->whereNotIn('penalties.emp_id', $suspended)
			->where(function($q) use ($request){
				if(isset($request ->office_id))
					$q ->where('users.office_id', $request ->office_id)  ; 
				if(isset($request ->department_id))
					$q ->where('users.department_id', $request ->department_id)  ; 

			})

			->get([
			'penalties.id',
			'emp_id',
			'name',
			'date', 
            'quantity', 
            'deducted_from', 
            'penalty_reason', 
			]);

			else 
				return response([
					'status' => 'error',
					'msg' => 'Unauthenticated'
				], 401) ;
		


		


	}


}
