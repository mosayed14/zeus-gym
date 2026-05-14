<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportMessage extends Model
{
    protected $fillable = ['conversation_id', 'sender', 'admin_id', 'message'];

    public function conversation()
    {
        return $this->belongsTo(SupportConversation::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
