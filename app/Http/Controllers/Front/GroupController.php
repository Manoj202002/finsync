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
use App\Models\Client\GroupMaster;
use Carbon\Carbon;


class GroupController extends BaseController {

    public function __construct() {
		$this->middleware('auth:web');
    }
	
	public function index()   {
			$params = array();
			$params['title'] = "ITAAPP - Group List";
			$params['get_groups'] = DB::table('group_master')->get();
			return view('group.index',$params);
	}
	
	public function add_group (Request $request) {
		
        // timezone and timestamp (you can configure timezone in config/app.php)
        $now = Carbon::now()->toDateTimeString();

        $groupName = $request->input('group_name');
        // match CI behaviour: they passed first character $data2['group_name'][0]
        $grpNameFirstChar = mb_substr($groupName, 0, 1);

        // check if group name exists (equivalent to checkgroupname)
        $exists = GroupMaster::checkGroupName($groupName);
        if ($exists) {
            return redirect()->route('group.index')->with('ERROR', 'Group name already exists.'); // adjust route name to your routes
        }

        // call stored procedure to generate group sequence
        $seqResult = GroupMaster::getGrpSeq($grpNameFirstChar);

        // extract group_code from stored proc result
        $grp_seq_added = null;
        if (!empty($seqResult) && isset($seqResult[0])) {
            // try to access property; stored-proc column name used in CI is group_code
            $firstRow = $seqResult[0];
            // $firstRow might be stdClass; try property group_code
            $grp_seq_added = $firstRow->group_code ?? (is_array($firstRow) ? ($firstRow['group_code'] ?? null) : null);
        }

        // fallback if stored proc failed
        if (empty($grp_seq_added)) {
            return redirect()->route('group.index')->with('ERROR', 'Could not generate group code.');
        }

        // prepare data and insert (equivalent to add_group)
        $data = [
            'group_name'  => $groupName,
            'group_desc'  => $request->input('group_desc'),
            'created_by'  => $request->input('created_by'),
            'created_on'  => $now,
            'group_code'  => $grp_seq_added,
            'is_activated'=> 1
        ];

        $created = GroupMaster::addGroup($data);

        if ($created) {
            return redirect()->route('group.index')->with('SUCC', 'Group created successfully. Group code: ' . $grp_seq_added);
        } else {
            return redirect()->route('group.index')->with('ERROR', 'Something went wrong.');
        }		
	}
	
	Public function deactivate_group (Request $request) {
		$group_sys_id = $request->group_sys_id;
		$updated_by   = $request->updated_by;

		// Check whether record exists
		$group = DB::table('group_master')->where('group_sys_id', $group_sys_id)->first();

		if (!$group) {
			return redirect('/group_list')->with('ERROR', 'Group not found.');
		}

		// Deactivate the group
		DB::table('group_master')->where('group_sys_id', $group_sys_id)->update(['is_activated' => 0]);

		// Prepare history data
		$historyData = [
			'group_sys_id' => $group->group_sys_id,
			'group_code'   => $group->group_code,
			'group_name'   => $group->group_name,
			'group_desc'   => $group->group_desc,
			'updated_by'   => $updated_by,
			'date'         => date('d-m-Y'),
			'status'       => 'Deactivated',
		];

		// Insert into group history
		$insert = DB::table('group_histroy')->insert($historyData);

		if ($insert) {
			return redirect('/group_list')->with('SUCC', 'Deactivated successfully.');
		}

		return redirect('/group_list')->with('ERROR', 'Something went wrong.');
	}
	
	Public function activate_group (Request $request) {
		$group_sys_id = $request->group_sys_id;
		$updated_by   = $request->updated_by;

		// Check whether record exists
		$group = DB::table('group_master')->where('group_sys_id', $group_sys_id)->first();

		if (!$group) {
			return redirect('/group_list')->with('ERROR', 'Group not found.');
		}

		// Deactivate the group
		DB::table('group_master')->where('group_sys_id', $group_sys_id)->update(['is_activated' => 1]);

		// Prepare history data
		$historyData = [
			'group_sys_id' => $group->group_sys_id,
			'group_code'   => $group->group_code,
			'group_name'   => $group->group_name,
			'group_desc'   => $group->group_desc,
			'updated_by'   => $updated_by,
			'date'         => date('d-m-Y'),
			'status'       => 'Activated',
		];

		// Insert into group history
		$insert = DB::table('group_histroy')->insert($historyData);

		if ($insert) {
			return redirect('/group_list')->with('SUCC', 'Activated successfully.');
		}

		return redirect('/group_list')->with('ERROR', 'Something went wrong.');
	}	
	
	public function act_deact_histry () {
		$params = array();
		$params['title'] = "ITAAPP - Group Activation/Deactivaton History";
		$params['all_grp_hstry'] = DB::table('group_histroy')->orderBy('date', 'desc')->get();
		return view('group.history',$params);
	}
}