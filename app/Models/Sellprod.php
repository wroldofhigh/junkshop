<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sellprod extends Model
{
    use HasFactory;


    protected $table = 'sellprod';
   
    protected $fillable = [
        'selling_id',
        'user_id', 
        'first_name', 
        'last_name', 
        'category',
         'proof_image', 
         'status',
    ];

    
    protected $casts = [
        'category' => 'string',   // Cast category as a string (comma-separated list)
        'proof_image' => 'array', // Cast proof_image as an array (JSON-decoded)
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Define the relationship with the User model (seller of the product).
     * A Sellprod also belongs to a User via 'selling_id'.
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'selling_id');
    }


      // Define the relationship to messages
      public function messages()
      {
          return $this->hasMany(Message::class);
      }

      public function ratingsfeedback()
    {
        return $this->hasMany(Ratingfeedback::class,'buyer_id');
    }
  
      



}
