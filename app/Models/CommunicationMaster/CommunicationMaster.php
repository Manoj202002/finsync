<?php

namespace App\Models\CommunicationMaster;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunicationMaster extends Model
{
    use HasFactory;

    protected $table = 'communication_master';
    protected $primaryKey = 'id';
	
	public $timestamps = false;   // Disable created_at & updated_at

    protected $fillable = [
        'email_id',
        'whatsapp_num',
        'general_updts',
        'budgt_updts',
        'corpt_law_updts',
        'it_updts',
        'tds_updts',
        'gst_updts',
        'fin_sctor_updts',
        'sub_name',
        'ent_name'			
    ];


}
