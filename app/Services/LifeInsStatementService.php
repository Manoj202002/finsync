<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class LifeInsStatementService {

    /**
     * Equivalent of list_bank_statements
     *
     * @return \Illuminate\Support\Collection
     */
	public function listBankStatements($assessee_id, $acc_id, $fin_year){
		return DB::table('life_ins_statements')
			->where('assessee_id', $assessee_id)
			->where('life_insurance_sys_id', $acc_id)
			->where('fin_year', $fin_year)
			->orderBy('life_ins_statement_id', 'desc')
			->get();   // same as CI ->result()
	}	

}