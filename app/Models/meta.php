<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meta extends Model
{
    protected $table = 'metas';

    protected $fillable = [

        'user_id',

        'name',

        'descricao',

        'valor_alvo',

        'valor_atual',

        'prazo',

        'prioridade',

        'icone',

        'cor',

        'concluida'

    ];

    protected static function booted()
    {
        static::creating(function ($model) {

            $model->user_id = auth()->id();
        });
    }

    // RELAÇÃO
    public function investments()
    {
        return $this->belongsToMany(

            Investments::class,

            'meta_investments',

            'meta_id',

            'investment_id'

        );
    }
}
