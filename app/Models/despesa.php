<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

use Illuminate\Database\Eloquent\Model;

class Despesa extends Model
{

    protected $table = 'despesas';

    protected $fillable = [
        'category_id',
        'credit_card_id',
        'valor',
        'data',
        'descricao',
        'recorrencia',
        'status',
        'user_id',
        'banco'
    ];

    //  BOA PRÁTICA (tipagem automática)
    protected $casts = [
        'valor' => 'decimal:2',
        'data' => 'date',
        'recorrencia' => 'boolean'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */

    // Categoria da despesa
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Cartão de crédito (se houver)
    public function creditCard()
    {
        return $this->belongsTo(
            Cartao::class,
            'credit_card_id'
        );
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected static function booted()
    {
        // 🔐 SALVAR USER_ID AUTOMATICAMENTE
        static::creating(function ($model) {

            if (auth()->check()) {

                $model->user_id = auth()->id();
            }
        });

        // 🔐 FILTRO MULTI-TENANT
        static::addGlobalScope('user', function (Builder $builder) {

            if (auth()->check()) {

                $builder->where('user_id', auth()->id());
            }
        });
    }
}
