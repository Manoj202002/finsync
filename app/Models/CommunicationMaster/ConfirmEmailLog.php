<?php

namespace App\Models\CommunicationMaster;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfirmEmailLog extends Model
{
    use HasFactory;

    protected $table = 'confrm_email_logs';
    protected $primaryKey = 'id';
	
	public $timestamps = false;   // Disable created_at & updated_at

    protected $fillable = [
        'assessee_id',
        'id_conformation_tr_yr',
        'category',
        'confrm_trkr_summ_id',
        'nme_bnk_lndr',
        'email_id_to',
        'email_id_cc',
        'subject_error',
        'created_at'		
    ];


}
