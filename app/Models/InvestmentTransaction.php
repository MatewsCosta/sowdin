<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvestmentTransaction extends Model
{
    public function investment()
{
    return $this->belongsTo(Investment::class);
}
}
