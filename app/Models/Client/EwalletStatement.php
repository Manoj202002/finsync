<?php

namespace App\Models\Client;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EwalletStatement extends Model
{
    use HasFactory;

    protected $table = 'ewallet_statements';
    protected $primaryKey = 'statement_id';

    protected $fillable = [
        'ewallet_sys_id',
        'financial_year',
        'period',
    ];

    protected $casts = [
        'period' => 'array', // Automatically JSON-encodes/decodes on save/load
    ];
    // Relationships
    public function ewalletInfo()
    {
        return $this->belongsTo(AssesseeEwalletInfo::class, 'ewallet_sys_id', 'ewallet_sys_id');
    }

    public function documents()
    {
        return $this->hasMany(EwalletDocument::class, 'statement_id', 'statement_id');
    }
}
