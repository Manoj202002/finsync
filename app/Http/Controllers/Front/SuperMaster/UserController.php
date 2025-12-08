<?php

namespace App\Http\Controllers\Front\SuperMaster;

use Illuminate\Routing\Controller as BaseController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
//use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Support\Facades\Input;
use Validator;
use Cookie;

class UserController extends BaseController {

    public function __construct() {
		$this->middleware('auth:web');
    }
	
	public function index()   {
		if(Auth::guard('web')->check()){
			$params = array();
			$params['users'] = User::get();
			return view('super_master.users',$params);
		} else {
			return redirect()->route('login');
		}
	}
	
	public function indexOriginal()   {
		if(Auth::guard('web')->check()){
			$params = array();
			$params['users'] = User::get();
			return view('super_master.users_originals',$params);
		} else {
			return redirect()->route('login');
		}
	}	
	
	public function addProcess(Request $request)    {
        $rules = ['email'   => 'required|email|unique:users'];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
          return response()->json(['success'=>false,'error'=>'Email Already Exists']);
        }
		$user = new User;
		$input = $request->all();
		$input['role_name'] = 'admin';
		$input['password'] = Hash::make($request->password);
		$user->fill($input)->save();
		if ($user) {
			/*Mail::send('email.registerSuccess', ['user' => $user], function($message) use($user){
				$message->to($user->email);
				$message->subject('Successfully Registered for the Training Program with IDTR!');
			});*/			
			return response()->json(['success'=>true]);
		} else {
			return response()->json(['success'=>false,'error'=>'Registration not successfully done, Please try again']);
		}
	}	
	

	public function getUser($id){
		
		$user = User::find($id);

		if (!$user) {
			return response()->json(['success' => false, 'message' => 'User not found'], 404);
		}

		return response()->json([
			'success' => true,
			'data' => [
				'id'        => $user->id,
				'name'      => $user->name,
				'role_name' => $user->role_name,
				'email'     => $user->email,
				'uStatus' => $user->uStatus
			]
		]);
	}	
	
	public function updateProcess(Request $request)    {
        $rules = ['email'     => 'required|email|max:255|unique:users,email,' . $request->id];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
          return response()->json(['success'=>false,'error'=>'Email Already Exists']);
        }		
		$user = User::findOrFail($request->id);
		$user->name      = $request->name;
		$user->user_role = $request->user_role;   // adjust if you store role differently
		$user->email     = $request->email;
		$user->uStatus = (int)$request->uStatus;

		if ($request->filled('password')) {
			$user->password = Hash::make($request->password);
		}

		$user->save();

		return response()->json(['success' => true]);		
	}
}