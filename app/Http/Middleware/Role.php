<?php

namespace App\Http\Middleware;

use Closure;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next ,...$roles)
    {
        $logged_user = auth()->guard('api')->user();
        

        if($logged_user ->hasRole($roles)) 
            return $next($request);
        else 
            return response([
                'status' => 'error',  
                'message' => 'Unauthorized'
            ], 401) ; 
    }
}
