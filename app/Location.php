<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Office ; 

class Location extends Model
{
    //

	protected $table  = 'locations' ; 

    public function getOffice(){
    	return $this ->belongsTo(Office::class, 'office_id') ; 
    }
}
