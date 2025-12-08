<?php

namespace App\Http\Controllers\Front\Assessees;

use App\Model\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
//use App\Http\Controllers\Controller;
use Illuminate\Routing\Controller as BaseController;
use Auth;
use Illuminate\Support\Facades\Input;
use Validator;
use Cookie;
use Illuminate\Support\Facades\DB;
use App\Models\Client\{
    Assessee,ClientCodeMaster
};
use Carbon\Carbon;


class AssesseesController extends BaseController {

    public function __construct() {
		$this->middleware('auth:web');
    }

	public function index()   {
		if (Auth::user()->uStatus != '1' || Auth::user()->role_name != 'admin') {
			return redirect()->route('dashboard')->with('ERROR', 'You do not have required Privileges.');
		} else {
			$params = array();
			$params['title'] = "ITAAPP - Clients List";
			$params['assesseesRecords'] = $this->assesseeslist();
			$params['assesseegroupRecords'] = $this->assesseegrouplist();
			$params['assesseetypeRecords'] = $this->assesseetypelist();			
			return view('assessees.index',$params);			
		}

	}
	
	public function assesseeslist () {
		
		$assesseeslist = DB::table('assessees')
			->select([
				'assessees.assessee_id',
				'assessees.assessee_name',
				'assessees.assessee_pan',
				'assessees.assessee_group_code',
				'assessees.mobile_no',
				'assessees.email_id',
				'assessees.reference',
				'assessees.category',
				'assessees.active_inact_status',
				'group_master.group_name as gn',
				'client_id',
				'dob',
				'assessee_type',
				'assessee_type_map.assessee_type_desc as assessee_type_desc',
				'communication.whatsapp_num as wa',
			])
			->join('group_master', 'assessees.assessee_group_code', '=', 'group_master.group_code')
			->join('assessee_type_map', 'assessees.assessee_type', '=', 'assessee_type_map.assessee_type_code')
			->leftJoin('communication', 'assessees.assessee_id', '=', 'communication.assessee_id')
			->get();
			
		return $assesseeslist;
	}
	
	public function assesseegrouplist () {
		
		$assesseegrouplist = DB::table('group_master')->where('is_activated', 1)->get();		
		
		return $assesseegrouplist;
		
	}
	
	public function assesseetypelist () {
		
		$assesseetypelist = DB::table('assessee_type_map')->get();		
		
		return $assesseetypelist;
		
	}	
	
	public function get_pan_check (Request $request) {
		$pan = $request->pan_no;
		$panDt = DB::table('assessees')->where('assessee_pan', $pan)->first();	
		if ($panDt) {
			return response()->json([
				'success' => false,
				'data' => [
					'assessee_id'        => $panDt->assessee_id,
					'client_id'      => $panDt->client_id,
					'assessee_name' => $panDt->assessee_name,
					'assessee_pan'     => $panDt->assessee_pan
				]
			]);
		} else {
			return response()->json(['success'=>true]);
		}
	}
	
	public function add_assessee (Request $request) {
        // map inputs
        $assesseeGroupCodes = $request->input('assessee_group_code', '');
        $data = [
            'assessee_name'      => $request->input('assessee_name'),
            'reference'          => $request->input('reference'),
            'assessee_pan'       => $request->input('assessee_pan'),
            'assessee_group_code'=> strlen($assesseeGroupCodes) ? substr($assesseeGroupCodes, 0, 4) : null,
            'assessee_type'      => $request->input('assessee_type'),
            'dob'                => $request->input('dob') ? Carbon::parse($request->input('dob'))->toDateString() : null,
            'mobile_no'          => $request->input('mobile_no'),
            'email_id'           => $request->input('email_id'),
            // store create date in ISO format (adjust if you need the old d/m/yy format)
            'assesse_create_date'=> Carbon::now()->format('d/m/y'),
            'rel_ship_mngr'      => $request->input('rel_ship_mngr'),
            'category'           => $request->input('category'),
        ];
		
		$assessee = Assessee::create($data);
		
		if (! $assessee) {
			return redirect()->route('assessees.index')->with('ERR', 'Something wrong.');
		}
		
		$assesseeId = $assessee->assessee_id;
		
		$cliMaster = ClientCodeMaster::orderBy('id', 'desc')->first();

		$idCliMaster   = $cliMaster->id;
		$prefix        = $cliMaster->prefix;
		$autoIncrement = $cliMaster->auto_increment;
		$isActive      = $cliMaster->is_active;

		// build client id
		$clientId = $prefix . $autoIncrement;

		// increment (pad to 4 digits like your CI code)
		$nextInc = str_pad($autoIncrement + 1, 4, '0', STR_PAD_LEFT);

		// update cli master row
		$cliMaster->auto_increment = $nextInc;
		if (! $isActive) {
			$cliMaster->is_active = 1;
		}
		$cliMaster->save();		
		
		$assessee->client_id = $clientId;
		$assessee->save();	

		return redirect()->route('assessees.index')->with('SUCC', 'Assessee created successfully.');
	}
}