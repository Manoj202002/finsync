<?php

namespace App\Models\CommunicationMaster;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunicationMasterRecord extends Model
{
    use HasFactory;

    protected $table = 'communication_master_records';
    protected $primaryKey = 'cr_id';
	
	public $timestamps = false;   // Disable created_at & updated_at

    protected $fillable = [
        'update_type',
        'tdy_dat',
        'tme_nw',
        'subj',
		'msg',
		'emails_to'
    ];


}
