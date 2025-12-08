<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class InsuranceService {

    /**
     * Equivalent of list_life_insurance
     *
     * @param int $assessee_id
     * @return \Illuminate\Support\Collection
     */
    public function listLifeInsurance($assessee_id)
    {
        return DB::table('assessee_life_insurance_info')
            ->select(
                'life_insurance_sys_id',
                'assessee_id',
                'policy_number',
                'insurer_name',
                'alias_insurer_name',
                'policyholder_name',
                'from',
                'to',
                'sum_assured',
                'amount_of_premium',
                'premium_frequency',
                'is_inactive',
                'date_inactive',
                'date_reactive'
            )
            ->where('assessee_id', $assessee_id)
            ->get();
    }

	/**
	* Query builder equivalent of getlife_insurance_by_id
	*/
	public function getLifeInsuranceById($assessee_id, $policy_id)	{
		return DB::table('assessee_life_insurance_info')
		->select('life_insurance_sys_id', 'assessee_id','policy_number','insurer_name','alias_insurer_name',
				'policyholder_name','from','to','sum_assured','amount_of_premium','premium_frequency',
				'is_inactive','date_inactive','date_reactive')
		->where('assessee_id', $assessee_id)
		->where('life_insurance_sys_id', $policy_id)
		->get();
	}
	
	/**
	* Query builder equivalent of get_life_ins_doc_Info
	*/
	public function getLifeInsDocInfo($assessee_id, $policy_id) {
		return DB::table('life_insurance_documents')->select('life_ins_doc_id', 'life_ins_doc_type', 'life_ins_doc_name', 'upload_path')
					->where('assessee_id', $assessee_id)->where('life_insurance_sys_id', $policy_id)->get();
	}	
	
	/**
	* Query builder equivalent of list_loans_on_life_insurance
	*/
    public function listLoansOnLifeInsurance($assesseeId)    {
        return DB::table('assessee_loans_on_life_insurance_info')
            ->select(
                'loans_on_insurance_sys_id',
                'assessee_id',
                'loan_policy_number',
                'loan_insurer_name',
                'loan_alias_insurer_name',
                'loan_policyholder_name',
                'date_of_availing',
                'date_of_settlement'
            )
            ->where('assessee_id', $assesseeId)
            ->get();
    }	
	
	/**
	* Query builder equivalent of getloans_on_life_insurance_by_id
	*/	
    public function getLoansOnLifeInsuranceById($assesseeId, $policyId)    {
        return DB::table('assessee_loans_on_life_insurance_info')
            ->select(
                'loans_on_insurance_sys_id',
                'assessee_id',
                'loan_policy_number',
                'loan_insurer_name',
                'loan_alias_insurer_name',
                'loan_policyholder_name',
                'date_of_availing',
                'date_of_settlement'
            )
            ->where('assessee_id', $assesseeId)
            ->where('loans_on_insurance_sys_id', $policyId)
            ->get();
    }	
	
	/**
	* Query builder equivalent of get_loans_ins_doc_Info
	*/	
    public function getLoansInsDocInfo($assesseeId, $policyId)    {
        return DB::table('loans_on_insurance_documents')
            ->select('loans_ins_doc_id', 'loans_ins_doc_type', 'loans_ins_doc_name', 'upload_path')
            ->where('assessee_id', $assesseeId)
            ->where('loans_on_insurance_sys_id', $policyId)
            ->get();
    }
}