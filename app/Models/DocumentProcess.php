<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentProcess extends Model
{
    protected $fillable = [
        'user_id',
        'document_id',
        'advisor_id',
        'current_version',
        'status',
        'upload_deadline',
        'client_ready',
        'started_at',
        'completed_at',
    ];
    
    protected $casts = [
        'client_ready' => 'boolean',
        'upload_deadline' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function document()
    {
        return $this->belongsTo(Document::class);
    }
    
    public function advisor()
    {
        return $this->belongsTo(User::class, 'advisor_id');
    }
    
    public function versions()
    {
        return $this->hasMany(DocumentVersion::class);
    }
    
    public function reviews()
    {
        return $this->hasMany(DocumentReview::class);
    }
    
    public function messages()
    {
        return $this->hasMany(UserMessage::class);
    }
}
