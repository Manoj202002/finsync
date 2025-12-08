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
use App\Models\SuperMaster\UdinTrkrEntity;
use Carbon\Carbon;


class UdinController extends BaseController {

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
			$params['title'] = "ITAAPP - Partner and Document type";
			$params['partner_master_list'] = UdinTrkrEntity::partnerMasterList();
			$params['doc_type_master_list'] = UdinTrkrEntity::docTypeMasterList();
			return view('super_master.udin.index',$params);
		}
	}	
	

    public function add_partner(Request $request)  {
		if (Auth::user()->uStatus != '1' || Auth::user()->role_name != 'admin') {
			return redirect()->route('dashboard'); /*Need to Redirect to Restricted page*/
		} else {	
			// No validation
			$name = $request->input('name');

			// Insert record
			$insert = UdinTrkrEntity::create([
				'name'   => $name,
				'entity' => 'partner_name'
			]);

			if ($insert) {
				return redirect('/super_master/partner_doc_type_master')->with('SUCC', 'Added successfully.');
			}

			return redirect('/super_master/partner_doc_type_master')->with('ERROR', 'Something wrong.');			
		}
    }	
	
	public function get_partner_by_id ($id) {
		
		$partner = UdinTrkrEntity::find($id);

		if (!$partner) {
			return response()->json(['success' => false, 'message' => 'Partner not found'], 404);
		}

		return response()->json([
			'success' => true,
			'data' => [
				'id'        => $partner->id,
				'name'      => $partner->name,
				'entity' 	=> $partner->entity,
				'is_active' => $partner->is_active
			]
		]);
		
	}
	
	public function edit_partner(Request $request)  {
		
		if (Auth::user()->uStatus != '1' || Auth::user()->role_name != 'admin') {
			return redirect()->route('dashboard'); /*Need to Redirect to Restricted page*/
		}

		// Fetch user by id
		$partner = UdinTrkrEntity::where('id', $request->id)->first();

		if (! $partner) {
			return redirect()->back()->with('ERROR', 'Partner not found');
		}	
		
	
		// Update fields
		$partner->name = $request->name;
		$partner->is_active = $request->partner_is_active;
		$partner->entity = 'partner_name';

		// Save changes
		if ($partner->save()) {
			return redirect('/super_master/partner_doc_type_master')->with('SUCC', 'Updated successfully.');
		} else {
			return redirect('/super_master/partner_doc_type_master')->with('ERROR', 'Something went wrong');
		}		
	}
	
	public function delete_parner($id)	{
		if (Auth::user()->uStatus != '1' || Auth::user()->role_name != 'admin') {
			return redirect()->route('dashboard'); /*Need to Redirect to Restricted page*/
		}		
		try {
			$item = UdinTrkrEntity::find($id);

			if (!$item) {
				return redirect()->back()->with('ERROR', 'Record not found.');
			}

			$item->delete();

			return redirect()->back()->with('SUCC', 'Partner deleted successfully.');

		} catch (\Exception $e) {
			return redirect()->back()->with('ERROR', 'Error deleting record.');
		}
	}	
	
    public function add_doc(Request $request)  {
		if (Auth::user()->uStatus != '1' || Auth::user()->role_name != 'admin') {
			return redirect()->route('dashboard'); /*Need to Redirect to Restricted page*/
		} else {	
			// No validation
			$name = $request->input('name');

			// Insert record
			$insert = UdinTrkrEntity::create([
				'name'   => $name,
				'entity' => 'doc_type'
			]);

			if ($insert) {
				return redirect('/super_master/partner_doc_type_master')->with('SUCC', 'Added successfully.');
			}

			return redirect('/super_master/partner_doc_type_master')->with('ERROR', 'Something wrong.');			
		}
    }	
	
	public function edit_doc(Request $request)  {
		
		if (Auth::user()->uStatus != '1' || Auth::user()->role_name != 'admin') {
			return redirect()->route('dashboard'); /*Need to Redirect to Restricted page*/
		}

		// Fetch user by id
		$partner = UdinTrkrEntity::where('id', $request->id)->first();

		if (! $partner) {
			return redirect()->back()->with('ERROR', 'Partner not found');
		}	
		
	
		// Update fields
		$partner->name = $request->name;
		$partner->is_active = $request->doc_is_active;
		$partner->entity = 'doc_type';

		// Save changes
		if ($partner->save()) {
			return redirect('/super_master/partner_doc_type_master')->with('SUCC', 'Updated successfully.');
		} else {
			return redirect('/super_master/partner_doc_type_master')->with('ERROR', 'Something went wrong');
		}		
	}
	
	public function delete_doc($id)	{
		if (Auth::user()->uStatus != '1' || Auth::user()->role_name != 'admin') {
			return redirect()->route('dashboard'); /*Need to Redirect to Restricted page*/
		}		
		try {
			$item = UdinTrkrEntity::find($id);

			if (!$item) {
				return redirect()->back()->with('ERROR', 'Record not found.');
			}

			$item->delete();

			return redirect()->back()->with('SUCC', 'Partner deleted successfully.');

		} catch (\Exception $e) {
			return redirect()->back()->with('ERROR', 'Error deleting record.');
		}
	}	
}