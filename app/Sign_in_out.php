<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sign_in_out extends Model
{
    protected $table ="sign_in";

    public function getEmployee(){
    	return $this->belongsTo('App\User','emp_id','id');
    }

    public function creator(){
    	return $this->belongsTo('App\User','user_id','id');
    }

    public  static function searchFiltration($query, $request)
    {   

    	  if ($request->has('employee') && $request ->employee != null ) {
                  $query->whereHas('getEmployee', function ($q) use ($request){
                    $q->where('users.name',  'like', '%' . $request->input('employee') . '%');
                });
            }
    	  if ($request->has('status') && $request ->status != null ) {
            
      		    $query->where('sign_in.status',  'like', '%' . $request->input('status') . '%');
    }
    		if ($request->has('date_from') && $request ->date_from != null ) {
                $query->whereDate("date", '>=', date('Y-m-d',strtotime($request->input('date_from'))));
            }
            if ($request->has('date_to') && $request ->date_to != null ) {
                $query->whereDate("date", '<=', date('Y-m-d',strtotime($request->input('date_to'))));
            }
            if ($request->has('from_home') && $request ->from_home != null ) {
                $query->where('sign_in.from_home', $request->input('from_home'));
            }


    }

    public static function customSorting($query, $request)
    {

    }

    
}
