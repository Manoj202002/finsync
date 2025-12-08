<?php

namespace App\Models\Client;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessee extends Model
{
    use HasFactory;

    protected $table = 'assessees';
    protected $primaryKey = 'assessee_id';
	
	public $timestamps = false;   // Disable created_at & updated_at

    protected $fillable = [
        'assessee_name',
        'assessee_pan',
        'assessee_group_code',
        'assessee_type',
        'is_active',
        'dob',
        'client_id',
		'mobile_no',
		'email_id',
		'reference',
		'assesse_create_date',
		'rel_ship_mngr_name',
		'rel_ship_mngr',
		'category',
		'active_inact_status',
		'api_client_id',
		'assessed_since'
    ];


}
