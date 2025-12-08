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
use App\Models\CommunicationMaster\CommunicationMaster;
use App\Models\CommunicationMaster\CommunicationMasterDoc;
use App\Models\CommunicationMaster\CommunicationMasterRecord;
use App\Models\User;
use Carbon\Carbon;
use View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\CommunicationMaster\SendUpdateMail;

class CommunicationController extends BaseController {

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
		$params['title'] = "ITAAPP - Communication Master";
		$params['communication_list'] = CommunicationMaster::all();		
		return view('communication_master.index',$params);
	}
	
	public function sent_email_communi (Request $request) {
        // Map request data
        $data = [
            'email_id'      => $request->input('email_id'),
            'whatsapp_num'  => $request->input('whatsapp_num'),
            'sub_name'      => $request->input('sub_name'),
            'ent_name'      => $request->input('ent_name'),

            // If checkbox is empty -> "No", else "Yes"
            'general_updts'    => $request->filled('general_updts')    ? 'Yes' : 'No',
            'budgt_updts'      => $request->filled('budgt_updts')      ? 'Yes' : 'No',
            'corpt_law_updts'  => $request->filled('corpt_law_updts')  ? 'Yes' : 'No',
            'it_updts'         => $request->filled('it_updts')         ? 'Yes' : 'No',
            'tds_updts'        => $request->filled('tds_updts')        ? 'Yes' : 'No',
            'gst_updts'        => $request->filled('gst_updts')        ? 'Yes' : 'No',
            'fin_sctor_updts'  => $request->filled('fin_sctor_updts')  ? 'Yes' : 'No',
        ];

        // Insert (equivalent to your CI model `communication_e_list`)
        $created = CommunicationMaster::create($data);

        if ($created) {
            return redirect()->route('communication.index')->with('SUCC', 'Added successfully');
        }

        return redirect()->route('communication.index')->with('ERROR', 'Something wrong');
	}
	
	public function get_communi_id($id){

		$comm = CommunicationMaster::find($id);

		if (!$comm) {
			return response()->json(['success' => false, 'message' => 'Email not found'], 404);
		}

		return response()->json([
			'success' => true,
			'data' => [
				'id'                => $comm->id,
				'email_id' 			=> $comm->email_id,
				'parner_name'       => $comm->parner_name,
				'whatsapp_num'      => $comm->whatsapp_num,
				'sub_name'    		=> $comm->sub_name,
				'ent_name'       	=> $comm->ent_name,
				'general_updts'     => $comm->general_updts,
				'budgt_updts'       => $comm->budgt_updts,
				'corpt_law_updts'  	=> $comm->corpt_law_updts,
				'it_updts'   		=> $comm->it_updts,
				'tds_updts'       	=> $comm->tds_updts,
				'gst_updts'      	=> $comm->gst_updts,
				'fin_sctor_updts'   => $comm->fin_sctor_updts
			]
		]);
	}	
	
	public function edit_master (Request $request) {
		
        $id = $request->input('id');

		$comm = CommunicationMaster::where('id', $id)->first();

		if (! $comm) {
			return redirect()->back()->with('ERROR', 'Email not found');
		}
		
        // Build data array (Yes/No like in CI code)
        $data = [
            'email_id'      => $request->input('email_id'),
            'whatsapp_num'  => $request->input('whatsapp_num'),

            'general_updts'    => $request->filled('general_updts')    ? 'Yes' : 'No',
            'budgt_updts'      => $request->filled('budgt_updts')      ? 'Yes' : 'No',
            'corpt_law_updts'  => $request->filled('corpt_law_updts')  ? 'Yes' : 'No',
            'it_updts'         => $request->filled('it_updts')         ? 'Yes' : 'No',
            'tds_updts'        => $request->filled('tds_updts')        ? 'Yes' : 'No',
            'gst_updts'        => $request->filled('gst_updts')        ? 'Yes' : 'No',
            'fin_sctor_updts'  => $request->filled('fin_sctor_updts')  ? 'Yes' : 'No',
        ];

        // Eloquent update (similar to your CI model->edit_master)
        $updated = CommunicationMaster::where('id', $id)->update($data);

        if ($updated) {
            return redirect()->route('communication.index')->with('SUCC', 'Updated successfully');
        }

        return redirect()->route('communication.index')->with('ERROR', 'Something wrong');
	}
	
	public function del_communi_id($id)	{
		try {
			$item = CommunicationMaster::find($id);

			if (!$item) {
				return redirect()->back()->with('ERROR', 'Record not found.');
			}

			$item->delete();

			return redirect()->back()->with('SUCC', 'Deleted successfully');

		} catch (\Exception $e) {
			return redirect()->back()->with('ERROR', 'Error deleting record.');
		}
	}
	
    public function send_updates_master(Request $request) {
		
		
        $type_updts = $request->input('type_updts'); // e.g. general_updts
        $subj       = $request->input('subj');
        $msg        = $request->input('msg');

        // ==== email_list($type_updts) equivalent ====
        // Original CI: where($type_updts, 'yes')
        // In our Laravel version, we used 'Yes' for flags.
        $emailList = DB::table('communication_master')
            ->select('email_id')
            ->where($type_updts, 'Yes')
            ->get();

        // Map type key -> human readable text (same as old CI logic)
        $typeMap = [
            'general_updts'    => 'General Updates',
            'budgt_updts'      => 'Budget updates',
            'corpt_law_updts'  => 'Corporate Law Updates',
            'it_updts'         => 'IT Updates',
            'tds_updts'        => 'TDS Updates',
            'gst_updts'        => 'GST Updates',
            'fin_sctor_updts'  => 'Fin Sector Updates',
        ];

        $updateTypeLabel = $typeMap[$type_updts] ?? '';

        // ========= File upload to storage/app/public/communication_master =========
        // Make sure you've run: php artisan storage:link
        $storedPaths = []; // relative paths like "communication_master/filename.pdf"
        $uploadData  = []; // for communication_master_docs

        if ($request->hasFile('userfile')) {
            foreach ($request->file('userfile') as $file) {
                if (!$file->isValid()) {
                    continue;
                }

                // Stored under storage/app/public/uploads/communication_master
                $storedPath = $file->store('uploads/communication_master', 'public');

                $uploadData[] = [
                    'doc_name'    => $file->getClientOriginalName(), // like CI's doc_name
                    'upload_path' => $storedPath,                    // relative path
                ];

                $storedPaths[] = $storedPath;
            }
        }

        // ==== Arrays to mirror original CI flags ====
        $succFlagArr   = [];
        $errFlagArr    = [];
        $errEmailArr   = [];
        $emailsToRecds = [];
        $mailErrorInfo = ''; // for logging

        // ==== Loop through each row like CI did ====
        foreach ($emailList as $row) {
            $emailsField = $row->email_id; // may contain comma-separated emails

            // Parse multiple emails (same as CI logic with explode)
            $allEmails = array_filter(array_map('trim', explode(',', $emailsField)));

            if (empty($allEmails)) {
                // No valid emails in this row -> treat as error
                $errFlagArr[]  = 0;
                $errEmailArr[] = $emailsField;
                continue;
            }

            // We'll send ONE email per DB row:
            // - first address as "to"
            // - remaining (if any) as bcc (similar effect to multiple addAddress)
            $to    	= array_shift($allEmails);
            $bcc 	= $allEmails ?: []; // always array

            try {
                Mail::to($to)
                    ->bcc($bcc)
                    ->send(new SendUpdateMail($subj, $msg, $storedPaths));

                // Success for this row (like CI's $succ_flag_arr[] = 1)
                $succFlagArr[]   = 1;
                $emailsToRecds[] = $row->email_id;

            } catch (\Throwable $e) {
                // Error for this row
                $errFlagArr[]   = 0;
                $errEmailArr[]  = $emailsField;
                $mailErrorInfo  = $e->getMessage();
            }
        }

        $totalEmails = $emailList->count();

        // If no errors thrown, but error msg still empty, keep it blank
        $mailErrorInfo = $mailErrorInfo ?: '';


        // ========== CASE 1: All success ==========

        if ($totalEmails > 0 && $totalEmails === count($succFlagArr)) {

            $now = Carbon::now('Asia/Kolkata');

            // This mirrors $data[] in CI before calling email_redcrds_base
            $recordData = [
                'subj'        => $subj,
                'msg'         => $msg,
                'update_type' => $updateTypeLabel,                   // human readable
                'tdy_dat'     => $now->format('d/m/y'),              // like date('d/m/yy')
                'tme_nw'      => $now->format('h:i:sa'),             // like date("h:i:sa")
                'emails_to'   => implode(',', $emailsToRecds),
            ];

            // === email_redcrds_base($data) equivalent ===
            $crId = DB::table('communication_master_records')->insertGetId($recordData);

            // === for_recrds_attch($uploadData) ===
            if (!empty($uploadData)) {
                foreach ($uploadData as &$u) {
                    $u['cr_id'] = $crId;
                }
                DB::table('communication_master_docs')->insert($uploadData);
            }

            return redirect()
                ->route('communication.index')
                ->with('SUCC', 'E-mail updates sent successfully');
        }


        // For failures (full or partial), delete uploaded files (same as unlink in CI)
        if (!empty($storedPaths)) {
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }
        }

        $failEmails = implode(',', $errEmailArr);


        // ========== CASE 2: Fully failed ==========

        if ($totalEmails > 0 && $totalEmails === count($errFlagArr)) {

            $erdata = [
                'category'      => 'Communication Tracker',
                'email_id_to'   => $failEmails,
                'subject_error' => 'Fully Failed ' . $mailErrorInfo,
            ];

            // === add_email_logs($erdata) ===
            DB::table('confrm_email_logs')->insert($erdata);

            return redirect()
                ->route('communication.index')
                ->with('ERROR', 'Failed to send e-mail update ' . $mailErrorInfo);
        }


        // ========== CASE 3: Partially failed ==========

        $erdata = [
            'category'      => 'Communication Tracker',
            'email_id_to'   => $failEmails,
            'subject_error' => 'Partially Failed ' . $mailErrorInfo,
        ];
        DB::table('confrm_email_logs')->insert($erdata);

        return redirect()
            ->route('communication.index')
            ->with(
                'ERROR',
                'E-mail update partially success ' . $mailErrorInfo . '. And the failed emails are: ' . $failEmails
            );
    }	
	
	public function view_recrds () {
		if (Auth::user()->uStatus != '1' || Auth::user()->role_name != 'admin') {
			return redirect()->route('dashboard'); /*Need to Redirect to Restricted page*/
		}	
		$params = array();
		$params['title'] = "ITAAPP - Communication Master";
		$params['commun_mastr_recrds_list'] = CommunicationMasterRecord::all();		
		return view('communication_master.view_recrds',$params);
	}
	
	public function get_attach_fr_rcrds (Request $request) {
		$params = array();
		$id = $request->input('record_id');
		$params['docs'] = CommunicationMasterDoc::where('cr_id',$id)->get();
		return View::make('communication_master.view_attachments', $params);
	}
}