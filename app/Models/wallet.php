<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class wallet extends Model
{
    public function investments()
    {
        return $this->hasMany(Invest::class);
    }
}
