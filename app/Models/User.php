<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

  
      



    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'photo',
        'phone_number', // Add phone_number
        'address',      // Add address
        'latitude',     // Add latitude
        'longitude',    // Add longitude
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'latitude' => 'float',  // Cast latitude to float
            'longitude' => 'float', // Cast longitude to float
        ];
    }



    public function products()
    {
      return $this->hasMany(Product::class, 'user_id');
    }
 
//SELLING PRODUCS
    public function productsForSale()
    {
        // A user can have many products for sale (Sellprod) via 'user_id'
        return $this->hasMany(Sellprod::class, 'user_id');
    }

    public function productsSoldByUser()
    {
        return $this->hasMany(Sellprod::class, 'selling_id');
    }


     public function sellprods() {
        return $this->hasMany(Sellprod::class);
    }



//MESSAGES
    public function messages()
    {
        return $this->hasMany(Message::class);
    }
    
  
    public function user()
    {
        return $this->hasMany(Message::class, 'user_id');
    }
    


    //RATINGS
    public function sellerRatings()
    {
        return $this->hasMany(Ratingfeedback::class, 'user_id');
    }

    public function buyerRatings()
            {
    return $this->hasMany(Ratingfeedback::class, 'buyer_id');
        }

        
}
