<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', // ID of the user sending the message
        'sellprod_id', // Associated Sellprod product ID
        'message', // The message content
    ];

    // Define relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sellprod()
    {
        return $this->belongsTo(Sellprod::class);
    }
}
