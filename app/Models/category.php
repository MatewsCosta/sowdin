<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{    

    protected $table = 'categories';

    protected $fillable = [
        'user_id',
        'key',
        'name',
        'description'

    ];
    public function receitas()
    {
        return $this->hasMany(Receita::class);
    }

    public function despesas()
    {
        return $this->hasMany(Despesa::class);
    }
}
