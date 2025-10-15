<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Department ;

class Office extends Model
{
    public function getCompany(){
        
        return $this->belongsTo('App\Company', 'company_id', 'id');

    }

    public function departments(){
    	return $this ->hasMany(Department::class) ; 
    }
}
