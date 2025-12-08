<?php

namespace App\Models\Client;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssesseeTypeMap extends Model
{
    use HasFactory;

    protected $table = 'assessee_type_map';
    protected $primaryKey = 'assessee_type_map_id';

    protected $fillable = [
        'assessee_type_code',
        'assessee_type_order_no',
        'assessee_type_desc'
    ];


}
