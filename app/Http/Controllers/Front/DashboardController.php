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

class DashboardController extends BaseController {

    public function __construct() {
		$this->middleware('auth:web');
    }
	
	public function index()   {
		$params = array();
		
		/*$role   = Auth::user()->role_name;

		if (in_array($role, ['admin', 'executive'])) {
			$params['list_update_records'] = $this->listUpRecrds();
			return view('dashboard', $data);
		} elseif ($role === 'assessee') {
			$assessee_group_code = Auth::user()->assessee_group;
			$params['assessee_group_members'] = $this->assesseeGroupMembers($assessee_group_code);
			return view('dashboard_assessee', $params);
		}*/
		return view('dashboard',$params);
	}
	
	public function super_master()   {
		$params = array();
		if (Auth::user()->role_name != 'admin') {
			return redirect()->redirect('dashboard')->with('ERROR','Access Denied');
		}
		return view('super_master.dashboard',$params);
	}	
	
    public function listUpRecrds()    {
        return DB::table('update_sup_info')->select('*')->get();
    }	
	
	public function assesseeGroupMembers($assessee_group_code)   {
        return DB::table('assessees')
            ->select(
                'assessees.assessee_id',
                'assessees.assessee_name',
                'assessees.assessee_pan',
                'assessees.assessee_group_code',
                'assessees.mobile_no',
                'assessees.email_id',
                'assessees.reference',
                'group_master.group_name as gn',
                'assessees.client_id',
                'assessees.dob',
                'assessees.assessee_type',
                'assessee_type_map.assessee_type_desc as assessee_type_desc'
            )
            ->join('group_master', 'assessees.assessee_group_code', '=', 'group_master.group_code')
            ->join('assessee_type_map', 'assessees.assessee_type', '=', 'assessee_type_map.assessee_type_code')
            ->where('assessees.assessee_group_code', $assessee_group_code)
            ->get();
    }	
}