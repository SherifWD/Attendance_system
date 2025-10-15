<?php

namespace App\Http\Controllers\ApiControllers;

use Illuminate\Http\Request;
use App\User ; 
use App\Penalty ; 
use App\Suspend ; 
use App\Http\Controllers\Controller ; 
use App\Http\Helpers\Helpers ; 
use App\Sign_in_out ; 
use App\Managers_employee ; 
use App\Traits\ApiStatusCodeHandler ; 
use App\Jobs\SendPushNotification ; 
use App\Office ; 
use App\Token ; 

class CommonController extends Controller
{
	use ApiStatusCodeHandler ; 
    
	protected $logged_user ; 

	public function __construct()
	{
		$this->middleware(function ($request, $next) {
			$this->logged_user = auth()->user();

            if($this ->logged_user ->getRole ->name != "Owner")
            {

            $this->normal_profile =$this->logged_user->getProfile; 
            date_default_timezone_set($this->logged_user->getOffice->time_zone);

            }


			return $next($request);
		});

	}

	public function getEmployees(Request $request)
	{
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
            $employees = User::where('id', '!=', $this ->logged_user ->id)->where('admin_show',1)->where('company_id',$this->logged_user->company_id)->get();
        }


        $data = [] ;
        foreach($employees as $employeeObject){

        	if(!in_array($employeeObject ->id, $suspended))
	        array_push($data, User::getUserDataDetails($employeeObject ->id)) ;
        }

        return response($data) ; 
     
			
	}

	public function getDataDetails(Request $request)
	{
		if(!$request->has('user_id'))
			return response(User::getUserDataDetails($this ->logged_user->id)) ; 
		else 
			return response($this->logged_user->getUserDataDetails($request ->user_id)) ; 		
	}
	

	public function uploadProfileImg(Request $request)
	{	
		if(!$request ->img_extension || !$request ->img_base64){
			return $this ->failure('Missing parameters') ; 
		}
		// dd($request ->file())  ;
		// $img_file_name = 'user_'.$this ->logged_user ->id .'_'.time().'.'.$request->file->extension();
		$img_extension = $request ->img_extension  ; 
		// $img_extension = 'png'  ; 
		$img_file_name = 'user_'.$this ->logged_user ->id .'_'.time(). '.'.$img_extension;

		$image = base64_decode($request ->img_base64);
		
		if(file_put_contents(public_path('uploads').'/'.$img_file_name , $image)){
					// Image::make(file_get_contents($request->base64_image))->save(public_path('uploads').$img_file_name);     
		$this ->logged_user ->img_path = $img_file_name ; 
		$this ->logged_user ->save() ;


		// $request->file->move(public_path('uploads'), $img_file_name); 
		// dd(['img' => 'uploads\\'.$img_file_name]) ; 
		return response([
			'status' => 'success',
			'img' => $_SERVER['HTTP_HOST']."/uploads/".$img_file_name

		]) ; 

		return $this ->failure('Something wrong happened') ; 
	} 

	return $this ->failure('Something wrong happened') ; 

	}
	public function show(){
		// dd(auth() ->user()) ;
		return view('test.upload') ; 
	}

	public function getOfficeTime()
	{
            date_default_timezone_set($this->logged_user->getOffice->time_zone);
            $this->date = date("Y-m-d");
            $this->dateTime = date("Y-m-d H:i:s");

            $timstamp = time() ; 
            $time_zone = $this->logged_user->getOffice->time_zone ; 

            return response([
            	'status' => 'success', 
            	'datetime' => $this ->dateTime, 
            	'timestamp' => $timstamp,
            	'time_zone' => $time_zone
            ]) ; 
	}

	public function uploadCompanyLogo(Request $request)
	{

		if(!$request ->img_extension || !$request ->img_base64){
			return $this ->failure('Missing parameters') ; 
		}
		$img_extension = $request ->img_extension  ; 
		$company_id = $this ->logged_user ->getCompany ->id ; 
		$img_file_name = 'company_'. $company_id .'_'.time(). '.'.$img_extension;

		$image = base64_decode($request ->img_base64);
		
		if(file_put_contents(public_path('uploads').'/'.$img_file_name , $image)){
			$company = Company::find($company_id) ; 
			$company ->img_path = $img_file_name ; 
			$company ->save() ; 
		// $this ->logged_user ->img_path = $img_file_name ; 
		// $this ->logged_user ->save() ;


		return response([
			'status' => 'success',
			'img' => $_SERVER['HTTP_HOST']."/uploads/".$img_file_name

		]) ; 

		return $this ->failure('Something wrong happened') ; 
	} 

	return $this ->failure('Something wrong happened') ; 

	}


	public function getCompanyLogo(Request $request)
	{
		return response([
			'status' => 'success',
			'img_company' => empty($this ->logged_user ->getCompany ->img_path) ? '' : $_SERVER['HTTP_HOST'].'/uploads/'. $this ->logged_user ->getCompany ->img_path
		]) ; 

	}

	public function getEmployeesNames(Request $request)
	{		
		$suspended = Suspend::where('start_date', '<=', date('Y-m-d H:i:s', time()))
		->where('admin_show', 1)
		->where(function($q){
		$q ->where('end_date', null)
		->orWhere('end_date', '>=', date('Y-m-d H:i:s', time())) ; 
		}) ->get() ->pluck('user_id')->toArray() ; 


        // Non business partner
        if($this->logged_user->office_id !=0){
            $employees = User::where('id', '!=', $this ->logged_user ->id)-> where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id);

            if($this->logged_user->getRole ->name == 'Manager'){

                $employees_copied_manager=Managers_employee::where("manager_id",$this->logged_user->id)->pluck("employee_id");

                $employees = User::where('id', '!=', $this ->logged_user ->id)->where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)
                     ->whereIn('id',$employees_copied_manager)->orWhere('manager_id',$this->logged_user->id);
            }
        }
        // business partner
        else{
            $employees = User::where('id', '!=', $this ->logged_user ->id)->where('admin_show',1)->where('company_id',$this->logged_user->company_id);
        }



		
		$employees = $employees ->get(['id', 'name'])->toArray() ; 

        return response($employees) ; 
     

	}

	public function removeProfileImg()
	{
		$this ->logged_user ->img_path = "" ; 
		$this ->logged_user ->save() ; 

		return $this ->success('Done') ; 
	}

	public function remove_device_token(Request $request)
	{
 
 		$token  = Token::where('emp_id', $this ->logged_user ->id) ->where('device_token', $request ->device_token) ->first()  ; 
		if(!empty($token)){
			$token ->delete()  ; 
		}

		return $this ->success('Done') ; 
	}

	public function dd() {
		dd(Token::all() ->toArray()) ;
	}


	public function updateNotificationsSettings(){

	}
}
