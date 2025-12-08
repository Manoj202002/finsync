<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class FinancialsService {

    /**
     * Equivalent of insurancelist
     *
     * @return \Illuminate\Support\Collection
     */
    public function insuranceList()    {
        return DB::table('institution_master')
            ->select('institution_id', 'institution_name', 'institution_type')
            ->whereRaw('institution_type = 3 OR institution_type = 0')
            ->orderBy('institution_id', 'desc')
            ->get();
    }
	
	/**
	* Query builder equivalent of banklist
	*/
	public function bankList()	{
		return DB::table('institution_master')->select('institution_name', 'institution_type')->where('institution_type', '<', 2)
					->orderBy('institution_type', 'desc')->get();
	}	

	/**
	* Query builder equivalent of loans_banklist
	*/
    public function loansBanklist()    {
        // The CI condition (institution_type < 2 OR institution_type = 2) is equivalent to <= 2
        return DB::table('institution_master')
            ->select('institution_name', 'institution_type')
            ->where('institution_type', '<=', 2)
            ->orderBy('institution_type', 'desc')
            ->get();
    }
}