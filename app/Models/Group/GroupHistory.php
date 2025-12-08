<?php

namespace App\Models\Group;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GroupHistory extends Model
{
    use HasFactory;

    protected $table = 'group_histroy';
    protected $primaryKey = 'group_hstry_id';
	
	public $timestamps = false;   // Disable created_at & updated_at

    protected $fillable = [
        'group_code',
        'group_name',
        'group_desc',
        'date',
        'status',
        'updated_by',
        'group_sys_id'
    ];



}
