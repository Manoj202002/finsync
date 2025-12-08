<?php

namespace App\Models\Client;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GroupMaster extends Model
{
    use HasFactory;

    protected $table = 'group_master';
    protected $primaryKey = 'group_sys_id';
	
	public $timestamps = false;   // Disable created_at & updated_at

    protected $fillable = [
        'group_code',
        'group_name',
        'group_desc',
        'assessee_type',
        'created_on',
        'created_by',
        'is_active',
		'is_activated'
    ];

    /**
     * Check if a group name exists (equivalent to checkgroupname).
     * Returns boolean.
     */
    public static function checkGroupName(string $groupName): bool
    {
        return self::where('group_name', $groupName)->exists();
    }

    /**
     * Call stored procedure generate_group_sequence with the given character.
     * Returns an array of results (stdClass objects).
     */
    public static function getGrpSeq(string $char)
    {
        // call stored procedure; DB::select returns array of stdClass
        // Note: using parameter binding to avoid SQL injection.
        $results = DB::select('CALL generate_group_sequence(?)', [$char]);

        // In Laravel / MySQL you usually do not need to manually free results.
        return $results;
    }

    /**
     * Insert a group record (equivalent to add_group in CI model).
     * Returns created model instance or boolean true on success.
     */
    public static function addGroup(array $data)
    {
        // you can return create() or insert depending on preference.
        // Using create() will return the created model instance (requires $fillable).
        return self::create($data);
    }

}
