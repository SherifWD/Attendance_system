<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Location;
use App\Office;
use Auth;
use App\User;
use App\EmployeeWorkdayLocation ; 


class LocationsController extends Controller
{
    //

    public function __construct(){
        $this->middleware(function ($request, $next) {
            $this->logged_user = auth() ->user();
            return $next($request);
        });
        
	}
    public function index() {
        if($this->logged_user->office_id !=0){
            $locations = Location::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)->get();
        }else{
            $locations = Location::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->get();
        }

        $data = [];
        $data['partialView'] = 'locations.list';
        $data['locations'] = $locations;
        
        return view('locations.base', $data);
    }

	public function init(){
		$location = new Location();
		$location->save();
		return redirect('/admin/locations/'.$location->id.'/edit');

	}


	public function edit($id){
		$location =  Location::find($id);
		$location->save();
		$data = [];

		$offices = Office::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->orderBy('name')->get();
		$data['offices'] = $offices;
		$data['location'] = $location;
		$data['partialView'] = 'locations.form';
		return view('locations.base', $data);
	}

	public function save(Request $request){
		$data = $request->input();
		$location = Location::find($data['id']);
		$location->name = $data['name'];
		$location->company_id = $data['company_id'];
		$location->office_id = $data['office_id'];
		$location ->address = $data ['address'] ; 
		$location ->lng = $data ['lng'] ;
		$location ->lat = $data ['lat'] ; 
		$location ->max_distance = $data ['max_distance'] ; 
		$location->admin_show = 1;
		if($location->save()){
			$data = [];
			$data['status'] = 'success';
			$data['page'] = '/admin/locations';
			$data['msg'] = "Saved Successfully";
			return response()->json(
				$data
			);  
		}else{
			$data = [];
			$data['status'] = 'error';
			$data['page'] = 'none';
			$data['msg'] = "There was an error";
			return response()->json(
				$data
			);  

		}

	}

	public function delete($id){
		$count = EmployeeWorkdayLocation::where('location_id',$id)->count();
		if($count ==0){
			$delete = Location::find($id)->delete();
		}else{
			return response() ->json([
				'status' => 'error', 
				'message' => 'Sorry, This location already assigned to an employee'
			], 404);
		}
	}

	public function ajax_save(Request $request){

		$location = new Location ; 
		$location ->office_id = $request ->office_id ; 
		$location ->company_id = $request ->company_id ;
		$location ->name = $request ->name ; 
		$location ->address = $request ->address ; 
		$location ->lng  = $request ->lng ; 
		$location ->lat = $request ->lat ; 
		$location ->max_distance = $request ->max_distance ; 
		$location ->is_office  = 1 ; 
		$location ->admin_show = 1 ; 
		if($location ->save())
		{
			$data ['id'] = $location ->id ; 
			$data ['name'] = $location ->name ; 
			return response(['status' => 'success', 'msg' => 'Location saved successfully!', 'data' => $data]) ; 
		}

		return response(['status' => 'error', 'msg' => 'Sorry']) ; 
	}
}
