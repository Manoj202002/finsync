<?php

namespace App\Http\Controllers\Front;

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
use App\Models\Client\Assessee;
use App\Models\Udin\UdinTracker;
use App\Models\Udin\UdinTrkrTransactionLog;
use App\Models\User;
use Carbon\Carbon;
use View;

class UdinTrackerController extends BaseController {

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
		}		
		$params = array();
		$params['title'] = "ITAAPP - UDIN Tracker";
		$params['partners_list'] = UdinTrkrEntity::select('name')->where('entity','partner_name')->where('is_active', 1)->get();
		$params['doctype_list'] = UdinTrkrEntity::select('name')->where('entity','doc_type')->where('is_active', 1)->get();
		$params['assessee_list'] = Assessee::select('assessee_name','client_id')->get();
		$params['users'] = User::select('email')->get();
		//$params['udin_list'] = UdinTracker::where('is_active', 1)->get();
		return view('udin_tracker.index',$params);
	}
	
	public function udin_trkr_add (Request $request) {
		if (Auth::user()->uStatus != '1' || Auth::user()->role_name != 'admin') {
			return redirect()->route('dashboard'); /*Need to Redirect to Restricted page*/
		}
        // get current datetime in Asia/Kolkata
        $now = Carbon::now('Asia/Kolkata')->format('Y-m-d H:i:s');

        // Collect input (no validation as per original)
        $data = [
            'email_udin_create' => $request->input('email_udin_create'),
            'parner_name'       => $request->input('parner_name'),
            'udin'              => $request->input('udin'),
            'udin_gen_date'     => $request->input('udin_gen_date'),
            'client_name'       => $request->input('client_name'),
            'doc_type'          => $request->input('doc_type'),
            'nature_of_report'  => $request->input('nature_of_report'),
            'date_of_report'    => $request->input('date_of_report'),
            'created_on'        => $now,
        ];

        try {
            // Use the Eloquent model to insert
            $insert = UdinTracker::create($data);

            if ($insert) {
                return redirect()->route('udin_tracker.index')->with('SUCC', 'Added successfully.');
            } else {
                return redirect()->route('udin_tracker.index')->with('ERROR', 'Files upload failed.');
            }
        } catch (\Exception $e) {
            // log error if you like: \Log::error($e);
            return redirect()->route('udin_tracker.index')
                             ->with('ERROR', 'Insert failed: ' . $e->getMessage());
        }
	}
	
	public function get_udin_by_id($id){

		$udin = UdinTracker::find($id);

		if (!$udin) {
			return response()->json(['success' => false, 'message' => 'Udin not found'], 404);
		}

		return response()->json([
			'success' => true,
			'data' => [
				'id'                => $udin->id,
				'email_udin_create' => $udin->email_udin_create,
				'parner_name'       => $udin->parner_name,
				'udin'              => $udin->udin,
				'udin_gen_date'     => $udin->udin_gen_date,
				'client_name'       => $udin->client_name,
				'client_id'         => $udin->client_id,
				'doc_type'          => $udin->doc_type,
				'nature_of_report'  => $udin->nature_of_report,
				'date_of_report'    => $udin->date_of_report,
				'revoke_date'       => $udin->revoke_date,
				'revoke_email'      => $udin->revoke_email
			]
		]);
	}	
	
	public function udin_trkr_edit (Request $request) {
		
		// Fetch user by id
		$id = $request->id;
		$udin = UdinTracker::where('id', $request->id)->first();

		if (! $udin) {
			return redirect()->back()->with('ERROR', 'Udin not found');
		}
		
        // set timezone and current timestamp
        $now = Carbon::now('Asia/Kolkata')->toDateTimeString();

        // collect inputs (exact names preserved from original CI code)
        $pre_revoke_date = $request->input('pre_revoke_date');
        $revoke_date = $request->input('revoke_date');

        // prepare data to update
        $data = [
            'parner_name'      => $request->input('parner_name'),
            'udin'             => $request->input('udin'),
            'udin_gen_date'    => $request->input('udin_gen_date'),
            'client_name'      => $request->input('client_name'),
            'doc_type'         => $request->input('doc_type'),
            'nature_of_report' => $request->input('nature_of_report'),
            'date_of_report'   => $request->input('date_of_report'),
            'revoke_date'      => $request->input('revoke_date'),
            // note: do not include 'id' here for mass assignment if using $model->update()
        ];

        // if revoke date changed, set updated_on and revoke_email
        if ($pre_revoke_date !== $revoke_date) {
            $data['updated_on'] = $now;
            $data['revoke_email'] = $request->input('revoke_email');
        }

		$udin->update($data);		
		
		// build logs if any field changed vs pre_*
		$logs = [];

		if ($request->input('parner_name') !== $request->input('pre_parner_name')) {
			$logs[] = [
				'udin_id'     => $id,
				'action_name' => 'Name of Partner',
				'pre_value'   => $request->input('pre_parner_name'),
				'post_value'  => $request->input('parner_name'),
				'revoke_email'=> $request->input('pre_revoke_email'),
				'updated_on'  => $now,
			];
		}

		if ($request->input('udin') !== $request->input('pre_udin')) {
			$logs[] = [
				'udin_id'     => $id,
				'action_name' => 'UDIN',
				'pre_value'   => $request->input('pre_udin'),
				'post_value'  => $request->input('udin'),
				'revoke_email'=> $request->input('pre_revoke_email'),
				'updated_on'  => $now,
			];
		}

		if ($request->input('udin_gen_date') !== $request->input('pre_udin_gen_date')) {
			$logs[] = [
				'udin_id'     => $id,
				'action_name' => 'UDIN Generation Date',
				'pre_value'   => $request->input('pre_udin_gen_date'),
				'post_value'  => $request->input('udin_gen_date'),
				'revoke_email'=> $request->input('pre_revoke_email'),
				'updated_on'  => $now,
			];
		}

		if ($request->input('client_name') !== $request->input('pre_client_name')) {
			$logs[] = [
				'udin_id'     => $id,
				'action_name' => 'Client Name & Code',
				'pre_value'   => $request->input('pre_client_name'),
				'post_value'  => $request->input('client_name'),
				'revoke_email'=> $request->input('pre_revoke_email'),
				'updated_on'  => $now,
			];
		}

		if ($request->input('doc_type') !== $request->input('pre_doc_type')) {
			$logs[] = [
				'udin_id'     => $id,
				'action_name' => 'Document Type',
				'pre_value'   => $request->input('pre_doc_type'),
				'post_value'  => $request->input('doc_type'),
				'revoke_email'=> $request->input('pre_revoke_email'),
				'updated_on'  => $now,
			];
		}

		if ($request->input('nature_of_report') !== $request->input('pre_nature_of_report')) {
			$logs[] = [
				'udin_id'     => $id,
				'action_name' => 'Nature of report/certificate',
				'pre_value'   => $request->input('pre_nature_of_report'),
				'post_value'  => $request->input('nature_of_report'),
				'revoke_email'=> $request->input('pre_revoke_email'),
				'updated_on'  => $now,
			];
		}

		if ($request->input('date_of_report') !== $request->input('pre_date_of_report')) {
			$logs[] = [
				'udin_id'     => $id,
				'action_name' => 'Date of report/certificate',
				'pre_value'   => $request->input('pre_date_of_report'),
				'post_value'  => $request->input('date_of_report'),
				'revoke_email'=> $request->input('pre_revoke_email'),
				'updated_on'  => $now,
			];
		}

		if ($request->input('revoke_date') !== $request->input('pre_revoke_date')) {
			$logs[] = [
				'udin_id'     => $id,
				'action_name' => 'Date of revocation, if revoked',
				'pre_value'   => $request->input('pre_revoke_date'),
				'post_value'  => $request->input('revoke_date'),
				'revoke_email'=> $request->input('pre_revoke_email'),
				'updated_on'  => $now,
			];
		}

		if (! empty($logs)) {
			// bulk insert
			UdinTrkrTransactionLog::insert($logs);
		}		
		
		return redirect('/udin_tracker')->with('SUCC', 'Updated successfully.');
	}
	
	public function render_table (Request $request) {
		$udin_list = UdinTracker::where('is_active', 1);
		
		
		if (isset($request->who_created) && $request->who_created) {
			$udin_list = $udin_list->where('email_udin_create',$request->who_created);
		}
		if (isset($request->partner) && $request->partner) {
			$udin_list = $udin_list->where('parner_name',$request->partner);
		}
		if (isset($request->date_range) && $request->date_range) {
			// only attempt parsing when date_range is active and at least one filter exists
			$fromCarbon = null;
			$toCarbon   = null;			
			
			// I'm using 'filter_from' and 'filter_to' (change if your form uses different names).
			if ($request->filled('filter_from')) {
				$fromCarbon = Carbon::createFromFormat('d/m/Y', trim($request->input('filter_from')))->startOfDay();
			}
			if ($request->filled('filter_to')) {
				$toCarbon = Carbon::createFromFormat('d/m/Y', trim($request->input('filter_to')))->endOfDay();
			}		
			
			// If only one provided, treat as single-day range
			/*if ($fromCarbon && ! $toCarbon) {
				$toCarbon = (clone $fromCarbon)->endOfDay();
			} elseif ($toCarbon && ! $fromCarbon) {
				$fromCarbon = (clone $toCarbon)->startOfDay();
			}		*/	

			// If date_range type 3 => apply udin_gen_date filter
			// If date_range type 8 => apply date_of_report filter
			
			$dbFields = array('3' =>'udin_gen_date', '8' =>'date_of_report');
			if (array_key_exists($request->date_range, $dbFields)) {
				$field = $dbFields[$request->date_range];
				// both from & to → inclusive between (use dates only)
				if ($fromCarbon && $toCarbon) {
					$udin_list = $udin_list->whereRaw(
						"TRIM({$field}) <> '' 
						 AND STR_TO_DATE(TRIM({$field}), '%d/%m/%Y') BETWEEN ? AND ?",
						[$fromCarbon->format('Y-m-d'), $toCarbon->format('Y-m-d')]
					);
				}
				// only from → all records from that date onwards (inclusive)
				elseif ($fromCarbon && ! $toCarbon) {
					$udin_list = $udin_list->whereRaw(
						"TRIM({$field}) <> '' 
						 AND STR_TO_DATE(TRIM({$field}), '%d/%m/%Y') >= ?",
						[$fromCarbon->format('Y-m-d')]
					);
				}
				// only to → all records up to that date (inclusive)
				elseif ($toCarbon && ! $fromCarbon) {
					$udin_list = $udin_list->whereRaw(
						"TRIM({$field}) <> '' 
						 AND STR_TO_DATE(TRIM({$field}), '%d/%m/%Y') <= ?",
						[$toCarbon->format('Y-m-d')]
					);
				}
			}
			
			// If date_range type 9 => apply revoke_date filter
			if ($request->date_range == 9) {
				// both from & to → inclusive between (use dates only)
				if ($fromCarbon && $toCarbon) {
					$udin_list = $udin_list->whereRaw(
						"revoke_date IS NOT NULL AND TRIM(revoke_date) <> '' 
						 AND STR_TO_DATE(TRIM(revoke_date), '%d/%m/%Y') BETWEEN ? AND ?",
						[$fromCarbon->format('Y-m-d'), $toCarbon->format('Y-m-d')]
					);
				}
				// only from → all records from that date onwards (inclusive)
				elseif ($fromCarbon && ! $toCarbon) {
					$udin_list = $udin_list->whereRaw(
						"revoke_date IS NOT NULL AND TRIM(revoke_date) <> '' 
						 AND STR_TO_DATE(TRIM(revoke_date), '%d/%m/%Y') >= ?",
						[$fromCarbon->format('Y-m-d')]
					);
				}
				// only to → all records up to that date (inclusive)
				elseif ($toCarbon && ! $fromCarbon) {
					$udin_list = $udin_list->whereRaw(
						"revoke_date IS NOT NULL AND TRIM(revoke_date) <> '' 
						 AND STR_TO_DATE(TRIM(revoke_date), '%d/%m/%Y') <= ?",
						[$toCarbon->format('Y-m-d')]
					);
				}
			}
			

			// --- NEW: created_on case (date_range == 4) ---
			// created_on is stored as 'yyyy-mm-dd H:i:s' (DATETIME)
			if ($request->date_range == 11 || $request->date_range == 12) {
				if ($request->date_range == 11) { $field = 'created_on'; }
				if ($request->date_range == 12) { $field = 'updated_on'; }
				// both from & to → full range
				if ($fromCarbon && $toCarbon) {
					$fromDateTime = $fromCarbon->copy()->startOfDay()->toDateTimeString();
					$toDateTime   = $toCarbon->copy()->endOfDay()->toDateTimeString();
					
					if ($field == 'updated_on') {
						$udin_list = $udin_list->whereNotNull('updated_on');
					}
					
					$udin_list = $udin_list->whereBetween($field, [$fromDateTime, $toDateTime]);
				}

				// only from → created_on / update_on >= from
				elseif ($fromCarbon && !$toCarbon) {
					$fromDateTime = $fromCarbon->copy()->startOfDay()->toDateTimeString();
					if ($field == 'updated_on') {
						$udin_list = $udin_list->whereNotNull('updated_on');
					}
					$udin_list = $udin_list->where($field, '>=', $fromDateTime);
				}

				// only to → created_on / update_on <= to
				elseif ($toCarbon && !$fromCarbon) {
					$toDateTime = $toCarbon->copy()->endOfDay()->toDateTimeString();
					if ($field == 'updated_on') {
						$udin_list = $udin_list->whereNotNull('updated_on');
					}
					$udin_list = $udin_list->where($field, '<=', $toDateTime);
				}
			}
			
		}
		if (isset($request->who_revoked) && $request->who_revoked) {
			$udin_list = $udin_list->whereNotNull('revoke_email')->where('revoke_email',$request->who_revoked);
		}		
		//echo $udin_list->toSql(); exit();
		$params['udin_list'] = $udin_list->get();
		return View::make('udin_tracker.table', $params);
	}
}