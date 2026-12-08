<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Receita extends Model
{
    protected $table = 'receitas';

    // Proteção contra mass assignment
    protected $fillable = [
        'category_id',
        'valor',
        'data',
        'recorrencia',
        'descricao',
        'status',
        'user_id'
    ];

    //  Casts (muito importante)
    protected $casts = [
        'valor' => 'decimal:2',
        'data' => 'date',
        'recorrencia' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */

    // Categoria da receita
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS (UX melhor)
    |--------------------------------------------------------------------------
    */

    // 💰 Valor formatado (R$)
    public function getValorFormatadoAttribute()
    {
        return number_format($this->valor, 2, ',', '.');
    }

    // Data formatada
    public function getDataFormatadaAttribute()
    {
        return $this->data->format('d/m/Y');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES (profissional)
    |--------------------------------------------------------------------------
    */

    // Filtrar por período
    public function scopePeriodo($query, $inicio, $fim)
    {
        return $query->whereBetween('data', [$inicio, $fim]);
    }

    // Apenas recorrentes
    public function scopeRecorrentes($query)
    {
        return $query->where('recorrencia', true);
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
        // FILTRAR DADOS DO USUÁRIO
        static::addGlobalScope('user', function (Builder $builder) {

            if (auth()->check()) {
                $builder->where('user_id', auth()->id());
            }
        });
    }
}
