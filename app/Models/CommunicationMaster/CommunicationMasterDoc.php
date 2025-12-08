<?php

namespace App\Models\CommunicationMaster;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunicationMasterDoc extends Model
{
    use HasFactory;

    protected $table = 'communication_master_docs';
    protected $primaryKey = 'cd_it';
	
	public $timestamps = false;   // Disable created_at & updated_at

    protected $fillable = [
        'cr_id',
        'doc_name',
        'upload_path',
        'is_data'			
    ];


}
