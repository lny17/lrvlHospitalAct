<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    public function appointments()
    {
        return $this->hasMany(appointments::class);
    }
}

