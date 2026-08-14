<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    protected $table = 'students';

    public function phone(): HasOne
   
    {
        return $this->hasOne(phone::class);
        
        // return $this->hasOne(Phone::class, 'student_id');
    }
}
