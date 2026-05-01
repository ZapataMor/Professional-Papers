<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserMessage extends Model
{
    protected $fillable = [
        'document_process_id',
        'sender_id',
        'receiver_id',
        'message',
        'read_at',
    ];
    
    
    protected $casts = [
        'read_at' => 'datetime',
    ];
    
    public function process()
    {
        return $this->belongsTo(DocumentProcess::class, 'document_process_id');
    }
    
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
    
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
