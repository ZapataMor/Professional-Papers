<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentReview extends Model
{
    protected $fillable = [
        'document_process_id',
        'reviewed_by',
        'version_number',
        'general_comments',
        'recommendations',
    ];
    
    public function process()
    {
        return $this->belongsTo(DocumentProcess::class, 'document_process_id');
    }
    
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
    
    public function comments()
    {
        return $this->hasMany(ReviewComment::class);
    }
}
