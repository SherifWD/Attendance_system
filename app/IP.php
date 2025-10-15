<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth ; 

class IP extends Model
{
    //
    protected $table = "office_ips" ; 

    public $timestamps = false ; 
    public function scopeFilter($query){
    	return $query ->where('office_id', auth () ->user () ->getOffice ->id) ; 
    }
}
