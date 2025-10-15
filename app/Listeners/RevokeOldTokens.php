<?php

namespace App\Listeners;

// use App\Events\Laravel\Passport\Events\AccessTokenCreated;
use Laravel\Passport\Events\AccessTokenCreated;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Token ; 

class RevokeOldTokens
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  AccessTokenCreated  $event
     * @return void
     */
    public function handle(AccessTokenCreated $event)
    {
        //
        // dd(request() ->input()) ;
        // dd($event) ;


            Token::create([
                'emp_id' => $event ->userId, 
                'device_token' => request() ->device_token, 
                'device_type' => request() ->device_type 
            ]) ; 

    }
}
