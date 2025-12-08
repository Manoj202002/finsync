<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class AssesseesService {


    /**
     * Equivalent of assessee_group_members_by_id
     *
     * @param string $assessee_group_code
     * @return \Illuminate\Support\Collection
     */
	public function assesseeGroupMembersById($assessee_group_code) {
		return DB::table('assessees')->where('assessee_group_code', $assessee_group_code)->pluck('assessee_id')->toArray();
	}


    /**
     * Equivalent of getassesseeInfo
     *
     * @param int $assessee_id
     * @return \Illuminate\Support\Collection
     */
    public function getAssesseeInfo($assessee_id)
    {
        return DB::table('assessees')
            ->select(
                'assessees.assessee_id',
                'assessees.assessee_name',
                'assessees.assessee_pan',
                'assessees.assessee_group_code',
                'assessees.assessee_type',
                'assessees.mobile_no',
                'assessees.email_id',
                'assessees.client_id',
                'assessees.reference',
                'assessee_type_map.assessee_type_desc as assessee_type_desc',
                'assessees.dob',
                'assessees.assessed_since',
                'group_master.group_name as gn',
                'assessees.rel_ship_mngr',
                'assessees.category',
                'assessees.active_inact_status',
                'assessees.api_client_id'
            )
            ->join('assessee_type_map', 'assessees.assessee_type', '=', 'assessee_type_map.assessee_type_code')
            ->join('group_master', 'assessees.assessee_group_code', '=', 'group_master.group_code')
            ->where('assessees.assessee_id', $assessee_id)
            ->get();
    }
	
    /**
     * Equivalent of active_inactive_status_block
     *
     * @param int $assessee_id
     * @return \Illuminate\Support\Collection
     */
    public function activeInactiveStatusBlock($assessee_id)
    {
        return DB::table('assessees')->select('*')->where('assessee_id', $assessee_id)->get();
    }	
	
}