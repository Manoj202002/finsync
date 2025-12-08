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
use App\Services\LoanInsStatementService;
use Illuminate\Support\Str;

class LoanController extends BaseController {

	public $user;
	
    public function __construct(AssesseesService $assesseesService, 
								InsuranceService $insuranceService, 
								FinancialsService $financialsService,
								LifeInsStatementService $lifeInsStatementService,
								LoanInsStatementService $loanInsStatementService) {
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
		$this->loanInsStatementService = $loanInsStatementService;
    }
	
	public function loan_insurance ($assessee_id = NULL, $assessee_group_code = NULL) {
		$params = array();
		$params['title'] = "ITAAPP - Loans against Insurance";
		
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
		$params['list_loans_on_life_insurance'] = $this->insuranceService->listLoansOnLifeInsurance($assessee_id);
        $params['bankslist'] = $this->financialsService->loansBanklist();
        $params['active_inactive_status_block'] = $this->assesseesService->activeInactiveStatusBlock($assessee_id);

		return view('clients.books_personal.insurance.loan_insurance.index',$params);
	}
	
	public function add_loan (Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
        // Pull inputs (true in CI was for xss cleaning; Laravel automatically handles input)
        $assesseeId = $request->input('assessee_id');
        $loanPolicyNumber = $request->input('loan_policy_number');
        $loanInsurerName = $request->input('loan_insurer_name');
        $loanPolicyholderName = $request->input('loan_policyholder_name');
        $dateOfAvailing = $request->input('date_of_availing');
        $dateOfSettlement = $request->input('date_of_settlement');

        // Determine alias insurer name (same logic as CI)
        if ($loanInsurerName === 'Others') {
            $loanAliasInsurerName = $request->input('loan_alias_insurer_name');
        } else {
            $loanAliasInsurerName = $loanInsurerName;
        }

        // Build data array similar to CI
        $data = [
            'assessee_id'               => $assesseeId,
            'loan_policy_number'        => $loanPolicyNumber,
            'loan_insurer_name'         => $loanInsurerName,
            'loan_alias_insurer_name'   => $loanAliasInsurerName,
            'loan_policyholder_name'    => $loanPolicyholderName,
            'date_of_availing'          => $dateOfAvailing,
            'date_of_settlement'        => $dateOfSettlement
        ];

        // Insert using Query Builder and get inserted id
        $insertedId = DB::table('assessee_loans_on_life_insurance_info')->insertGetId($data);

        if ($insertedId) {
            return redirect()->to("/insurance/loan_insurance/{$assesseeId}")->with('SUCC','Loan added successfully');
        } else {
            return redirect()->to("/insurance/loan_insurance/{$assesseeId}")->with('ERROR','Something wrong');
        }		
	}
	
	public function loan_details ($assessee_id = null, $loan_id = null) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}	
		
		$params = array();
		$params['title'] = "ITAAPP - Loans against Insurance";
		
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
		$params['loans_on_insurance_Info'] = $this->insuranceService->getLoansOnLifeInsuranceById($assessee_id, $loan_id);
        $params['loan_ins_doc_Info'] = $this->insuranceService->getLoansInsDocInfo($assessee_id, $loan_id);
        $params['active_inactive_status_block'] = $this->assesseesService->activeInactiveStatusBlock($assessee_id);
		$params['bankslist'] = $this->financialsService->loansBanklist();
		
		return view('clients.books_personal.insurance.loan_insurance.detail',$params);
	}
	
	public function loan_doc_upload (Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$assesseeId = $request->assessee_id;
		$policyId = $request->loans_on_insurance_sys_id;

		// fetch assessee details
		$assesseeInfo = $this->assesseesService->getAssesseeInfo($assesseeId);
		if ($assesseeInfo->isEmpty()) {
			return redirect()->route('client.loan_details', [$assessee_id, $policyId])->with('ERROR','Assessee not found');
		}

		$assesseeGroup = $assesseeInfo[0]->assessee_group_code;
		$clientId      = $assesseeInfo[0]->client_id;

		// fetch policy details
		$policyInfo = $this->insuranceService->getLoansOnLifeInsuranceById($assesseeId, $policyId);
		if ($policyInfo->isEmpty()) {
			return redirect()->route('client.loan_details', [$assesseeId, $policyId])->with('ERROR','Policy not found');
		}

		// masked folder name
		$insurer = $policyInfo[0]->loan_alias_insurer_name;
		$accNum  = $policyInfo[0]->loan_policy_number;
		$masked  = 'xxxx' . substr($accNum, -5); 
		$bankFolder = "{$insurer} - {$masked}";

		// Build storage folder path
		$uploadFolder = "uploads/{$assesseeGroup}/{$clientId}/2 - Insurance Policies/B1 - Loan Documents and History/{$bankFolder}";

		// validate file
		/*$request->validate([
			'userfile' => 'required|file|max:5120|mimes:jpg,png,pdf,xlsx,xls,csv,txt,doc,docx'
		]);*/

		$file = $request->file('userfile');

		// Create a unique filename
		$filename = time() . '_' . Str::random(6) . '_' . preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', $file->getClientOriginalName());

        try {
            // store in storage/app/public/uploads/...
            $storedPath = $file->storeAs($uploadFolder, $filename, 'public');

            // Prepare DB data
            $data = [
				'assessee_id' => $assesseeId,
				'loans_on_insurance_sys_id' => $policyId,
				'loans_ins_doc_type' => $request->loans_ins_doc_type,
				'loans_ins_doc_name' => $filename,
				'upload_path' => $storedPath,
            ];

            // Insert to DB (Query Builder)
			$insertedId = DB::table('loans_on_insurance_documents')->insertGetId($data);

			if ($insertedId) {
				return redirect()->route('client.loan_details', [$assesseeId, $policyId])->with('SUCC', 'Document Added');
			} else {
				return redirect()->route('client.loan_details', [$assesseeId, $policyId])->with('ERROR', 'Something wrong');
			}

        } catch (\Exception $e) {
             return redirect()->route('client.loan_details', [$assesseeId, $policyId])->with('ERROR', $e->getMessage());
        }		
	}
	
	public function delete_loan_doc($id)	{
		
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$document = DB::table('loans_on_insurance_documents')->where('loans_ins_doc_id', $id)->first();
		
		if (!$document) {
			return redirect()->back()->with('ERROR', 'Document not found.');
		}
		
		if (!empty($document->upload_path) && Storage::disk('public')->exists($document->upload_path)) {
			Storage::disk('public')->delete($document->upload_path);
		}
		
		DB::table('loans_on_insurance_documents')->where('loans_ins_doc_id', $id)->delete();

		return redirect()->route('client.loan_details', [$document->assessee_id, $document->loans_on_insurance_sys_id])->with('SUCC', 'Document Deleted');
	}	
	
	public function update_loan(Request $request, $assesseeId, $loanId){
		// check permission
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}

		// validate - simple example, expand as needed
		/*$this->validate($request, [
			'loan_policy_number' => 'required|string|max:255',
			'loan_insurer_name' => 'required|string',
			'loan_policyholder_name' => 'required|string|max:255',
			'date_of_availing' => 'required|string',
			'date_of_settlement' => 'nullable|string',
		]);*/

		$loanInsurerName = $request->input('loan_insurer_name');
		$loanAliasInsurerName = ($loanInsurerName === 'Others') ? $request->input('loan_alias_insurer_name') : $loanInsurerName;

		$data = [
			'loan_policy_number'      => $request->input('loan_policy_number'),
			'loan_insurer_name'       => $loanInsurerName,
			'loan_alias_insurer_name' => $loanAliasInsurerName,
			'loan_policyholder_name'  => $request->input('loan_policyholder_name'),
			'date_of_availing'        => $request->input('date_of_availing'),
			'date_of_settlement'      => $request->input('date_of_settlement'),
		];

		$updated = DB::table('assessee_loans_on_life_insurance_info')
			->where('loans_on_insurance_sys_id', $loanId)
			->where('assessee_id', $assesseeId)
			->update($data);

		if ($updated !== false) {
			// Success - redirect back to loan detail page
			$assesseeId = $request->input('assessee_id');
			//return redirect()->to("/insurance/loan_details/{$assesseeId}/{$loanId}")->with('SUCC','Loan updated successfully');
			return redirect()->back()->with('SUCC','Loan updated successfully');
		} else {
			//return redirect()->to("/insurance/loan_details/{$assesseeId}/{$loanId}")->with('ERROR','Something went wrong updating loan');
			return redirect()->back()->with('ERROR','Something went wrong updating loan');
		}
	}	
	
	public function transactions($assessee_id = null, $bank_acc_id = null) {
		
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}	
		
		$params = array();
		$params['title'] = "ITAAPP - Loans against Insurance";
		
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
		
        $params['assesseeInfo'] = $this->assesseesService->getAssesseeInfo($assessee_id); // collection
        $params['loans_on_insurance_Info'] = $this->insuranceService->getLoansOnLifeInsuranceById($assessee_id, $bank_acc_id); // collection
        $params['list_bank_statements'] = $this->loanInsStatementService->listBankStatements($assessee_id, $bank_acc_id, $fin_year); // collection
        $params['active_inactive_status_block'] = $this->assesseesService->activeInactiveStatusBlock($assessee_id); // collection
		
		$params['bankslist'] = $this->financialsService->loansBanklist();
		
		return view('clients.books_personal.insurance.loan_insurance.transactions', $params);
		
	}
	
	public function add_loan_ins_statement(Request $request) {
		// Auth + status check
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}

		// Build $data for life_ins_statements table
		$term = $request->input('term');
		$data = [
			'assessee_id' => $request->input('assessee_id'),
			'loans_on_insurance_sys_id' => $request->input('loans_on_insurance_sys_id'),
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
			$loanInsStatementId = DB::table('loan_ins_statements')->insertGetId($data);
			if (! $loanInsStatementId) {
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
				$policyId = $request->input('loans_on_insurance_sys_id');
				$policy = $this->insuranceService->getLoansOnLifeInsuranceById($assessee_id, $policyId);
				if ($policy->isEmpty()) throw new \Exception('Loan not found.');

				$bankName = $policy->first()->loan_alias_insurer_name  ?? $policy->first()->loan_insurer_name ?? 'Unknown';
				$accNum = $policy->first()->loan_policy_number ?? '';
				$masked = 'xxxx' . substr($accNum, -5);
				$bankFolder = $bankName . ' - ' . $masked;
				$finYear = $request->input('fin_year');

				// Build base path using forward slashes (Laravel-compatible)
				$basePath = "uploads/{$assessee_group_code}/{$client_id}/2 - Insurance Policies/B2 - Loan Statements/{$finYear}/{$bankFolder}";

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
						'loans_on_insurance_sys_id' => $policyId,
						'assessee_id' => $assessee_id,
						'loan_ins_statement_id' => $loanInsStatementId,
						'doc_name' => $filename,
						'upload_path' => $upload_path
					];
				} // end foreach files
			} // end if hasFile

			// Insert all file records (if any) into correct table
			if (! empty($uploadRecords)) {
				$inserted = DB::table('loan_ins_stmt_documents')->insert($uploadRecords);
				if (! $inserted) throw new \Exception('Files uploaded failed.');
			}

			DB::commit();

			//Session::flash('acc_success', 'Statement and files uploaded successfully.');
			return redirect()->route('client.loan_insurance.transactions', [
				'assessee_id' => $data['assessee_id'],
				'loan_id' => $data['loans_on_insurance_sys_id'],
			])->with('SUCC','Statement and files uploaded successfully');
		} catch (\Exception $e) {
			DB::rollBack();
			// If statement was inserted but an error occurred later you'll still see the error,
			// mirror original behavior by giving a useful message.
			//Session::flash('acc_error', $e->getMessage());
			return redirect()->route('client.loan_insurance.transactions', [
				'assessee_id' => $data['assessee_id'] ?? null,
				'loan_id' => $data['loans_on_insurance_sys_id'] ?? null,
			])->with('ERROR',$e->getMessage());
		}		
	}
	
	public function get_loan_ins_statement_by_id($id){

		$statement = DB::table('loan_ins_statements')->where("loan_ins_statement_id", $id)->get();

		if ($statement->isEmpty()) {
			return response()->json(['success' => false, 'message' => 'Statement not found'], 404);
		}
		
		return response()->json([
			'success' => true,
			//'data' => $statement->map(function($item) { return (array) $item; })
			'data' => (array) $statement[0]
		]);
	}	
	
	public function get_loan_ins_all_stmnt(Request $request)	{

		$finYear   = Session::get('fin_year');;
		$assesseeId = $request->input('assessee_id');
		$bankAccId  = $request->input('bank_acc_id');

		// adjust table name if different
		$periods = DB::table('loan_ins_statements')
			->where('assessee_id', $assesseeId)
			->where('loans_on_insurance_sys_id', $bankAccId)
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
	
	public function edit_loan_ins_statement(Request $request)	{	
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
        // Build $data array
        $data = [];
        $data['loan_ins_statement_id'] = $request->input('loan_ins_statement_id');
        $data['assessee_id'] = $request->input('assessee_id');
        $data['loans_on_insurance_sys_id'] = $request->input('loans_on_insurance_sys_id');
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
            $updated = DB::table('loan_ins_statements')
                ->where('loan_ins_statement_id', $data['loan_ins_statement_id'])
                ->update($data);

            // DB::update returns number of affected rows; for parity with your CI returning TRUE,
            // consider success if no exception thrown.
            if ($updated !== false) {
                //session()->flash('acc_success', 'Statement Updated.');
                $redirectUrl = url("/insurance/loan_transactions/{$data['assessee_id']}/{$data['loans_on_insurance_sys_id']}");
                return redirect($redirectUrl)->with('SUCC','Statement Updated');
            } else {
                //session()->flash('acc_error', 'Something wrong.');
                $redirectUrl = url("/insurance/loan_transactions/{$data['assessee_id']}/{$data['loans_on_insurance_sys_id']}");
                return redirect($redirectUrl)->with('ERROR','Something wrong');
            }
        } catch (\Exception $e) {
            // Log exception if you want: \Log::error($e->getMessage());
            //session()->flash('acc_error', 'Something wrong. ' . $e->getMessage());
            $redirectUrl = url("/insurance/loan_transactions/{$data['assessee_id']}/{$data['loans_on_insurance_sys_id']}");
            return redirect($redirectUrl)->with('ERROR','Something wrong');
        }		
	}
	public function get_loan_ins_stmnt_doc(Request $request){
		$stmnt_id = $request->stmnt_id;

		$params['documents'] = DB::table('loan_ins_stmt_documents')
								->select('loan_ins_stmt_doc_id', 'doc_name', 'assessee_id', 'upload_path', 'loan_ins_statement_id', 'loans_on_insurance_sys_id')
								->where('loan_ins_statement_id', $stmnt_id)
								->get();
		$params['is_act_r_nt'] = $request->is_act_r_nt;
		return View::make('clients.books_personal.insurance.loan_insurance.transaction_docs', $params);
	}	
	
	public function loan_ins_add_stmnt_doc (Request $request) {
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
        $assessee_id = $request->input('assessee_id');
        $bank_acc_id = $request->input('loans_on_insurance_sys_id');
        $bank_acc_statement_id = $request->input('loan_ins_statement_id');
        $fin_year = $request->input('fin_year');
		
        $files = $request->file('userfile');
        if (empty($files) || count($files) === 0) {
            // nothing uploaded — redirect back (matching original behaviour which continued anyway)
            return redirect("/insurance/loan_transactions/{$assessee_id}/{$bank_acc_id}");
        }

        // Get assessee info (converted from CI model)
        $assesseeInfo = $this->assesseesService->getAssesseeInfo($assessee_id);
        if ($assesseeInfo->isEmpty()) {
            return redirect("/insurance/loan_transactions/{$assessee_id}/{$bank_acc_id}")->with('ERROR','Assessee not found');
        }

        // pick fields (original loop used first row)
        $assessee_group_code = $assesseeInfo->first()->assessee_group_code;
        $client_id = $assesseeInfo->first()->client_id;

        // Get bank/account info
        $bankAccInfo = $this->insuranceService->getLoansOnLifeInsuranceById($assessee_id, $bank_acc_id);
        if ($bankAccInfo->isEmpty()) {
            return redirect("/insurance/loan_transactions/{$assessee_id}/{$bank_acc_id}")->with('ERROR','Policy not found');
        }

        // original logic to build bank label: alias_insurer_name + " - xxxx" + last 5 chars of policy number
        $bank_name = $bankAccInfo->first()->loan_alias_insurer_name ?? $bankAccInfo->first()->loan_insurer_name ?? 'Unknown';
        $acc_num = $bankAccInfo->first()->loan_policy_number ?? '';
        $digit2 = substr($acc_num, -5);
        $digit3 = 'xxxx' . $digit2;
        $bank = $bank_name . " - " . $digit3;		
		
        // Build upload path relative to storage/app/public
        $relativePath = "uploads/{$assessee_group_code}/{$client_id}/2 - Insurance Policies/B2 - Loan Statements/{$fin_year}/{$bank}";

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
                    'loans_on_insurance_sys_id' => $bank_acc_id,
                    'assessee_id' => $assessee_id,
                    'loan_ins_statement_id' => $bank_acc_statement_id,
                    'doc_name' => $originalName,
                    'upload_path' => $storedPath, // keep relative path; change to Storage::url($storedPath) if you prefer full URL
                ];
            } else {
                // If one file failed, replicate CI behaviour and flash error + redirect
                return redirect("/insurance/loan_transactions/{$assessee_id}/{$bank_acc_id}")->with('ERROR','One of the uploaded files is invalid');
            }
        }		
		
        // Insert into DB (batch insert)
        try {
            if (!empty($uploadData)) {
                DB::table('loan_ins_stmt_documents')->insert($uploadData);
                return redirect("/insurance/loan_transactions/{$assessee_id}/{$bank_acc_id}")->with('SUCC','Files uploaded successfully');
            } else {
                return redirect("/insurance/loan_transactions/{$assessee_id}/{$bank_acc_id}")->with('ERROR','No files to upload');
            }
        } catch (\Exception $e) {
            // log exception as needed
            return redirect("/insurance/loan_transactions/{$assessee_id}/{$bank_acc_id}")->with('ERROR','Something went wrong while saving records');
        }		
	}
	
	public function loan_ins_doc_delete($id)	{
		if ($this->user->uStatus != "1") {
			return redirect()->route('dashboard')->with('ERROR','Access Denied');
		}
		
		$document = DB::table('loan_ins_stmt_documents')->where('loan_ins_stmt_doc_id', $id)->first();
		
		if (!$document) {
			return redirect()->back()->with('ERROR', 'Document not found.');
		}
		
		if (!empty($document->upload_path) && Storage::disk('public')->exists($document->upload_path)) {
			Storage::disk('public')->delete($document->upload_path);
		}
		
		DB::table('loan_ins_stmt_documents')->where('loan_ins_stmt_doc_id', $id)->delete();

		return redirect()->route('client.loan_insurance.transactions', [$document->assessee_id, $document->loans_on_insurance_sys_id])->with('SUCC', 'File Deleted');

	}
}