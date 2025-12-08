<?php

namespace App\Http\Controllers\Front;

use App\Model\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
//use App\Http\Controllers\Controller;
use Illuminate\Routing\Controller as BaseController;
use Auth;
use Illuminate\Support\Facades\Input;
use Validator;
use Cookie;

class LoginController extends BaseController
{
    public function __construct() {
		$this->middleware('guest', ['except' => ['logout']]);
    }
	
    public function showLoginForm() {
		if(!Auth::guard('web')->check()){
			return view('login');
		} else {
			return redirect()->route('dashboard');
		}		
    }	
	
    public function loginProcess(Request $request)   {			
		if (Auth::guard('web')->attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
 			if ($request->remember != '') { 
				Cookie::queue('site_admin_email', $request->email, 45000);
				Cookie::queue('site_admin_pass', $request->password, 45000);				
			}			
			return redirect()->route('dashboard');		
		} else {			
			return redirect()->route('login')->with('ERROR', 'Credentials Doesn\'t Match !');		
		}	
	}	
	
    public function logout()   {
        Auth::guard('web')->logout();
        return redirect()->route('login');
    }	
}