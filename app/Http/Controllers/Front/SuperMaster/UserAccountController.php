<?php

namespace App\Http\Controllers\Front\SuperMaster;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
//use App\Http\Controllers\Controller;
use Illuminate\Routing\Controller as BaseController;
use Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Validator;
use Cookie;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Client\GroupMaster;
use Carbon\Carbon;


class UserAccountController extends BaseController {

    public function __construct() {
		$this->middleware('auth:web');
		$this->middleware(function ($request, $next) {
			$user = Auth::user();
			if (!$user || $user->uStatus != '1' || $user->role_name != 'admin') {
				return redirect()->route('dashboard')->with('ERROR', 'You do not have required Privileges.'); 
			}
			return $next($request);
		});		
    }
	
	public function index()   {
		if (Auth::user()->uStatus != '1' || Auth::user()->role_name != 'admin') {
			return redirect()->route('dashboard'); /*Need to Redirect to Restricted page*/
		} else {		
			$params = array();
			$params['title'] = "ITAAPP - User Accounts";
			$params['user_accounts_list'] = User::select('id', 'name', 'email', 'role_name', 'assessee_group', 'user_role')
											->where('assessee_group', '!=', '')->orderBy('id', 'desc')->get();
			$params['assesseegroupRecords'] = GroupMaster::where('is_activated', 1)->get();
			return view('super_master.user_account.index',$params);
		}
	}	
	

    public function add_user_acc(Request $request)  {
		if (Auth::user()->uStatus != '1' || Auth::user()->role_name != 'admin') {
			return redirect()->route('dashboard'); /*Need to Redirect to Restricted page*/
		} else {	
			// CI-style request fetching
			$assessee_group = $request->input('assessee_group');
			$email          = $request->input('email');
			$password       = $request->input('password');

			// ---- get_group_name (CI equivalent) ----
			$groupName = DB::table('group_master')->where('group_code', $assessee_group)->value('group_name');
			
			if (!$groupName) {
				return redirect()->route('user_account.index')->with('ERROR', 'Invalid Assessee Group');
			}

			// ---- checkgroupemail (CI equivalent) ----
			$emailExists = DB::table('users')->where('email', $email)->exists();

			if ($emailExists) {
				return redirect()->route('user_account.index')->with('ERROR', 'This email: ' . $email . ' is already exists');
			}			
			
			// Prepare user data
			$data = [
				'name'      => $groupName,
				'email'          => $email,
				'role_id'        => 4,
				'role_name'      => 'assessee',
				'user_role'      => 'assessee',
				'password'       => Hash::make($password),
				'assessee_group' => $assessee_group
			];

			// ---- addnewuser (CI equivalent) ----
			$inserted = DB::table('users')->insert($data);

			if ($inserted) {
				return redirect()->route('user_account.index')->with('SUCC', 'Account created successfully.');
			} else {
				return redirect()->route('user_account.index')->with('ERROR', 'Something wrong');
			}			
		}
    }	
	
	public function get_user_acc_id ($id) {
		
		$user = User::find($id);

		if (!$user) {
			return response()->json(['success' => false, 'message' => 'User not found'], 404);
		}

		return response()->json([
			'success' => true,
			'data' => [
				'id'        => $user->id,
				'name'      => $user->name,
				'email' 	=> $user->email
			]
		]);
		
	}
	
	public function edit_user_acc(Request $request)  {
		
		if (Auth::user()->uStatus != '1' || Auth::user()->role_name != 'admin') {
			return redirect()->route('dashboard'); /*Need to Redirect to Restricted page*/
		}

		// Fetch user by id
		$user = User::where('id', $request->id)->first();

		if (! $user) {
			return redirect()->back()->with('ERROR', 'User not found');
		}	
		
		// ---- checkgroupemail (CI equivalent) ----
		$emailExists = DB::table('users')->where('id', '!=', $request->id)->where('email', $request->email)->exists();

		if ($emailExists) {
			return redirect()->back()->with('ERROR', 'This email: ' . $request->email . ' is already exists');
		}		
		
		// Update fields
		$user->email = $request->email;

		// Update password only if provided
		if ($request->password !== null && $request->password !== '') {
			$user->password = Hash::make($request->password);
		}

		// Save changes
		if ($user->save()) {
			return redirect()->route('user_account.index')->with('SUCC', 'Account updated successfully.');
		} else {
			return redirect->route('user_account.index')->with('ERROR', 'Something went wrong');
		}		
	}
	
	public function delete_user_acc($id)	{
		try {
			$item = User::find($id);

			if (!$item) {
				return redirect()->back()->with('ERROR', 'Record not found.');
			}

			$item->delete();

			return redirect()->back()->with('SUCC', 'User deleted successfully.');

		} catch (\Exception $e) {
			return redirect()->back()->with('ERROR', 'Error deleting record.');
		}
	}	
}