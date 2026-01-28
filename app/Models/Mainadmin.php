<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // Extends Authenticatable
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mainadmin extends Authenticatable // Extends Authenticatable, not Model
{
    use HasFactory;

    // Fillable attributes
    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    // Mutator to hash the password before saving it to the database
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }
}
