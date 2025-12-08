<?php

namespace App\Models\Udin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UdinTracker extends Model
{
    use HasFactory;

    protected $table = 'udin_tracker';
    protected $primaryKey = 'id';
	
	public $timestamps = false;   // Disable created_at & updated_at

    protected $fillable = [
        'email_udin_create',
        'parner_name',
        'udin',
        'udin_gen_date',
        'client_name',
        'client_id',
        'doc_type',
        'nature_of_report',
        'date_of_report',
        'revoke_date',
        'revoke_email',
        'created_on',
        'updated_on',
        'is_active'		
    ];


}
