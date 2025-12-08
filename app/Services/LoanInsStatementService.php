<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class LoanInsStatementService {

    /**
     * Equivalent of list_bank_statements
     *
     * @return \Illuminate\Support\Collection
     */
	public function listBankStatements($assessee_id, $acc_id, $fin_year){
        return DB::table('loan_ins_statements')
            ->where('assessee_id', $assessee_id)
            ->where('loans_on_insurance_sys_id', $acc_id)
            ->where('fin_year', $fin_year)
            ->orderByDesc('loan_ins_statement_id')
            ->get();
	}	

}