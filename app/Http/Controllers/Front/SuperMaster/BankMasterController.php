<?php

namespace App\Http\Controllers\Front\SuperMaster;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
use Illuminate\Routing\Controller as BaseController;
use Auth;
use Illuminate\Support\Facades\Input;
use Validator;
use Cookie;
use App\Models\SuperMaster\BankMaster;

class BankMasterController extends BaseController
{
    private $titles = [
        1 => 'bank_master',
        2 => 'co_op_master',
        3 => 'insurance_master',
        4 => 'security_master',
    ];

    public function __construct()
    {
        $this->middleware('auth:web');
        
		$this->middleware(function ($request, $next) {
			$user = Auth::user();
			if (!$user || $user->uStatus != '1' || $user->role_name != 'admin') {
				return redirect()->route('dashboard')->with('ERROR', 'You do not have required Privileges.'); 
			}
			return $next($request);
		});
  
    }


    // -------------------- WRAPPER METHODS ---------------------

    public function bankMaster()
    {
        return $this->backindex(1);
    }

    public function coOpMaster()
    {
        return $this->backindex(2);
    }

    public function insuranceMaster()
    {
        return $this->backindex(3);
    }

    public function securityMaster()
    {
        return $this->backindex(4);
    }


    // -------------------- MAIN LIST METHOD ---------------------

    public function backindex($type)
    {
        if (!isset($this->titles[$type])) abort(404);

        $institutions = BankMaster::type($type)
            ->orderByDesc('institution_id')
            ->get();

        $title = $this->titles[$type];

        return view('super_master.bank_master.index', compact('institutions', 'type', 'title'));
    }


// SHOW
public function showInstitution(BankMaster $institution)
{
    return response()->json($institution);
}

    // -------------------- CREATE ---------------------

    public function storeBank(Request $request)
    {
        return $this->store(1, $request);
    }

    public function storeCoOp(Request $request)
    {
        return $this->store(2, $request);
    }

    public function storeInsurance(Request $request)
    {
        return $this->store(3, $request);
    }

    public function storeSecurity(Request $request)
    {
        return $this->store(4, $request);
    }

    private function store($type, Request $request)
    {
        $rules = [
            'institution_name' => 'required|string|max:255|unique:institution_master,institution_name',
        ];
    
        if (in_array($type, [1, 2])) {
            $rules['is_nationalized'] = 'required|boolean';
        }
    
        $request->validate($rules);
    
        try {
            BankMaster::create([
                'institution_name' => $request->institution_name,
                'institution_type' => $type,
                'is_nationalized' => in_array($type, [1, 2]) ? $request->is_nationalized : null,
                'is_active' => 1,
            ]);
            return back()->with('SUCC', 'Record added successfully.');
        } catch (\Exception $e) {
            return back()->with('ERROR', 'Something went wrong.');
        }
    }


    // -------------------- UPDATE ---------------------

    public function updateInstitution(Request $request, BankMaster $institution)
    {
        $type = $institution->institution_type;

        if (!isset($this->titles[$type])) abort(404);

        $rules = [
            'institution_name' => 'required|string|max:255',
            'is_active'        => 'required|boolean',
        ];

        if (in_array($type, [1, 2])) {
            $rules['is_nationalized'] = 'required|boolean';
        }

        $request->validate($rules);

        $institution->update([
            'institution_name' => $request->institution_name,
            'is_nationalized'  => in_array($type, [1, 2]) ? $request->is_nationalized : null,
            'is_active'        => $request->is_active,
        ]);

        return back()->with('SUCC', 'Record updated.');
    }


    // -------------------- DELETE ---------------------

    public function deleteInstitution(BankMaster $institution)
    {
        $institution->delete();
        return back()->with('SUCC', 'Record deleted successfully.');
    }
}
