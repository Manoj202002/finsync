<?php

namespace App\Models\SuperMaster;

use Illuminate\Database\Eloquent\Model;

class BankMaster extends Model

    //
    {
    protected $table = 'institution_master';
    protected $primaryKey = 'institution_id';
  public $timestamps = false;

    protected $fillable = [
        'institution_name',
        'institution_type',
        'is_nationalized',
        'is_active',
    ];
      // OPTIONAL: Clean filters for future use
    public function scopeType($query, $type)
    {
        return $query->where('institution_type', $type);
    }
    
    public function getNationalizedTextAttribute()
    {
        return $this->is_nationalized ? 'Yes' : 'No';
    }

    public function getStatusTextAttribute()
    {
        return $this->is_active ? 'Active' : 'Inactive';
    }
    
}

