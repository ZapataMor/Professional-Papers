<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewComment extends Model
{
    protected $fillable = [
        'document_review_id',
        'page_number',
        'section',
        'comment',
    ];
    
    public function review()
    {
        return $this->belongsTo(DocumentReview::class, 'document_review_id');
    }
}
