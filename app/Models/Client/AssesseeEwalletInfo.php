<?php

namespace App\Models\Client;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssesseeEwalletInfo extends Model
{
    use HasFactory;

    protected $table = 'assessee_ewallet_info';
    protected $primaryKey = 'ewallet_sys_id';

    protected $fillable = [
        'assessee_id',
        'wallet_name',
        'linked_mobile',
        'from_date',
        'to_date',
        'association_optional',
        'is_active',
    ];

    // Relationships
    public function statements()
    {
        return $this->hasMany(EwalletStatement::class, 'ewallet_sys_id', 'ewallet_sys_id');
    }
}
