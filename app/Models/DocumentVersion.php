<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentVersion extends Model
{
    protected $fillable = [
        'document_id',
        'document_process_id',
        'version_number',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'uploaded_by',
    ];
    
    public function document()
    {
        return $this->belongsTo(Document::class);
    }
    
    public function process()
    {
        return $this->belongsTo(DocumentProcess::class, 'document_process_id');
    }
    
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
