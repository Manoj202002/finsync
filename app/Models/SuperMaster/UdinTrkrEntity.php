<?php

namespace App\Models\SuperMaster;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UdinTrkrEntity extends Model
{
    use HasFactory;

    protected $table = 'udin_trkr_entitiy';
    protected $primaryKey = 'id';
	
	public $timestamps = false;   // Disable created_at & updated_at

    protected $fillable = [
        'entity',
        'name',
        'is_active'
    ];

    /**
     * Scope to filter by entity string
     */
    public function scopeEntity($query, string $entity)
    {
        return $query->where('entity', $entity);
    }

    /**
     * Returns partner list (equivalent to partner_master_list in CI)
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function partnerMasterList()
    {
        return self::entity('partner_name')->orderBy('id', 'desc')->get();
    }

    /**
     * Returns doc type list (equivalent to doc_type_master_list in CI)
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function docTypeMasterList()
    {
        return self::entity('doc_type')->orderBy('id', 'desc')->get();
    }

}
