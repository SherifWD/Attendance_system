<?php

namespace App\Http\Controllers;


use Carbon\Carbon;

class privacy_policyController extends Controller
{
    public function index() {
        return view('privacy_policy.base');
    }

}