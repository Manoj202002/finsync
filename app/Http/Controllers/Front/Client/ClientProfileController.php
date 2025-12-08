<?php
namespace App\Http\Controllers\Front\Client;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
//use App\Http\Controllers\Controller;
use Illuminate\Routing\Controller as BaseController;
use Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Validator;
use Cookie;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;
use View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use App\Models\Client\{
    Assessee
};
use App\Services\Client\ClientProfileService;

class ClientProfileController extends BaseController {

	public $user;

    public function __construct(ClientProfileService $service) {
		$this->middleware('auth:web');
		// This middleware runs AFTER auth, so user is available
		$this->middleware(function ($request, $next) {
			$this->user = Auth::user();
			return $next($request);
		});
		$this->service = $service;
    }
	
	public function update_finyear (Request $request) {
		Session::put('fin_year', $request->fin_year);
		return redirect()->route('client.view_assessee', ['id' => $request->assessee_id])->with('SUCC','Financial Year Updated');
	}
	
	public function index($assessee_id = NULL, $assessee_group_code = NULL)   {
		$params = array();
		$params['title'] = "ITAAPP - Client Information";

		// read role/email either from authenticated user or session (keeps compatibility)
		$user = Auth::user();
		$role = $user->role_name;
		$email = $user->email;

		// unset previous session keys
		Session::forget('get_bkp_check_by_tm');
		Session::forget('get_itf_check_by_tm');
		
		// if logged-in assessee role, restrict assessee_id to group
		if ($role === 'assessee') {
			$assessee_group_code = $user->assessee_group;


			// get group members (pluck assessee_id)
			$group_members = $this->service->assesseeGroupMembersById($assessee_group_code);
			$pro_id = $group_members; // array of ids


			if (! in_array($assessee_id, $pro_id)) {
				//return Redirect::to('assessees/access');
				return redirect()->route('dashboard')->with('ERROR',"You don't have access");
			}
			// otherwise $assessee_id remains
		} elseif ($role === 'admin' || $role === 'executive') {
			if ($assessee_id === null) {
				//return Redirect::to('assessees/assessees_list');
				return redirect()->route('assessees.index');
			}	
		}		
		
		// user role check for staff / first_reviewer
		$user_role = $user->user_role;		
		
		if ($user_role === 'staff' || $user_role === 'first_reviewer') {
			
			$get_bkp_check = $this->service->getBkpCheck($email); // collection/array of objects with team_name
			$get_bkp_check_by_tm = $this->service->getBkpCheckByTm($assessee_id); // collection


			// build arrays safely
			$records_bkps = [];
			foreach ($get_bkp_check_by_tm as $row) {
				if (isset($row->book_kping)) $records_bkps[] = $row->book_kping;
			}


			$records_bkp = implode(',', array_filter($records_bkps));
			$rcrds_bkp = $records_bkp === '' ? [] : explode(',', $records_bkp);


			$is_bkp = [];
			foreach ($get_bkp_check as $row) {
				$team_name = $row->team_name ?? null;
				if ($team_name && in_array($team_name, $rcrds_bkp)) {
					$is_bkp[] = 1;
				} else {
					$is_bkp[] = 0;
				}
			}


			if (in_array(1, $is_bkp)) {
				Session::put('get_bkp_check_by_tm', '1');
			} else {
				Session::put('get_bkp_check_by_tm', '0');
			}


			// IT filing checks
			$records_itfs = [];
			foreach ($get_bkp_check_by_tm as $row2) {
				if (isset($row2->it_filing)) $records_itfs[] = $row2->it_filing;
			}


			$records_itf = implode(',', array_filter($records_itfs));
			$rcrds_itf = $records_itf === '' ? [] : explode(',', $records_itf);


			$is_itf = [];
			foreach ($get_bkp_check as $row3) {
				$team_name = $row3->team_name ?? null;
				if ($team_name && in_array($team_name, $rcrds_itf)) {
					$is_itf[] = 1;
				} else {
					$is_itf[] = 0;
				}
			}


			if (in_array(1, $is_itf)) {
				Session::put('get_itf_check_by_tm', '1');
			} else {
				Session::put('get_itf_check_by_tm', '0');
			}
		} else {
			// default for other roles
			Session::put('get_bkp_check_by_tm', '1');
			Session::put('get_itf_check_by_tm', '1');
		}	

		// gather data (converted model queries to DB facade calls)

		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);	

		// extract rel_ship_mngr safely
		$rel_ship_mngr = null;
		if (!empty($params['assesseeInfo'])) {
			$first = $params['assesseeInfo'][0];
			$rel_ship_mngr = $first->rel_ship_mngr ?? null;
		}


		$params['get_rel_mngr_hstry'] = $this->service->getRelMngrHstry($assessee_id);
		$params['get_assess_profile'] = $this->service->getAssessProfile($assessee_id);
		$assessee_ids = $assessee_id;
		$params['get_client_active_inact_status'] = $this->service->getClientActiveInactStatus($assessee_ids);
		$params['current_status_rel_nd_client'] = $this->service->currentStatusRelNdClient($assessee_id);
		$params['get_rel_mngr_info'] = $this->service->getRelMngrInfo($rel_ship_mngr);


		$params['attachmentInfo'] = $this->service->getAttachmentInfo($assessee_id);
		$params['business_attachmentInfo'] = $this->service->getBusinessAttachmentInfo($assessee_id);
		$params['attachmenttypeRecords'] = $this->service->attachmentTypeList();
		$params['attach_ind_type_list'] = $this->service->attachIndTypeList();
		$params['attach_firm_type_list'] = $this->service->attachFirmTypeList();
		$params['attach_comp_type_list'] = $this->service->attachCompTypeList();
		$params['attach_trust_type_list'] = $this->service->attachTrustTypeList();
		$params['attach_aop_type_list'] = $this->service->attachAopTypeList();
		$params['attach_other_type_list'] = $this->service->attachOtherTypeList();
		$params['addressInfo'] = $this->service->getAddressInfo($assessee_id);
		$params['corraddressInfo'] = $this->service->getCorrceAddressInfo($assessee_id);
		$params['get_ind_assesseeInfo'] = $this->service->getIndAssesseeInfo($assessee_id);
		$params['get_firm_assesseeInfo'] = $this->service->getFirmAssesseeInfo($assessee_id);
		$params['get_business_entityInfo'] = $this->service->getBusinessEntityInfo($assessee_id);
		$params['get_tan_entityInfo'] = $this->service->getTanEntityInfo($assessee_id);
		$params['get_gst_entityInfo'] = $this->service->getGstEntityInfo($assessee_id);
		$params['get_iec_entityInfo'] = $this->service->getIecEntityInfo($assessee_id);
		$params['get_comp_assesseeInfo'] = $this->service->getCompAssesseeInfo($assessee_id);
		$params['get_trust_assesseeInfo'] = $this->service->getTrustAssesseeInfo($assessee_id);


		$params['communicationInfo'] = $this->service->getCommInfo($assessee_id);
		$params['active_inactive_status_block'] = $this->service->activeInactiveStatusBlock($assessee_id);
		$params['get_misc_Info'] = $this->service->getMiscInfo($assessee_id);		
		return view('clients.profile',$params);
	}
	
	public function edit_assessee ($assessee_id = NULL, $assessee_group_code = NULL) {
		
		$params = array();
		$params['title'] = "ITAAPP - Edit Assessee Information";

		// read role/email either from authenticated user or session (keeps compatibility)
		$user = Auth::user();
		$role = $user->role_name;
		$status = $user->uStatus;

		if ($status != "1") {
			return redirect()->route('dashboard');
		}
		// if logged-in assessee role, restrict assessee_id to group
		if ($role === 'assessee') {
			$assessee_group_code = $user->assessee_group;


			// get group members (pluck assessee_id)
			$group_members = $this->service->assesseeGroupMembersById($assessee_group_code);
			$pro_id = $group_members; // array of ids


			if (! in_array($assessee_id, $pro_id)) {
				//return Redirect::to('assessees/access');
				return redirect()->route('dashboard')->with('ERROR',"You don't have access");
			}
			// otherwise $assessee_id remains
		} elseif ($role === 'admin' || $role === 'executive') {
			if ($assessee_id === null) {
				//return Redirect::to('assessees/assessees_list');
				return redirect()->route('assessees.index');
			}	
		}	
		
		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);
		$params['assesseegroupRecords'] = DB::table('group_master')->where('is_activated', 1)->get();;
		$params['assesseetypeRecords'] = DB::table('assessee_type_map')->get();
		return view('clients.profile.edit_assessee',$params);
	}
	
	public function edit_assessee_info (Request $request) {
		// Prepare data exactly like CI
		$data = [
			'assessee_id'         => $request->input('assessee_id'),
			'assessee_name'       => $request->input('assessee_name'),
			'assessee_pan'        => $request->input('assessee_pan'),
			'mobile_no'           => $request->input('mobile_no'),
			'email_id'            => $request->input('email_id'),
			'assessee_group_code' => substr($request->input('assessee_group_code'), 0, 4),
			'assessee_type'       => $request->input('assessee_type'),
			'dob'                 => $request->input('dob'),
			'assessed_since'      => $request->input('assessed_since'),
			'reference'           => $request->input('reference'),
			'category'            => $request->input('category'),
		];
		
		// find record
		$assessee = Assessee::where('assessee_id', $data['assessee_id'])->first();

		if (! $assessee) {
			return redirect()->route('assessees.list')->with('ERROR','Assessee not found.');
		}

		// update
		$assessee->update($data);

		// redirect same as CI
		return redirect()->route('client.view_assessee', ['id' => $data['assessee_id']])->with('SUCC','Assessee updated successfully');
	}
	
	public function profile_pic (Request $request) {
		
        $assessee_id = $request->input('assessee_id');

        // If no file uploaded
        if (! $request->hasFile('profile_image') || ! $request->file('profile_image')->isValid()) {
            return redirect()->back()->with('ERROR','Something wrong');
        }

        $file = $request->file('profile_image');

        // Build storage path: storage/app/public/uploads/{assessee_id}
        $dir = "uploads/{$assessee_id}";

        // Original filename
        $origName = $file->getClientOriginalName();

        // Raw name (filename without extension)
        $rawName = pathinfo($origName, PATHINFO_FILENAME);

        // Extension with dot like '.jpg' or without? CI saved with file_ext (includes dot).
        $extensionWithDot = '.' . $file->getClientOriginalExtension();

        // Create a unique filename to avoid collisions (you can keep original if desired)
        $storedFileName = $rawName . '_' . time() . $extensionWithDot;

        // Store file on the 'public' disk under uploads/{assessee_id}
        $storedPath = $file->storeAs($dir, $storedFileName, 'public'); // returns path like 'uploads/123/file_12345.jpg'

        if (! $storedPath) {
            return redirect()->back()->with('ERROR','Something wrong');
        }

        // Derive paths similar to CI
        $filePath = Storage::disk('public')->path($storedPath); // full absolute path on server (storage/app/public/...)
        $fileUrl  = Storage::url($storedPath); // '/storage/uploads/123/file_12345.jpg'

        // Prepare data for DB
        $data = [
            'assessee_id' => $assessee_id,
            'orig_name'   => $origName,
            'raw_name'    => $rawName,
            'file_path'   => $storedPath,        // relative to disk (like CI's communication_master/file.pdf)
            'full_path'   => $filePath,          // absolute server path
            'extension'   => $extensionWithDot,  // keep format similar to CI ('.jpg')
        ];

        // Insert record
        try {
            // find existing record (you may have multiple; pick latest or whatever rule you want)
            $existing = DB::table('assessee_profie_pic')
                         ->where('assessee_id', $assessee_id)
                         ->orderByDesc('Assessee_profie_pic_id') // change 'id' to your PK if different
                         ->first();

            if ($existing) {
                // delete the old file from public disk if it exists
                if (!empty($existing->file_path) && Storage::disk('public')->exists($existing->file_path)) {
                    Storage::disk('public')->delete($existing->file_path);
                    // optional: you can also attempt to delete $existing->full_path if you stored absolute path,
                    // but using disk + relative path is preferred.
                }

                // update the existing DB row with new file info (do NOT delete the row)
                DB::table('assessee_profie_pic')
                  ->where('Assessee_profie_pic_id', $existing->Assessee_profie_pic_id) // use your primary key column
                  ->update([
                      'orig_name' => $data['orig_name'],
                      'raw_name'  => $data['raw_name'],
                      'file_path' => $data['file_path'],
                      'full_path' => $data['full_path'],
                      'extension' => $data['extension'],
                      // optionally update timestamps if you have them
                  ]);
            } else {
                // no existing record — insert new
                DB::table('assessee_profie_pic')->insert($data);
            }

            return redirect()->back()->with('SUCC','Client profile uploaded successfully.');
        } catch (\Exception $e) {
            // optional: \Log::error($e->getMessage());
            return redirect()->back()->with('ERROR','Something wrong');
        }
	}
	
	public function edit_realtionship_manager ($assessee_id = NULL) {
		$params = array();
		$params['title'] = "ITAAPP - Edit Assessee Information";

		// read role/email either from authenticated user or session (keeps compatibility)
		$user = Auth::user();
		$role = $user->role_name;
		$status = $user->uStatus;

		if ($status != "1") {
			return redirect()->route('dashboard');
		}
		// if logged-in assessee role, restrict assessee_id to group
		if ($role === 'assessee') {
			$assessee_group_code = $user->assessee_group;


			// get group members (pluck assessee_id)
			$group_members = $this->service->assesseeGroupMembersById($assessee_group_code);
			$pro_id = $group_members; // array of ids


			if (! in_array($assessee_id, $pro_id)) {
				//return Redirect::to('assessees/access');
				return redirect()->route('dashboard')->with('ERROR',"You don't have access");
			}
			// otherwise $assessee_id remains
		} elseif ($role === 'admin' || $role === 'executive') {
			if ($assessee_id === null) {
				//return Redirect::to('assessees/assessees_list');
				return redirect()->route('assessees.index');
			}	
		}
		
		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);	

		// extract rel_ship_mngr safely
		$rel_ship_mngr = null;
		if (!empty($params['assesseeInfo'])) {
			$first = $params['assesseeInfo'][0];
			$rel_ship_mngr = $first->rel_ship_mngr ?? null;
		}		
		
		$params['get_rel_mngr_info'] = $this->service->getRelMngrInfo($rel_ship_mngr);
		$params['get_users'] = DB::table('users')->select('email')->get();
		
		return view('clients.profile.edit_realtionship_manager',$params);
		
	}
	
	public function update_realtionship_manager (Request $request) {
		$relationshipManagerEmail = $request->input('relationship_manag_id');
		$assesseeId = $request->input('assessee_id');
		$adminEmail = $request->input('admin_email');
		try {
			$rm = DB::table('users')->where('email', $relationshipManagerEmail)->first();
			if (! $rm) { 
				return redirect()->route('client.view_assessee', ['id' => $assesseeId])->with('ERROR','RM not found')->with('scrollTo', 'rel_mngr_info');
			}

			$admin = $adminEmail ? DB::table('users')->where('email', $adminEmail)->first() : null;
			$assessee = DB::table('assessees')->where('assessee_id', $assesseeId)->first();
			if (! $assessee) { 
				return redirect()->route('client.view_assessee', ['id' => $assesseeId])->with('ERROR','Assessee not found')->with('scrollTo', 'rel_mngr_info');
			}

			if ($assessee->rel_ship_mngr === $relationshipManagerEmail) {
				return redirect()->route('client.view_assessee', ['id' => $assesseeId])->with('ERROR','Something wrong. Relationship manager is already assigned')->with('scrollTo', 'rel_mngr_info');
			}

			DB::table('relationship_manager_history')->insert([
				'relationship_manager' => $relationshipManagerEmail,
				//'admin_name' => $admin->uFullName ?? null,
				'admin_name' => $admin->name ?? null,
				'admin_email' => $adminEmail ?? null,
				//'relationship_manager_name' => $rm->uFullName,
				//'relationship_manager_name' => $rm->name,
				'date' => Carbon::now()->format('d/m/Y'),
				'assess_id' => $assesseeId,
				//'rel_uid' => $rm->uId
				'rel_uid' => $rm->id
			]);

			DB::table('assessees')
				->where('assessee_id', $assesseeId)
				->update([
					//'rel_ship_mngr_name' => $rm->uFullName,
					'rel_ship_mngr_name' => $rm->name,
					'rel_ship_mngr' => $relationshipManagerEmail
				]);

			return redirect()->route('client.view_assessee', ['id' => $assesseeId])->with('SUCC','Relationship manager updated successfully')->with('scrollTo', 'rel_mngr_info');
		} catch (\Throwable $e) {
			//DB::rollBack();
			//Session::flash('error','Something wrong.');
			return redirect()->route('client.view_assessee', ['id' => $assesseeId])->with('ERROR',$e->getMessage())->with('scrollTo', 'rel_mngr_info');
		}		
	}
	
	public function update_client_status(Request $request) {
		$assesseeId = $request->input('assessee_id');
		$clientStatusUpdate = (int)$request->input('client_status_update');
		$adminEmail = $request->input('admin_email');

		try {
			$row = DB::table('assessees')->where('assessee_id', $assesseeId)->first();
			if (! $row) {
				return redirect()->route('client.view_assessee', ['id' => $assesseeId])->with('ERROR','Assessee not found')->with('scrollTo', 'act_deact_history');
			}

			$currentStatus = (int)$row->active_inact_status;
			if ($clientStatusUpdate === $currentStatus) {
				return redirect()->route('client.view_assessee', ['id' => $assesseeId])->with('ERROR','Something wrong')->with('scrollTo', 'act_deact_history');
			}

			DB::table('client_active_inactive_history')->insert([
				'admin_email' => $adminEmail,
				'admin_name' => '',
				'status' => $clientStatusUpdate,
				'date' => Carbon::now()->format('d/m/Y'),
				'assessee_id' => $assesseeId
			]);

			DB::table('assessees')->where('assessee_id', $assesseeId)
				->update(['active_inact_status' => $clientStatusUpdate]);

			return redirect()->route('client.view_assessee', ['id' => $assesseeId])->with('SUCC','Client status updated')->with('scrollTo', 'act_deact_history');

		} catch (\Throwable $e) {
			return redirect()->route('client.view_assessee', ['id' => $assesseeId])->with('ERROR','Something wrong')->with('scrollTo', 'act_deact_history');
		}
		
	}
	
	public function add_assessee_alt_communication(Request $request) {

		// read role/email either from authenticated user or session (keeps compatibility)
		$user = Auth::user();
		$role = $user->role_name;
		$status = $user->uStatus;

		if ($status != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$assesseeId =  $request->input('assessee_id');
		
		$data = [
			'assessee_id'  => $request->input('assessee_id'),
			'whatsapp_num' => $request->input('whatsapp_num'),
			'landline_num' => $request->input('landline_num'),
		];

		// Insert record
		$insertId = DB::table('communication')->insertGetId($data);

		if ($insertId) {
			return redirect()->route('client.view_assessee', ['id' => $assesseeId])->with('SUCC','Numbers added successfully')->with('scrollTo', 'comm_info');
		} else {
			return redirect()->route('client.view_assessee', ['id' => $assesseeId])->with('ERROR','Something wrong')->with('scrollTo', 'comm_info');
		}		
	}
	
	public function edit_assessee_alt_communication ($assessee_id = NULL) {
		$params = array();
		$params['title'] = "ITAAPP - Edit Assessee Information";

		// read role/email either from authenticated user or session (keeps compatibility)
		$user = Auth::user();
		$role = $user->role_name;
		$status = $user->uStatus;

		if ($status != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		// if logged-in assessee role, restrict assessee_id to group
		if ($role === 'assessee') {
			$assessee_group_code = $user->assessee_group;


			// get group members (pluck assessee_id)
			$group_members = $this->service->assesseeGroupMembersById($assessee_group_code);
			$pro_id = $group_members; // array of ids


			if (! in_array($assessee_id, $pro_id)) {
				//return Redirect::to('assessees/access');
				return redirect()->route('dashboard')->with('ERROR',"You don't have access");
			}
			// otherwise $assessee_id remains
		} elseif ($role === 'admin' || $role === 'executive') {
			if ($assessee_id === null) {
				//return Redirect::to('assessees/assessees_list');
				return redirect()->route('assessees.index');
			}	
		}
		
		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);	
		$params['communicationInfo'] = $this->service->getCommInfo($assessee_id);
		return view('clients.profile.edit_assessee_alt_communication',$params);
	}
	
	public function edit_assessee_alt_communication_info (Request $request) {
		// read role/email either from authenticated user or session (keeps compatibility)
		$status = $this->user->uStatus;

		if ($status != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$assesseeId = $request->input('assessee_id');
		
		// Same as CodeIgniter: taking input directly
		$data = [
			'assessee_id'  => $request->input('assessee_id'),
			'whatsapp_num' => $request->input('whatsapp_num'),
			'landline_num' => $request->input('landline_num'),
		];

		// Call update method (or inline update)
		$updated = DB::table('communication')
					->where('assessee_id', $data['assessee_id'])
					->update([
						'whatsapp_num' => $data['whatsapp_num'],
						'landline_num' => $data['landline_num'],
					]);

		if ($updated) {
			return redirect()->route('client.view_assessee', ['id' => $assesseeId])->with('SUCC','Numbers updated successfully')->with('scrollTo', 'comm_info');
		} else {
			return redirect()->route('client.view_assessee', ['id' => $assesseeId])->with('ERROR','Something wrong')->with('scrollTo', 'comm_info');
		}

	}
	
	public function add_assessee_per_address (Request $request) {
		
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
	   // Same as CodeIgniter: get POST values directly
		$data = [
			'assessee_id'        => $request->input('assessee_id'),
			'address_type'       => 'Permanent',
			'line_1'             => $request->input('line_1'),
			'line_2'             => $request->input('line_2'),
			'line_3'             => $request->input('line_3'),
			'city'               => $request->input('city'),
			'state'              => $request->input('state'),
			'pincode'            => $request->input('pincode'),
			'country'            => $request->input('country'),
			'is_corr_addr_same'  => $request->input('is_corr_addr_same'),
		];

		// Insert using model method (or do inline)
		$added = DB::table('addresses')->insertGetId($data);

		if ($added) {
			return redirect("/assessees/view_assessee/" . $data['assessee_id'] )->with('SUCC','Added successfully')->with('scrollTo', 'address_info');
		} else {
			return redirect("/assessees/view_assessee/" . $data['assessee_id'] )->with('ERROR','Something wrong')->with('scrollTo', 'address_info');
		}
		
	}
	
	public function edit_assessee_per_address ($assessee_id = NULL) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		if ($assessee_id === null) {
			return redirect()->route('assessees.index');
		}
		$params = array();
		$params['title'] = "ITAAPP - Edit Assessee Information";
		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);
		$params['addressInfo'] = $this->service->getAddressInfo($assessee_id);
		return view('clients.profile.edit_assessee_per_address',$params);
	}
	
	public function edit_assessee_per_address_info (Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$assesseeId = $request->input('assessee_id');
		
		$updated = DB::table('addresses')->where('assessee_id', $assesseeId)
							->update(['address_type'       => 'Permanent',
									'line_1'             => $request->input('line_1'),
									'line_2'             => $request->input('line_2'),
									'line_3'             => $request->input('line_3'),
									'city'               => $request->input('city'),
									'state'              => $request->input('state'),
									'pincode'            => $request->input('pincode'),
									'country'            => $request->input('country'),
									'is_corr_addr_same'  => $request->input('is_corr_addr_same'),
							]);	
		if ($updated) {
			return redirect("/assessees/view_assessee/" . $assesseeId . "#address")->with('SUCC','Updated successfully')->with('scrollTo', 'address_info');
		} 
		return redirect("/assessees/view_assessee/" . $assesseeId . "#address")->with('ERROR','Something wrong')->with('scrollTo', 'address_info');
	}
	
	public function add_assessee_corres_address (Request $request) {
		
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
	   // Same as CodeIgniter: get POST values directly
		$data = [
			'assessee_id'        => $request->input('assessee_id'),
			'address_type'       => 'Correspondence',
			'cor_line_1'             => $request->input('line_1'),
			'line_2'             => $request->input('line_2'),
			'line_3'             => $request->input('line_3'),
			'city'               => $request->input('city'),
			'state'              => $request->input('state'),
			'pincode'            => $request->input('pincode'),
			'country'            => $request->input('country'),
		];

		// Insert using model method (or do inline)
		$added = DB::table('corr_addresses')->insertGetId($data);

		if ($added) {
			return redirect("/assessees/view_assessee/" . $data['assessee_id'] )->with('SUCC','Added successfully')->with('scrollTo', 'address_info');
		} else {
			return redirect("/assessees/view_assessee/" . $data['assessee_id'] )->with('ERROR','Something wrong')->with('scrollTo', 'address_info');
		}
		
	}	
	

	
	public function edit_assessee_cor_address ($assessee_id = NULL) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		if ($assessee_id === null) {
			return redirect()->route('assessees.index');
		}
		$params = array();
		$params['title'] = "ITAAPP - Edit Assessee Information";
		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);
		$params['corraddressInfo'] = $this->service->getCorrceAddressInfo($assessee_id);
		return view('clients.profile.edit_assessee_cor_address',$params);
	}	
	
	public function edit_assessee_cor_address_info (Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$assesseeId = $request->input('assessee_id');
		
		$updated = DB::table('corr_addresses')->where('assessee_id', $assesseeId)
							->update(['address_type'       => 'Correspondence',
									'cor_line_1'             => $request->input('cor_line_1'),
									'line_2'             => $request->input('line_2'),
									'line_3'             => $request->input('line_3'),
									'city'               => $request->input('city'),
									'state'              => $request->input('state'),
									'pincode'            => $request->input('pincode'),
									'country'            => $request->input('country'),
							]);	
		if ($updated) {
			return redirect("/assessees/view_assessee/" . $assesseeId )->with('SUCC','Updated successfully')->with('scrollTo', 'address_info');
		} 
		return redirect("/assessees/view_assessee/" . $assesseeId )->with('ERROR','Something wrong')->with('scrollTo', 'address_info');
	}	
	public function individual_add (Request $request) {
		// Collect input directly (same as CI)
		$data = [
			'assessee_id'       => $request->input('assessee_id'),
			'aadhaar_num'       => $request->input('aadhaar_num'),
			'edu_qualification' => $request->input('edu_qualification'),
			'occupation'        => $request->input('occupation'),
			'father_name'       => $request->input('father_name'),
			'spouse_name'       => $request->input('spouse_name'),
			'dom'               => $request->input('dom')
		];

		// Insert using Query Builder and get inserted ID
		$insertedId = DB::table('individual_assessee_info')->insertGetId($data);

		if ($insertedId) {
			return redirect("/assessees/view_assessee/" . $data['assessee_id'] )->with('SUCC','Details added successfully')->with('scrollTo', 'comp_add_info');
		} else {
			return redirect("/assessees/view_assessee/" . $data['assessee_id'] )->with('ERROR','Something wrong')->with('scrollTo', 'comp_add_info');
		}
		
	}
	
	public function edit_indvidual_assessee ($assessee_id = NULL) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		if ($assessee_id === null) {
			return redirect()->route('assessees.index');
		}
		$params = array();
		$params['title'] = "ITAAPP - Edit Assessee Information";
		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);
		$params['get_ind_assesseeInfo'] = $this->service->getIndAssesseeInfo($assessee_id);
		return view('clients.profile.edit_indvidual_assessee',$params);
	}
	
	public function edit_indvidual_assessee_info (Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$assesseeId = $request->input('assessee_id');
		
		$updated = DB::table('individual_assessee_info')->where('assessee_id', $assesseeId)
							->update(['aadhaar_num'          => $request->input('aadhaar_num'),
									'edu_qualification'      => $request->input('edu_qualification'),
									'occupation'             => $request->input('occupation'),
									'father_name'            => $request->input('father_name'),
									'spouse_name'            => $request->input('spouse_name'),
									'dom'            		 => $request->input('dom'),
							]);	
		if ($updated) {
			return redirect("/assessees/view_assessee/" . $assesseeId )->with('SUCC','Details updated successfully')->with('scrollTo', 'comp_add_info');
		} 
		return redirect("/assessees/view_assessee/" . $assesseeId )->with('ERROR','Something wrong')->with('scrollTo', 'comp_add_info');
	}
	public function firm_add (Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$data = [
			'assessee_id'       => $request->input('assessee_id'),
			'firm_regn_no'       => $request->input('firm_regn_no'),
			'firm_regn_date' => $request->input('firm_regn_date')
		];

		// Insert using Query Builder and get inserted ID
		$insertedId = DB::table('firm_assessee_info')->insertGetId($data);

		if ($insertedId) {
			return redirect("/assessees/view_assessee/" . $data['assessee_id'] )->with('SUCC','Details added successfully')->with('scrollTo', 'comp_add_info');
		} else {
			return redirect("/assessees/view_assessee/" . $data['assessee_id'] )->with('ERROR','Something wrong')->with('scrollTo', 'comp_add_info');
		}		
	}
	
	public function edit_firm_assessee ($assessee_id = NULL) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		if ($assessee_id === null) {
			return redirect()->route('assessees.index');
		}
		$params = array();
		$params['title'] = "ITAAPP - Edit Assessee Information";
		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);
		$params['get_firm_assesseeInfo'] = $this->service->getFirmAssesseeInfo($assessee_id);
		return view('clients.profile.edit_firm_assessee',$params);
	}	
	public function edit_firm_assessee_info (Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$assesseeId = $request->input('assessee_id');
		
		$updated = DB::table('firm_assessee_info')->where('assessee_id', $assesseeId)
							->update(['firm_regn_no'          => $request->input('firm_regn_no'),
									'firm_regn_date'         => $request->input('firm_regn_date'),
							]);	
		if ($updated) {
			return redirect("/assessees/view_assessee/" . $assesseeId )->with('SUCC','Details updated successfully')->with('scrollTo', 'comp_add_info');
		} 
		return redirect("/assessees/view_assessee/" . $assesseeId )->with('ERROR','Something wrong')->with('scrollTo', 'comp_add_info');	
	}	
	
	public function company_add (Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$data = [
			'assessee_id'   => $request->input('assessee_id'),
			'cin'       	=> $request->input('cin')
		];

		// Insert using Query Builder and get inserted ID
		$insertedId = DB::table('company_assessee_info')->insertGetId($data);

		if ($insertedId) {
			return redirect("/assessees/view_assessee/" . $data['assessee_id'] )->with('SUCC','Details added successfully')->with('scrollTo', 'comp_add_info');
		} else {
			return redirect("/assessees/view_assessee/" . $data['assessee_id'] )->with('ERROR','Something wrong')->with('scrollTo', 'comp_add_info');
		}		
	}
	
	public function edit_company_assessee ($assessee_id = NULL) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		if ($assessee_id === null) {
			return redirect()->route('assessees.index');
		}
		$params = array();
		$params['title'] = "ITAAPP - Edit Assessee Information";
		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);
		$params['get_comp_assesseeInfo'] = $this->service->getCompAssesseeInfo($assessee_id);
		return view('clients.profile.edit_company_assessee',$params);
	}	
	public function edit_company_assessee_info (Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$assesseeId = $request->input('assessee_id');
		
		$updated = DB::table('company_assessee_info')->where('assessee_id', $assesseeId)
							->update(['cin' => $request->input('cin'),
							]);	
		if ($updated) {
			return redirect("/assessees/view_assessee/" . $assesseeId )->with('SUCC','Details updated successfully')->with('scrollTo', 'comp_add_info');
		} 
		return redirect("/assessees/view_assessee/" . $assesseeId )->with('ERROR','Something wrong')->with('scrollTo', 'comp_add_info');		
	}	
	
	public function trust_add (Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$data = [
			'assessee_id'   => $request->input('assessee_id'),
			'reg_num_12a'       	=> $request->input('reg_num_12a'),
			'reg_num_80g'       	=> $request->input('reg_num_80g')
		];

		// Insert using Query Builder and get inserted ID
		$insertedId = DB::table('trust_assessee_info')->insertGetId($data);

		if ($insertedId) {
			return redirect("/assessees/view_assessee/" . $data['assessee_id'] )->with('SUCC','Details added successfully')->with('scrollTo', 'comp_add_info');
		} else {
			return redirect("/assessees/view_assessee/" . $data['assessee_id'] )->with('ERROR','Something wrong')->with('scrollTo', 'comp_add_info');
		}		
	}
	
	public function edit_trust_assessee ($assessee_id = NULL) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		if ($assessee_id === null) {
			return redirect()->route('assessees.index');
		}
		$params = array();
		$params['title'] = "ITAAPP - Edit Assessee Information";
		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);
		$params['get_trust_assesseeInfo'] = $this->service->getTrustAssesseeInfo($assessee_id);
		return view('clients.profile.edit_trust_assessee',$params);
	}	
	public function edit_trust_assessee_info (Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$assesseeId = $request->input('assessee_id');
		
		$updated = DB::table('trust_assessee_info')->where('assessee_id', $assesseeId)
							->update(['reg_num_12a' => $request->input('reg_num_12a'),'reg_num_80g' => $request->input('reg_num_80g')
							]);	
		if ($updated) {
			return redirect("/assessees/view_assessee/" . $assesseeId )->with('SUCC','Details updated successfully')->with('scrollTo', 'comp_add_info');
		} 
		return redirect("/assessees/view_assessee/" . $assesseeId )->with('ERROR','Something wrong')->with('scrollTo', 'comp_add_info');
	}	
	
	public function do_upload (Request $request) {
		
        if ($this->user->uStatus != "1" || $this->user->role_name === 'executive') {
            return redirect()->route('dashboard')->with('ERROR','Access Denied'); // adjust route name
        }		
		
        $assessee_id = (int) $request->input('assessee_id');
        $attachment_type = $request->input('attachment_type');		
		
        // Get assessee info (replace table/column names to match your DB)
        $assesseeInfo = DB::table('assessees')
            ->select('assessee_group_code', 'client_id')
            ->where('assessee_id', $assessee_id)
            ->first();

        if (! $assesseeInfo) {
            return redirect()->back()->with('ERROR','Assessee not found')->with('scrollTo', 'documents');
        }

        $assessee_group_code = $assesseeInfo->assessee_group_code;
        $client_id = $assesseeInfo->client_id;

        // Build the upload path inside the public disk
        // final storage path: storage/app/public/uploads/{group}/{client}/Client Info/{attachment_type}
        $relativeDir = "uploads/{$assessee_group_code}/{$client_id}/Client Info/{$attachment_type}";

        // Ensure directory exists on the public disk
        if (! Storage::disk('public')->exists($relativeDir)) {
            Storage::disk('public')->makeDirectory($relativeDir);
        }

        $file = $request->file('userfile');

        // Make filename safe and unique (optional: you can keep original name)
        $originalName = $file->getClientOriginalName();
        $timestamp = Carbon::now('Asia/Kolkata')->format('YmdHis');
        $storedFileName = $timestamp . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '_', $originalName);

        // Store file to public disk under the directory
        $storedPath = $file->storeAs($relativeDir, $storedFileName, 'public'); // returns path relative to disk root

        if (! $storedPath) {
            return redirect()->to("/assessees/view_assessee/{$assessee_id}")->with('ERROR','File upload failed')->with('scrollTo', 'documents');
        }	
		
        // Prepare DB data (match columns to your attachments table)
        $now = Carbon::now('Asia/Kolkata')->toDateTimeString();

        $data = [
            'assessee_id'            => $assessee_id,
            'attachment_type'        => $attachment_type,
            'attachment_upload_date' => $now,
            'attachment_link'        => $storedFileName,
            'attachment_desc'        => $originalName,
            // store the actual storage path similar to your CI code:
            // e.g. uploads/{group}/{client}/Client Info/{attachment_type}/{filename}
            'upload_path'            => $storedPath,
        ];

        // Insert using Query Builder
        DB::table('attachments')->insert($data);	

        if ($this->user->role_name === 'assessee') {
            return redirect()->to("/assessees/assessees_list")->with('SUCC','Document inserted');
        }

        return redirect()->to("/assessees/view_assessee/{$assessee_id}")->with('SUCC','Document inserted')->with('scrollTo', 'documents');
		
	}
	
	public function delete_attachment($id)	{
		
		$attachment = DB::table('attachments')->where('attachment_id', $id)->first();

		if (!$attachment) {
			return redirect()->back()->with('ERROR', 'Attachment not found.')->with('scrollTo', 'documents');
		}

		
		if (!empty($attachment->upload_path) && Storage::disk('public')->exists($attachment->upload_path)) {
			Storage::disk('public')->delete($attachment->upload_path);
		}

		DB::table('attachments')->where('attachment_id', $id)->delete();

		
		return redirect("assessees/view_assessee/" . $attachment->assessee_id )->with('SUCC', 'File Deleted.')->with('scrollTo', 'documents');
	}
	
	public function business_doc_upload (Request $request) {
		
        if ($this->user->uStatus != "1" || $this->user->role_name === 'executive') {
            return redirect()->route('dashboard')->with('ERROR','Access Denied'); // adjust route name
        }		
		
        $assessee_id = (int) $request->input('assessee_id');
        $attachment_type = $request->input('attachment_type');		
		
        // Get assessee info (replace table/column names to match your DB)
        $assesseeInfo = DB::table('assessees')
            ->select('assessee_group_code', 'client_id')
            ->where('assessee_id', $assessee_id)
            ->first();

        if (! $assesseeInfo) {
            session()->flash('dcl_error', 'Assessee not found');
            return redirect()->back()->with('ERROR','Assessee not found')->with('scrollTo', 'bus_doc');
        }

        $assessee_group_code = $assesseeInfo->assessee_group_code;
        $client_id = $assesseeInfo->client_id;

        // Build the upload path inside the public disk
        // final storage path: storage/app/public/uploads/{group}/{client}/Client Info/{attachment_type}
        $relativeDir = "uploads/{$assessee_group_code}/{$client_id}/Business Info/{$attachment_type}";

        // Ensure directory exists on the public disk
        if (! Storage::disk('public')->exists($relativeDir)) {
            Storage::disk('public')->makeDirectory($relativeDir);
        }

        $file = $request->file('userfile');

        // Make filename safe and unique (optional: you can keep original name)
        $originalName = $file->getClientOriginalName();
        $timestamp = Carbon::now('Asia/Kolkata')->format('YmdHis');
        $storedFileName = $timestamp . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '_', $originalName);

        // Store file to public disk under the directory
        $storedPath = $file->storeAs($relativeDir, $storedFileName, 'public'); // returns path relative to disk root

        if (! $storedPath) {
            return redirect()->to("/assessees/view_assessee/{$assessee_id}")->with('ERROR','File upload failed')->with('scrollTo', 'bus_doc');
        }	
		
        // Prepare DB data (match columns to your attachments table)
        $now = Carbon::now('Asia/Kolkata')->toDateTimeString();

        // prepare DB data (match columns to your business_attachments table)
        $data = [
            'assessee_id'            => $assessee_id,
            'attachment_type'        => $attachment_type,
            'attachment_upload_date' => $now,
            'attachment_link'        => $storedFileName,
            'attachment_desc'        => $originalName,
            // store the path similar to your CI code:
            'upload_path'            => $storedPath,
        ];

        // insert using Query Builder
        DB::table('business_attachments')->insert($data);		

        if ($this->user->role_name === 'assessee') {
            return redirect()->to("/assessees/assessees_list")->with('SUCC','Document inserted');
        }

        return redirect()->to("/assessees/view_assessee/{$assessee_id}")->with('SUCC','Document inserted')->with('scrollTo', 'bus_doc');
		
	}	
	
	public function delete_attachment_bus($id)	{
		
		$attachment = DB::table('business_attachments')->where('attachment_id', $id)->first();

		if (!$attachment) {
			return redirect()->back()->with('ERROR', 'Attachment not found.')->with('scrollTo', 'bus_doc');
		}

		
		if (!empty($attachment->upload_path) && Storage::disk('public')->exists($attachment->upload_path)) {
			Storage::disk('public')->delete($attachment->upload_path);
		}

		DB::table('business_attachments')->where('attachment_id', $id)->delete();

		
		return redirect("assessees/view_assessee/" . $attachment->assessee_id . "")->with('SUCC', 'File Deleted.')->with('scrollTo', 'bus_doc');
	}	
	
	public function add_tan_info (Request $request) {
        if ($this->user->uStatus != "1") {
            return redirect()->route('dashboard')->with('ERROR','Access Denied'); // adjust route name
        }
        $data = [
            'assessee_id' => (int) $request->input('assessee_id'),
            'tan'         => $request->input('tan'),
        ];
		$insertId = DB::table('tan_entity_details')->insertGetId($data);

		if ($insertId) {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('SUCC','TAN added successfully')->with('scrollTo', 'business_info_sec');
		} else {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('ERROR','Something went wrong')->with('scrollTo', 'business_info_sec');
		}		
	}
	public function add_gst_info (Request $request) {
        if ($this->user->uStatus != "1") {
            return redirect()->route('dashboard')->with('ERROR','Access Denied'); // adjust route name
        }
        $data = [
            'assessee_id' => (int) $request->input('assessee_id'),
            'gst'         => $request->input('gst'),
        ];
		$insertId = DB::table('gst_entity_details')->insertGetId($data);

		if ($insertId) {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('SUCC','GST added successfully')->with('scrollTo', 'business_info_sec');
		} else {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('ERROR','Something went wrong')->with('scrollTo', 'business_info_sec');
		}		
	}
	public function add_iec_info (Request $request) {
        if ($this->user->uStatus != "1") {
            return redirect()->route('dashboard')->with('ERROR','Access Denied'); // adjust route name
        }
        $data = [
            'assessee_id' => (int) $request->input('assessee_id'),
            'iec'         => $request->input('iec'),
        ];
		$insertId = DB::table('iec_entity_details')->insertGetId($data);

		if ($insertId) {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('SUCC','IEC added successfully')->with('scrollTo', 'business_info_sec');
		} else {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('ERROR','Something went wrong')->with('scrollTo', 'business_info_sec');
		}		
	}	
	public function edit_tan($assessee_id, $tan_id)	{
		
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard');
		}
		// if logged-in assessee role, restrict assessee_id to group
		if ($this->user->role_name === 'assessee') {
			$assessee_group_code = $this->user->assessee_group;

			$group_members = $this->service->assesseeGroupMembersById($assessee_group_code);
			$pro_id = $group_members; // array of ids


			if (! in_array($assessee_id, $pro_id)) {
				return redirect()->route('dashboard')->with('ERROR',"You don't have access");
			}
			// otherwise $assessee_id remains
		} elseif ($this->user->role_name === 'admin' || $this->user->role_name === 'executive') {
			if ($assessee_id === null) {
				return redirect()->route('assessees.index');
			}	
		}
		$params = array();
		$params['title'] = "ITAAPP - Edit Assessee Information";
		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);
		$params['get_tan_entityInfo'] = $this->service->getTanEntityInfoById($tan_id);
		return view('clients.profile.edit_tan',$params);
	}
	public function edit_tan_info (Request $request) {
        $data = [
            'assessee_id' => (int) $request->input('assessee_id'),
            'tsys_id'     => (int) $request->input('tsys_id'),
            'tan'         => $request->input('tan'),
        ];		
		$updated = DB::table('tan_entity_details')->where('tsys_id',$data['tsys_id'])
							->update(['assessee_id' => $data['assessee_id'],'tan' => $data['tan']
							]);
		
		if ($updated) {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('SUCC',"TAN Updated successfully")->with('scrollTo', 'business_info_sec');
		} else {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('ERROR',"Something wrong")->with('scrollTo', 'business_info_sec');
		}
		
	}
	public function edit_gst($assessee_id, $gst_id)	{
		
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard');
		}
		// if logged-in assessee role, restrict assessee_id to group
		if ($this->user->role_name === 'assessee') {
			$assessee_group_code = $this->user->assessee_group;

			$group_members = $this->service->assesseeGroupMembersById($assessee_group_code);
			$pro_id = $group_members; // array of ids


			if (! in_array($assessee_id, $pro_id)) {
				return redirect()->route('dashboard')->with('ERROR',"You don't have access");
			}
			// otherwise $assessee_id remains
		} elseif ($this->user->role_name === 'admin' || $this->user->role_name === 'executive') {
			if ($assessee_id === null) {
				return redirect()->route('assessees.index');
			}	
		}
		$params = array();
		$params['title'] = "ITAAPP - Edit Assessee Information";
		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);
		$params['get_gst_entityInfo'] = $this->service->getGstEntityInfoById($gst_id);
		return view('clients.profile.edit_gst',$params);
	}
	public function edit_gst_info (Request $request) {
        $data = [
            'assessee_id' => (int) $request->input('assessee_id'),
            'gsys_id'     => (int) $request->input('gsys_id'),
            'gst'         => $request->input('gst'),
        ];		
		$updated = DB::table('gst_entity_details')->where('gsys_id',$data['gsys_id'])
							->update(['assessee_id' => $data['assessee_id'],'gst' => $data['gst']
							]);
		
		if ($updated) {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('SUCC',"GST Updated successfully")->with('scrollTo', 'business_info_sec');
		} else {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('ERROR',"Something wrong")->with('scrollTo', 'business_info_sec');
		}
		
	}	
	public function edit_iec($assessee_id, $iec_id)	{
		
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard');
		}
		// if logged-in assessee role, restrict assessee_id to group
		if ($this->user->role_name === 'assessee') {
			$assessee_group_code = $this->user->assessee_group;

			$group_members = $this->service->assesseeGroupMembersById($assessee_group_code);
			$pro_id = $group_members; // array of ids


			if (! in_array($assessee_id, $pro_id)) {
				return redirect()->route('dashboard')->with('ERROR',"You don't have access");
			}
			// otherwise $assessee_id remains
		} elseif ($this->user->role_name === 'admin' || $this->user->role_name === 'executive') {
			if ($assessee_id === null) {
				return redirect()->route('assessees.index');
			}	
		}
		$params = array();
		$params['title'] = "ITAAPP - Edit Assessee Information";
		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);
		$params['get_iec_entityInfo'] = $this->service->getIecEntityInfoById($iec_id);
		return view('clients.profile.edit_iec',$params);
	}
	public function edit_iec_info (Request $request) {
        $data = [
            'assessee_id' => (int) $request->input('assessee_id'),
            'isys_id'     => (int) $request->input('isys_id'),
            'iec'         => $request->input('iec'),
        ];		
		$updated = DB::table('iec_entity_details')->where('isys_id',$data['isys_id'])
							->update(['assessee_id' => $data['assessee_id'],'iec' => $data['iec']
							]);
		
		if ($updated) {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('SUCC',"IEC Updated successfully")->with('scrollTo', 'business_info_sec');
		} else {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('ERROR',"Something wrong")->with('scrollTo', 'business_info_sec');
		}
		
	}	
	
	public function add_misc_details (Request $request) {
        if ($this->user->uStatus != "1") {
            return redirect()->route('dashboard')->with('ERROR','Access Denied'); // adjust route name
        }
        $data = [
            'assessee_id' => (int) $request->input('assessee_id'),
            'misc_text'         => $request->input('misc_text'),
        ];
		$insertId = DB::table('assessee_miscellaneous_info')->insertGetId($data);

		if ($insertId) {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('SUCC','Miscellaneous added successfully')->with('scrollTo', 'misc_info');
		} else {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('ERROR','Something went wrong')->with('scrollTo', 'misc_info');
		}		
	}
	
	public function edit_misc_details($assessee_id)	{
		
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard');
		}
		// if logged-in assessee role, restrict assessee_id to group
		if ($this->user->role_name === 'assessee') {
			$assessee_group_code = $this->user->assessee_group;

			$group_members = $this->service->assesseeGroupMembersById($assessee_group_code);
			$pro_id = $group_members; // array of ids


			if (! in_array($assessee_id, $pro_id)) {
				return redirect()->route('dashboard')->with('ERROR',"You don't have access");
			}
			// otherwise $assessee_id remains
		} elseif ($this->user->role_name === 'admin' || $this->user->role_name === 'executive') {
			if ($assessee_id === null) {
				return redirect()->route('assessees.index');
			}	
		}
		$params = array();
		$params['title'] = "ITAAPP - Edit Assessee Information";
		$params['assesseeInfo'] = $this->service->getAssesseeInfo($assessee_id);
		$params['get_misc_Info'] = $this->service->getMiscInfo($assessee_id);
		return view('clients.profile.edit_misc_details',$params);
	}	
	public function edit_misc_details_info (Request $request) {
        $data = [
            'assessee_id' => (int) $request->input('assessee_id'),
            'misc_text'     => $request->input('misc_text'),
        ];		
		$updated = DB::table('assessee_miscellaneous_info')->where('assessee_id',$data['assessee_id'])
							->update(['misc_text' => $data['misc_text']]);
		
		if ($updated) {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('SUCC',"Miscellaneous Updated successfully")->with('scrollTo', 'misc_info');
		} else {
			return redirect()->to("/assessees/view_assessee/{$data['assessee_id']}")->with('ERROR',"Something wrong")->with('scrollTo', 'misc_info');
		}
		
	}	
	
}