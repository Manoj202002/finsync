<?php

namespace App\Http\Controllers\Front;

use App\Model\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Support\Facades\Input;
use Validator;
use Cookie;

class DesignController extends Controller {


	
	public function index()   {

        return view('design.super_master.index');
	}
	
}