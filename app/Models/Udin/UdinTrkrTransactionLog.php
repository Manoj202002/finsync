<?php

namespace App\Models\Udin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UdinTrkrTransactionLog extends Model
{
    use HasFactory;

    protected $table = 'udin_trkr_transaction_logs';
    protected $primaryKey = 'id';
	
	public $timestamps = false;   // Disable created_at & updated_at

    protected $fillable = [
        'udin_id',
        'action_name',
        'pre_value',
        'post_value',
        'revoke_email',
        'updated_on'		
    ];


}
