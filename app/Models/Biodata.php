<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Biodata extends Model
{
    protected $fillable = [
        'name', 'age', 'institution', 'course', 
        'address', 'experience', 'hobby', 'skills', 'profile_image'
    ];
}
