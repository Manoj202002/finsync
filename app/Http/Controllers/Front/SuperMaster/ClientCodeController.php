<?php

namespace App\Http\Controllers\Front\SuperMaster;

use App\Model\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
//use App\Http\Controllers\Controller;
use Illuminate\Routing\Controller as BaseController;
use Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Validator;
use Cookie;
use Illuminate\Support\Facades\DB;
use App\Models\Client\{
    ClientCodeMaster
};
use Carbon\Carbon;


class ClientCodeController extends BaseController {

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
		$params = array();
		$params['title'] = "ITAAPP - Client Code Master";
		$params['master_list'] = ClientCodeMaster::orderBy('id', 'desc')->get();	
		return view('super_master.client_code_master.index',$params);
	}	
	

    public function add_cli_seq(Request $request)  {

        // basic validation (adjust rules as needed)
        $validated = $request->validate([
            'prefix' => 'nullable|string|max:255',
            'increment' => 'required|regex:/^\d+$/',
        ]);

        $nowDate = Carbon::now()->toDateString(); // 'Y-m-d'
		
		// create new record
		$new = ClientCodeMaster::create([
			'prefix'         => $validated['prefix'] ?? null,
			'increment'      => $validated['increment'] ?? null,
			'auto_increment' => $validated['increment'] ?? null,
			'start'          => $nowDate,
		]);		
		
		if (!$new) {		
            return redirect()->route('client_code_master.index')->with('ERROR', 'Something wrong.');
		}
		
		// get total count
		$total = ClientCodeMaster::count();	

		if ($total > 1) {
			// get second last (ordered by id desc => skip 1)
			$secLast = ClientCodeMaster::secondLast();

			if ($secLast) {
				$secLast->end = $nowDate;
				$secLast->save();
			}
		}		
		
        return redirect()->route('client_code_master.index')->with('SUCC', 'Added successfully.');		

    }	
	
	public function get_clicode_by_id ($id) {
		
		$clientCode = ClientCodeMaster::find($id);

		if (!$clientCode) {
			return response()->json(['success' => false, 'message' => 'Client Code not found'], 404);
		}

		return response()->json([
			'success' => true,
			'data' => [
				'id'        => $clientCode->id,
				'prefix'      => $clientCode->prefix,
				'increment' => $clientCode->increment,
				'auto_increment'     => $clientCode->auto_increment,
				'start' => $clientCode->start,
				'end' => $clientCode->end,
				'is_active' => $clientCode->is_active
			]
		]);
		
	}
	
	public function update_cli_seq(Request $request)  {
		
        // gather inputs
        $input = $request->only(['id', 'prefix', 'increment', 'orig_seq']);

        // validation rules
        $rules = [
            'id'        => 'required|integer|exists:client_code_master,id',
            'prefix'    => 'required|string',
            // Use integer if you want numeric integer values.
            // If you must accept values like "0001" (leading zeros) use the regex below instead:
            //'increment' => 'required|integer',
            'increment' => ['required', 'regex:/^\d+$/'], // alternative to accept leading zeros
        ];

        $validator = Validator::make($input, $rules);

        if ($validator->fails()) {
            // return only the first error message (user asked "only show first error")
            $firstError = $validator->errors()->first();
            return redirect()->back()->with('ERROR', $firstError);
        }
		
        // load model and update
        $record = ClientCodeMaster::findOrFail($input['id']);

        $record->prefix = $input['prefix'];
        $record->increment = $input['increment'];

        // only update auto_increment if increment changed vs orig_seq
        if (isset($input['orig_seq']) && $input['increment'] != $input['orig_seq']) {
            $record->auto_increment = $input['increment'];
        }

        $saved = $record->save();

        if ($saved) {
            return redirect()->route('client_code_master.index')->with('SUCC', 'Updated successfully.');
        }

        return redirect()->route('client_code_master.index')->with('ERROR', 'Something wrong.');		
		
	}
	
	public function delete_cli_seq($id)	{
		try {
			$item = ClientCodeMaster::find($id);

			if (!$item) {
				return redirect()->back()->with('ERROR', 'Record not found.');
			}

			$item->delete();

			return redirect()->back()->with('SUCC', 'Client Code deleted successfully.');

		} catch (\Exception $e) {
			return redirect()->back()->with('ERROR', 'Error deleting record.');
		}
	}	
}