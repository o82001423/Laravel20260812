<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Students extends Model
{
    public function phone(): HasOne
   
    {
        return $this->hasOne(phone::class);
       

    }
}
