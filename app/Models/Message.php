<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Message extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'message',
    ];

    /**
     * Sender relation
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Receiver relation
     */
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
