<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;




class Ratingfeedback extends Model
{
   
    use HasFactory;

    protected $fillable = [
        'sellprod_id',   // The product being rated
        'user_id',       // Parent user leaving the feedback
        'buyer_id',      // The buyer being rated
        'rating',        // Rating from 1 to 5
        'feedback'       // The feedback content
    ];

    // Feedback belongs to a product (SellProduct)
    public function sellprod()
    {
        return $this->belongsTo(Sellprod::class);
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }



public function seller()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function buyer()
{
    return $this->belongsTo(User::class, 'buyer_id');
}

public function product()
{
    return $this->belongsTo(Sellprod::class, 'sellprod_id');
}

 public function rates()
    {
        return $this->belongsTo(Sellprod::class,'buyer_id');
    }

}
