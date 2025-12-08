<?php

namespace App\Models\Client;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EwalletDocument extends Model
{
    use HasFactory;

    protected $table = 'ewallet_documents';
    protected $primaryKey = 'document_id';
    public $timestamps = false; // since using uploaded_at instead of created_at/updated_at

    protected $fillable = [
        'statement_id',
        'document_path',
        'uploaded_at',
    ];

    // Relationships
    public function statement()
    {
        return $this->belongsTo(EwalletStatement::class, 'statement_id', 'statement_id');
    }
}
