<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Cartao extends Model
{
    protected $table = 'cartoes';

    protected $fillable = [
        'name',
        'limit',
        'closing_day',
        'due_day',
        'valor_fatura',
        'user_id'
    ];

    protected $casts = [
        'limit' => 'decimal:2',
        'valor_fatura' => 'decimal:2',
        'closing_day' => 'date',
        'due_day' => 'date'
    ];


    public function despesas()
{
    return $this->hasMany(
        Despesa::class,
        'credit_card_id'
    );
}
    public function miles()
    {
        return $this->hasMany(Milha::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted() { 

        // SALVAR user_id AUTOMATICAMENTE
        static::creating(function ($model) {

            if (auth()->check()) {
                $model->user_id = auth()->id();
            }
        });

        static::addGlobalScope('user', function (Builder $builder) {

            if (auth()->check()) {
                
                $builder->where('user_id', auth()->id());
            }
        });
    }
}
