<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Suspend extends Model
{
    //
     protected $table ="suspension";

    public function employee(){
        
        return $this->belongsTo('App\User', 'user_id', 'id');

    }
}
