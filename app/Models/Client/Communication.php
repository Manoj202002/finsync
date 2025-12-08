<?php

namespace App\Models\Client;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Communication extends Model
{
    use HasFactory;

    protected $table = 'communication';
    protected $primaryKey = 'communication_id';

    protected $fillable = [
        'assessee_id',
        'mobile_num',
        'email_id',
		'whatsapp_num',
		'landline_num',
		'is_active'
    ];


}
