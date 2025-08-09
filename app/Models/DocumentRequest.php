<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentRequest extends Model
{
    protected $fillable = [
        'name', 'email', 'document_id', 'remarks'
    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
