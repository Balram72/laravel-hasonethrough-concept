<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    public function Companie()
    {
        return $this->hasOne(Companie::class);
    }
    public function PhoneNumber()
    {
        return $this->hasOneThrough(Phone_number::class, Companie::class);
    }
}
