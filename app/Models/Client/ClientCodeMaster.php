<?php

namespace App\Models\Client;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientCodeMaster extends Model
{
    use HasFactory;

    protected $table = 'client_code_master';
    protected $primaryKey = 'id';
	
	public $timestamps = false;   // Disable created_at & updated_at

    protected $fillable = [
        'prefix',
        'increment',
        'auto_increment',
		'start',
		'end',
		'is_active'
    ];

    // scope to order by id desc
    public function scopeLatestFirst($query)
    {
        return $query->orderBy('id', 'desc');
    }

    /**
     * Get all records ordered desc
     */
    public static function allDesc()
    {
        return self::latestFirst()->get();
    }

    /**
     * Get second last record (by id desc)
     */
    public static function secondLast()
    {
        return self::latestFirst()->skip(1)->first();
    }

}
