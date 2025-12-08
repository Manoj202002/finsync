<?php
namespace App\Http\Controllers\Front\Client\books_personal\insurance;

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
use App\Services\AssesseesService;
use App\Services\InsuranceService;
use App\Services\FinancialsService;
use App\Services\LifeInsStatementService;
use Illuminate\Support\Str;

class LifeController extends BaseController {

	public $user;
	
    public function __construct(AssesseesService $assesseesService, 
								InsuranceService $insuranceService, 
								FinancialsService $financialsService,
								LifeInsStatementService $lifeInsStatementService) {
		$this->middleware('auth:web');
		// This middleware runs AFTER auth, so user is available
		$this->middleware(function ($request, $next) {
			$this->user = Auth::user();
			return $next($request);
		});
		$this->assesseesService = $assesseesService;
		$this->insuranceService = $insuranceService;
		$this->financialsService = $financialsService;
		$this->lifeInsStatementService = $lifeInsStatementService;
    }
	
	public function life_insurance ($assessee_id = NULL, $assessee_group_code = NULL) {
		$params = array();
		$params['title'] = "ITAAPP - Life Insurance Information";
		
		$role = $this->user->role_name;
		
		if ($role === 'assessee') {
			$assessee_group_code = $this->user->assessee_group;

			// get group members (pluck assessee_id)
			$group_members = $this->assesseesService->assesseeGroupMembersById($assessee_group_code);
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
		
        $params['assesseeInfo'] = $this->assesseesService->getAssesseeInfo($assessee_id); 
        $params['list_life_insurance'] = $this->insuranceService->listLifeInsurance($assessee_id); 
        $params['bankslist'] = $this->financialsService->insuranceList(); 
        $params['active_inactive_status_block'] = $this->assesseesService->activeInactiveStatusBlock($assessee_id); 

		return view('clients.books_personal.insurance.life_insurance.index',$params);
	}
	
	public function add_policy (Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
        // Prepare data (store date-like fields as plain strings)
        $data = [
            'assessee_id'        => $request->input('assessee_id'),
            'policy_number'      => trim($request->input('policy_number', '')),
            'insurer_name'       => trim($request->input('insurer_name', '')),
            'alias_insurer_name' => $request->input('insurer_name') === 'Others'
                                   ? trim($request->input('alias_insurer_name', ''))
                                   : trim($request->input('insurer_name', '')),
            'policyholder_name'  => trim($request->input('policyholder_name', '')),

            // store as-is (varchar)
            'from'               => trim($request->input('from', '')),
            'to'                 => trim($request->input('to', '')),
            'date_inactive'      => trim($request->input('date_inactive', '')),
            'date_reactive'      => trim($request->input('date_reactive', '')),

            'sum_assured'        => $request->input('sum_assured'),
            'amount_of_premium'  => $request->input('amount_of_premium'),
            'premium_frequency'  => trim($request->input('premium_frequency', '')),
            'is_inactive'        => $request->input('is_inactive')
        ];

        $insertedId = DB::table('assessee_life_insurance_info')->insertGetId($data);

        if ($insertedId) {
            return redirect("insurance/life_insurance/{$data['assessee_id']}")->with('SUCC','Policy added successfully');
        }
		
        return redirect("insurance/life_insurance/{$data['assessee_id']}")->with('ERROR','Something wrong');
	}
	
	public function life_insurance_details ($assessee_id = null, $policy_id = null) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		$params = array();
		$params['title'] = "ITAAPP - Life Insurance Information";
		$role = $this->user->role_name;
		
		if ($role === 'assessee') {
			$assessee_group_code = $this->user->assessee_group;

			// get group members (pluck assessee_id)
			$group_members = $this->assesseesService->assesseeGroupMembersById($assessee_group_code);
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
		
        $params['assesseeInfo'] = $this->assesseesService->getAssesseeInfo($assessee_id);
		$params['life_insurance_Info'] = $this->insuranceService->getLifeInsuranceById($assessee_id, $policy_id);
		$params['life_ins_doc_Info'] = $this->insuranceService->getLifeInsDocInfo($assessee_id, $policy_id);
		//$params['bankslist'] = $this->financialsService->bankList();
		$params['bankslist'] = $this->financialsService->insuranceList(); /*Added for Edit Policy*/		
        $params['active_inactive_status_block'] = $this->assesseesService->activeInactiveStatusBlock($assessee_id);

		return view('clients.books_personal.insurance.life_insurance.detail', $params);		
	}
	
	public function life_ins_doc_upload(Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
        $assessee_id = $request->input('assessee_id');
        $life_insurance_sys_id = $request->input('life_insurance_sys_id');
        $life_ins_doc_type = $request->input('life_ins_doc_type');

        // get assessee info (array/object with client_id and assessee_group_code)
        $assesseeInfo = $this->assesseesService->getAssesseeInfo($assessee_id);
        if ($assesseeInfo->isEmpty()) {
            Session::flash('bus_doc_error', 'Assessee not found');
            return redirect()->route('client.life_insurance_details', [$assessee_id, $life_insurance_sys_id])->with('ERROR','Assessee not found');
        }		
		
        // Assuming single result (like your original code)
        $info = $assesseeInfo[0];
        $assessee_group_code = $info->assessee_group_code;
        $client_id = $info->client_id;

        // get life insurance row
        $rc_dp_acc_Info = $this->insuranceService->getLifeInsuranceById($assessee_id, $life_insurance_sys_id);
        if ($rc_dp_acc_Info->isEmpty()) {
            Session::flash('bus_doc_error', 'Policy not found');
            return redirect()->route('client.life_insurance_details', [$assessee_id, $life_insurance_sys_id])->with('ERROR','Policy not found');
        }
        $row = $rc_dp_acc_Info[0];		
		
        // Build bank label the same way: alias_insurer_name - xxxx + last5(policy_number)
        $bank_name = $row->alias_insurer_name ?? $row->insurer_name ?? 'Unknown';
        $acc_num = $row->policy_number ?? '';
        $digit = 'xxxx';
        $digit2 = substr($acc_num, -5);
        $digit3 = $digit . $digit2;
        $bank = $bank_name . " - " . $digit3;	

        // Build storage path (public disk)
        $uploadPath = 'uploads/' . $assessee_group_code . '/' . $client_id
            . '/2 - Insurance Policies/A1 - Life Insurance Documents/' . $bank;

        // Ensure directories exist on public disk
        if (!Storage::disk('public')->exists($uploadPath)) {
            Storage::disk('public')->makeDirectory($uploadPath, 0775, true);
        }

        // handle upload
        $file = $request->file('userfile');	

        // sanitize/unique filename - you can change as desired
        //$filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', $file->getClientOriginalName());
		$filename = time() . '_' . Str::random(6) . '_' . preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', $file->getClientOriginalName());


        try {
            // store in storage/app/public/uploads/...
            $storedPath = $file->storeAs($uploadPath, $filename, 'public'); // returns path relative to disk root

            // Prepare DB data
            $data = [
                'assessee_id' => $assessee_id,
                'life_insurance_sys_id' => $life_insurance_sys_id,
                'life_ins_doc_type' => $life_ins_doc_type,
                'life_ins_doc_name' => $filename,
                // store a path that your app can later use with asset('storage/...') or Storage::url(...)
                'upload_path' => $storedPath,
            ];

            // Insert to DB (Query Builder)
			$insertedId = DB::table('life_insurance_documents')->insertGetId($data);

			if ($insertedId) {
				return redirect()->route('client.life_insurance_details', [$assessee_id, $life_insurance_sys_id])->with('SUCC', 'Document Added');
			} else {
				return redirect()->route('client.life_insurance_details', [$assessee_id, $life_insurance_sys_id])->with('ERROR', 'Something wrong');
			}

        } catch (\Exception $e) {
             return redirect()->route('client.life_insurance_details', [$assessee_id, $life_insurance_sys_id])->with('ERROR', $e->getMessage());
        }		
	}
	
	public function delete_life_doc($id)	{
		
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$document = DB::table('life_insurance_documents')->where('life_ins_doc_id', $id)->first();
		
		if (!$document) {
			return redirect()->back()->with('ERROR', 'Document not found.');
		}
		
		if (!empty($document->upload_path) && Storage::disk('public')->exists($document->upload_path)) {
			Storage::disk('public')->delete($document->upload_path);
		}
		
		DB::table('life_insurance_documents')->where('life_ins_doc_id', $id)->delete();

		return redirect()->route('client.life_insurance_details', [$document->assessee_id, $document->life_insurance_sys_id])->with('SUCC', 'Document Deleted');
	}	
	
	public function transactions ($assessee_id = null, $bank_acc_id = null) {

		
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$params = array();
		$params['title'] = "ITAAPP - Life Insurance Statement Information";
		$role = $this->user->role_name;
		
		if ($role === 'assessee') {
			$assessee_group_code = $this->user->assessee_group;

			// get group members (pluck assessee_id)
			$group_members = $this->assesseesService->assesseeGroupMembersById($assessee_group_code);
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
		
		$fin_year = Session::get('fin_year');
		
        $params['assesseeInfo'] = $this->assesseesService->getAssesseeInfo($assessee_id);
        $params['life_insurance_Info'] = $this->insuranceService->getLifeInsuranceById($assessee_id, $bank_acc_id); 

        $params['list_bank_statements'] = $this->lifeInsStatementService->listBankStatements($assessee_id, $bank_acc_id, $fin_year);

        $params['active_inactive_status_block'] = $this->assesseesService->activeInactiveStatusBlock($assessee_id);

		//Added for Edit Policy Modal
		$params['bankslist'] = $this->financialsService->insuranceList();

        return view('clients.books_personal.insurance.life_insurance.transactions', $params);
	}
	
	
	public function add_life_ins_statement(Request $request) {
		// Auth + status check
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}

		// Basic validation (adjust rules as needed)
		/*$validator = Validator::make($request->all(), [
			'assessee_id' => 'required|integer',
			'life_insurance_sys_id' => 'required|integer',
			'fin_year' => 'required|string',
			'term' => 'required|string',
			'is_prior' => 'nullable',
			'desc' => 'nullable|string',
			'start' => 'nullable|date',
			'end' => 'nullable|date',
			'userfile.*' => 'sometimes|file|mimes:jpg,png,pdf,xlsx,xls,csv,txt,doc,docx|max:5120' // 5MB
		]);
		if ($validator->fails()) {
			return back()->withErrors($validator)->withInput();
		}*/

		// Build $data for life_ins_statements table
		$term = $request->input('term');
		$data = [
			'assessee_id' => $request->input('assessee_id'),
			'life_insurance_sys_id' => $request->input('life_insurance_sys_id'),
			'fin_year' => $request->input('fin_year'),
			'term' => $term
		];

		// map standard terms or handle custom
		if ($term === "Q1 (Apr - Jun)") {
			$data['period'] = "Apr - Jun";
		} elseif ($term === "Q2 (Jul - Sep)") {
			$data['period'] = "Jul - Sep";
		} elseif ($term === "Q3 (Oct - Dec)") {
			$data['period'] = "Oct - Dec";
		} elseif ($term === "Q4 (Jan - Mar)") {
			$data['period'] = "Jan - Mar";
		} elseif ($term === "Custom") {
			$start = $request->input('start');
			$end = $request->input('end');
			$data['start_date'] = $start;
			$data['end_date'] = $end;
			$data['period'] = $start . ' - ' . $end;
		} else {
			// if period array is provided (like previous CI code)
			$periodInput = $request->input('period', null);
			if (is_array($periodInput)) {
				$periods = [];
				foreach ($periodInput as $p) {
					if (is_array($p) && isset($p['name'])) $periods[] = $p['name'];
					elseif (is_string($p)) $periods[] = $p;
				}
				if (!empty($periods)) $data['period'] = implode(', ', $periods);
			}
		}

		// prior flag handling
		if ($request->filled('is_prior')) {
			$data['is_prior'] = $request->input('is_prior');
			$data['prior_desc'] = $request->input('desc');
		}

		// Start DB transaction
		DB::beginTransaction();
		try {
			// Insert statement and get ID
			$lifeInsStatementId = DB::table('life_ins_statements')->insertGetId($data);
			if (! $lifeInsStatementId) {
				throw new \Exception('Statement add failed.');
			}

			$uploadRecords = [];

			// If files present, prepare to store them in storage/app/public/uploads/...
			if ($request->hasFile('userfile')) {
				// Fetch assessee info (single row expected)
				$assessee_id = $request->input('assessee_id');
				$assesseeInfo = $this->assesseesService->getAssesseeInfo($assessee_id);

				if ($assesseeInfo->isEmpty()) throw new \Exception('Assessee not found.');

				$assessee_group_code = $assesseeInfo->first()->assessee_group_code;
				$client_id = $assesseeInfo->first()->client_id;

				// Get policy info
				$policyId = $request->input('life_insurance_sys_id');
				$policy = $this->insuranceService->getLifeInsuranceById($assessee_id, $policyId);
				if ($policy->isEmpty()) throw new \Exception('Insurance policy not found.');

				$bankName = $policy->first()->alias_insurer_name ?? $policy->first()->insurer_name ?? 'Unknown';
				$accNum = $policy->first()->policy_number ?? '';
				$masked = 'xxxx' . substr($accNum, -5);
				$bankFolder = $bankName . ' - ' . $masked;
				$finYear = $request->input('fin_year');

				// Build base path using forward slashes (Laravel-compatible)
				$basePath = "uploads/{$assessee_group_code}/{$client_id}/2 - Insurance Policies/A2 - Life Insurance Premium/{$finYear}/{$bankFolder}";

				// Loop files and store using Storage disk 'public'
				foreach ($request->file('userfile') as $file) {
					if (! $file->isValid()) {
						throw new \Exception('One of the uploaded files is invalid.');
					}

					// generate safe/unique filename
					$original = $file->getClientOriginalName();
					$filename = time() . '_' . Str::random(6) . '_' . preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', $file->getClientOriginalName());

					// Store file in storage/app/public/{basePath}/{filename}
					Storage::disk('public')->putFileAs($basePath, $file, $filename);

					// public-accessible path will be /storage/...
					//$publicPath = "storage/{$basePath}/{$filename}";
					$upload_path = "{$basePath}/{$filename}";

					$uploadRecords[] = [
						'life_insurance_sys_id' => $policyId,
						'assessee_id' => $assessee_id,
						'life_ins_statement_id' => $lifeInsStatementId,
						'doc_name' => $filename,
						'upload_path' => $upload_path
					];
				} // end foreach files
			} // end if hasFile

			// Insert all file records (if any) into correct table
			if (! empty($uploadRecords)) {
				$inserted = DB::table('life_ins_stmt_documents')->insert($uploadRecords);
				if (! $inserted) throw new \Exception('Files uploaded failed.');
			}

			DB::commit();

			//Session::flash('acc_success', 'Statement and files uploaded successfully.');
			return redirect()->route('client.life_insurance.transactions', [
				'assessee_id' => $data['assessee_id'],
				'bank_id' => $data['life_insurance_sys_id'],
			])->with('SUCC','Statement and files uploaded successfully');
		} catch (\Exception $e) {
			DB::rollBack();
			// If statement was inserted but an error occurred later you'll still see the error,
			// mirror original behavior by giving a useful message.
			//Session::flash('acc_error', $e->getMessage());
			return redirect()->route('client.life_insurance.transactions', [
				'assessee_id' => $data['assessee_id'] ?? null,
				'bank_id' => $data['life_insurance_sys_id'] ?? null,
			])->with('ERROR',$e->getMessage());
		}
	}	
	
	public function get_life_ins_statement_by_id($id){

		$statement = DB::table('life_ins_statements')->where("life_ins_statement_id", $id)->get();

		if ($statement->isEmpty()) {
			return response()->json(['success' => false, 'message' => 'Statement not found'], 404);
		}
		
		return response()->json([
			'success' => true,
			//'data' => $statement->map(function($item) { return (array) $item; })
			'data' => (array) $statement[0]
		]);
	}	
	
	
	public function get_life_ins_all_stmnt(Request $request)	{

		$finYear   = Session::get('fin_year');;
		$assesseeId = $request->input('assessee_id');
		$bankAccId  = $request->input('bank_acc_id');

		// adjust table name if different
		$periods = DB::table('life_ins_statements')
			->where('assessee_id', $assesseeId)
			->where('life_insurance_sys_id', $bankAccId)
			->where('fin_year', $finYear)
			->pluck('period'); // returns a Collection of period strings

		// split by comma, trim each part, flatten to single array
		$totPeriodValArray = $periods
			->flatMap(function ($period) {
				if ($period === null || $period === '') {
					return [];
				}
				// split on comma, allow both ", " and "," and trim whitespace
				return array_map('trim', explode(',', $period));
			})
			->filter()   // remove empty strings if any
			->values()   // reindex numeric keys
			->all();     // get plain array

		return response()->json($totPeriodValArray);
	}	
	
	public function edit_life_ins_statement(Request $request)	{	
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
        // Build $data array
        $data = [];
        $data['life_ins_statement_id'] = $request->input('life_ins_statement_id');
        $data['assessee_id'] = $request->input('assessee_id');
        $data['life_insurance_sys_id'] = $request->input('life_insurance_sys_id');
        $data['fin_year'] = $request->input('fin_year');

        $term = $request->input('term');

        // Map term to period (same branching as your CI code)
        if ($term === "Q1 (Apr - Jun)") {
            $data['term'] = $term;
            $data['period'] = "Apr - Jun";
        } elseif ($term === "Q2 (Jul - Sep)") {
            $data['term'] = $term;
            $data['period'] = "Jul - Sep";
        } elseif ($term === "Q3 (Oct - Dec)") {
            $data['term'] = $term;
            $data['period'] = "Oct - Dec";
        } elseif ($term === "Q4 (Jan - Mar)") {
            $data['term'] = $term;
            $data['period'] = "Jan - Mar";
        } elseif ($term === "Custom") {
            $data['term'] = $term;
            $start = $request->input('start');
            $end = $request->input('end');
            $data['start_date'] = $start;
            $data['end_date'] = $end;
            $data['period'] = ($start ?? '') . ' - ' . ($end ?? '');
        } else {
            // If your form sends month checkboxes rather than term, you can skip here.
            $data['term'] = $term;
        }

        // Handle prior-year flag or assemble period from period[][name]
        if ($request->input('is_prior') == '1' || $request->has('is_prior') && $request->input('is_prior') == 1) {
            $data['is_prior'] = 1;
            $data['prior_desc'] = $request->input('desc');
            // If you want to unset period when prior, you may:
            // $data['period'] = null;
        } else {
            // Expecting period as array like: [['name' => 'April'], ['name' => 'May'], ...]
            $periodInput = $request->input('period', []);
            if (is_array($periodInput) && !empty($periodInput)) {
                $periods = [];
                foreach ($periodInput as $p) {
                    // Support both ['name' => 'April'] and 'April' (defensive)
                    if (is_array($p) && isset($p['name'])) {
                        $periods[] = $p['name'];
                    } elseif (is_string($p)) {
                        $periods[] = $p;
                    }
                }
                $data['period'] = implode(', ', $periods);
            }
        }

        // Perform update using Query Builder
        try {
            $updated = DB::table('life_ins_statements')
                ->where('life_ins_statement_id', $data['life_ins_statement_id'])
                ->update($data);

            // DB::update returns number of affected rows; for parity with your CI returning TRUE,
            // consider success if no exception thrown.
            if ($updated !== false) {
                //session()->flash('acc_success', 'Statement Updated.');
                $redirectUrl = url("/insurance/transactions/{$data['assessee_id']}/{$data['life_insurance_sys_id']}");
                return redirect($redirectUrl)->with('SUCC','Statement Updated');
            } else {
                //session()->flash('acc_error', 'Something wrong.');
                $redirectUrl = url("/insurance/transactions/{$data['assessee_id']}/{$data['life_insurance_sys_id']}");
                return redirect($redirectUrl)->with('ERROR','Something wrong');
            }
        } catch (\Exception $e) {
            // Log exception if you want: \Log::error($e->getMessage());
            //session()->flash('acc_error', 'Something wrong. ' . $e->getMessage());
            $redirectUrl = url("/insurance/transactions/{$data['assessee_id']}/{$data['life_insurance_sys_id']}");
            return redirect($redirectUrl)->with('ERROR','Something wrong');
        }		
	}
	
	public function get_life_ins_stmnt_doc(Request $request){
		$stmnt_id = $request->stmnt_id;

		$params['documents'] = DB::table('life_ins_stmt_documents')
								->select('life_ins_stmt_doc_id', 'doc_name', 'assessee_id', 'upload_path', 'life_ins_statement_id', 'life_insurance_sys_id')
								->where('life_ins_statement_id', $stmnt_id)
								->get();
		$params['is_act_r_nt'] = $request->is_act_r_nt;
		return View::make('clients.books_personal.insurance.life_insurance.transaction_docs', $params);
	}	
	
    public function life_ins_add_stmnt_doc(Request $request)    {
        // Auth + status check (approximate equivalent of your CI checks)
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}

        // Validate incoming request (basic)
        /*$request->validate([
            'assessee_id' => 'required|integer',
            'life_insurance_sys_id' => 'required|integer',
            'life_ins_statement_id' => 'required|integer',
            'fin_year' => 'required|string',
            'userfile.*' => 'file|mimes:jpg,jpeg,png,pdf,xlsx,xls,csv,txt,doc,docx|max:5120'
        ]);*/

        $assessee_id = $request->input('assessee_id');
        $bank_acc_id = $request->input('life_insurance_sys_id');
        $bank_acc_statement_id = $request->input('life_ins_statement_id');
        $fin_year = $request->input('fin_year');

        $files = $request->file('userfile');
        if (empty($files) || count($files) === 0) {
            // nothing uploaded — redirect back (matching original behaviour which continued anyway)
            return redirect("/insurance/transactions/{$assessee_id}/{$bank_acc_id}");
        }

        // Get assessee info (converted from CI model)
        $assesseeInfo = $this->assesseesService->getAssesseeInfo($assessee_id);
        if ($assesseeInfo->isEmpty()) {
            return redirect("/insurance/transactions/{$assessee_id}/{$bank_acc_id}")->with('ERROR','Assessee not found');
        }

        // pick fields (original loop used first row)
        $assessee_group_code = $assesseeInfo->first()->assessee_group_code;
        $client_id = $assesseeInfo->first()->client_id;

        // Get bank/account info
        $bankAccInfo = $this->insuranceService->getLifeInsuranceById($assessee_id, $bank_acc_id);
        if ($bankAccInfo->isEmpty()) {
            return redirect("/insurance/transactions/{$assessee_id}/{$bank_acc_id}")->with('ERROR','Policy not found');
        }

        // original logic to build bank label: alias_insurer_name + " - xxxx" + last 5 chars of policy number
        $bank_name = $bankAccInfo->first()->alias_insurer_name ?? $bankAccInfo->first()->insurer_name ?? 'Unknown';
        $acc_num = $bankAccInfo->first()->policy_number ?? '';
        $digit2 = substr($acc_num, -5);
        $digit3 = 'xxxx' . $digit2;
        $bank = $bank_name . " - " . $digit3;

        // Build upload path relative to storage/app/public
        $relativePath = "uploads/{$assessee_group_code}/{$client_id}/2 - Insurance Policies/A2 - Life Insurance Premium/{$fin_year}/{$bank}";

        // Ensure directory exists in storage disk 'public'
        if (!Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->makeDirectory($relativePath);
        }

        $uploadData = [];
        foreach ($files as $file) {
            if ($file->isValid()) {
                // Use original filename; you could add timestamp or unique id to avoid collisions
                //$originalName = $file->getClientOriginalName();
				$originalName = time() . '_' . Str::random(6) . '_' . preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', $file->getClientOriginalName());
                // store in storage/app/public/<relativePath>
                $storedPath = $file->storeAs($relativePath, $originalName, 'public'); // returns path relative to disk root

                // saved path on disk: storage/app/public/<storedPath>
                // public URL: Storage::url($storedPath) => /storage/uploads/...
                $uploadData[] = [
                    'life_insurance_sys_id' => $bank_acc_id,
                    'assessee_id' => $assessee_id,
                    'life_ins_statement_id' => $bank_acc_statement_id,
                    'doc_name' => $originalName,
                    'upload_path' => $storedPath, // keep relative path; change to Storage::url($storedPath) if you prefer full URL
                ];
            } else {
                // If one file failed, replicate CI behaviour and flash error + redirect
                //session()->flash('acc_error', 'One of the uploaded files is invalid.');
                return redirect("/insurance/transactions/{$assessee_id}/{$bank_acc_id}")->with('ERROR','One of the uploaded files is invalid');
            }
        }

        // Insert into DB (batch insert)
        try {
            if (!empty($uploadData)) {
                DB::table('life_ins_stmt_documents')->insert($uploadData);
                session()->flash('acc_success', 'Files uploaded successfully.');
                return redirect("/insurance/transactions/{$assessee_id}/{$bank_acc_id}")->with('SUCC','Files uploaded successfully');
            } else {
                session()->flash('acc_error', 'No files to upload.');
                return redirect("/insurance/transactions/{$assessee_id}/{$bank_acc_id}")->with('ERROR','No files to upload');
            }
        } catch (\Exception $e) {
            // log exception as needed
            return redirect("/insurance/transactions/{$assessee_id}/{$bank_acc_id}")->with('ERROR','Something went wrong while saving records');
        }
    }	
	
	public function life_ins_doc_delete($id)	{
		
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$document = DB::table('life_ins_stmt_documents')->where('life_ins_stmt_doc_id', $id)->first();
		
		if (!$document) {
			return redirect()->back()->with('ERROR', 'Document not found.');
		}
		
		if (!empty($document->upload_path) && Storage::disk('public')->exists($document->upload_path)) {
			Storage::disk('public')->delete($document->upload_path);
		}
		
		DB::table('life_ins_stmt_documents')->where('life_ins_stmt_doc_id', $id)->delete();

		return redirect()->route('client.life_insurance.transactions', [$document->assessee_id, $document->life_insurance_sys_id])->with('SUCC', 'File Deleted');
	}	
	
	public function update_policy(Request $request, $assessee_id, $policy_id){
		// access check (same pattern you used elsewhere)
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}

		// Basic validation rules
		/*$rules = [
			'policy_number'      => 'required|string|max:255',
			'insurer_name'       => 'required|string|max:255',
			'policyholder_name'  => 'required|string|max:255',
			'from'               => 'nullable|string|max:50',
			'to'                 => 'nullable|string|max:50',
			'date_inactive'      => 'nullable|string|max:50',
			'date_reactive'      => 'nullable|string|max:50',
			'sum_assured'        => 'nullable|numeric',
			'amount_of_premium'  => 'nullable|numeric',
			'premium_frequency'  => 'nullable|string|max:100',
			'is_inactive'        => 'required|in:Yes,No'
		];

		$validator = Validator::make($request->all(), $rules);

		if ($validator->fails()) {
			return redirect()->back()
				->withErrors($validator)
				->withInput()
				->with('ERROR', 'Validation failed');
		}*/

		// Prepare data exactly as insert code did
		$insurer = $request->input('insurer_name');
		$alias = trim($request->input('alias_insurer_name', ''));

		// If insurer is 'Others', use alias as alias_insurer_name and insurer_name as 'Others'
		// Otherwise alias_insurer_name should store the insurer name (to keep consistency with earlier logic)
		$alias_insurer_name = ($insurer === 'Others' ? $alias : $insurer);

		$data = [
			'policy_number'      => trim($request->input('policy_number')),
			'insurer_name'       => $insurer,
			'alias_insurer_name' => $alias_insurer_name,
			'policyholder_name'  => trim($request->input('policyholder_name')),
			'from'               => trim($request->input('from', '')),
			'to'                 => trim($request->input('to', '')),
			'date_inactive'      => trim($request->input('date_inactive', '')),
			'date_reactive'      => trim($request->input('date_reactive', '')),
			'sum_assured'        => $request->input('sum_assured') !== null ? $request->input('sum_assured') : null,
			'amount_of_premium'  => $request->input('amount_of_premium') !== null ? $request->input('amount_of_premium') : null,
			'premium_frequency'  => trim($request->input('premium_frequency', '')),
			'is_inactive'        => $request->input('is_inactive')
		];

		try {
			$updated = DB::table('assessee_life_insurance_info')
				->where('life_insurance_sys_id', $policy_id)
				->where('assessee_id', $assessee_id)
				->update($data);

			if ($updated) {
				return redirect()->back()->with('SUCC', 'Policy updated successfully');
			} else {
				// if nothing changed, still consider success or notify
				return redirect()->back()->with('SUCC', 'No changes detected or update not required');
			}
		} catch (\Exception $e) {
			// log if you want: \Log::error($e);
			return redirect()->back()->with('ERROR', 'Something went wrong while updating the policy');
		}
	}
}