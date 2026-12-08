<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Investments extends Model
{
    protected $table = 'investments';

    protected $fillable = [
        'nome',
        'tipo',
        'valor_inicial',
        'aporte', // ✅ novo
        'data_inicio',
        'data_retirada', // ✅ novo
        'taxa',
        'indexador',
        'cor',
        'ativo',
        'user_id'
    ];

    // 💰 TRANSAÇÕES
    public function transactions()
    {
        return $this->hasMany(InvestmentTransaction::class, 'investment_id');
    }

    // 📊 SNAPSHOTS (valor ao longo do tempo)
    public function snapshots()
    {
        return $this->hasMany(InvestmentSnapshot::class, 'investment_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected static function booted()
    {
        // 🔐 SALVA USER_ID AUTOMATICAMENTE
        static::creating(function ($model) {

            if (auth()->check()) {

                $model->user_id = auth()->id();
            }
        });

        // 🔐 MULTI-TENANT
        static::addGlobalScope('user', function (Builder $builder) {

            if (auth()->check()) {

                $builder->where(
                    'user_id',
                    auth()->id()
                );
            }
        });
    }

    public function metas()
    {
        return $this->belongsToMany(

            Meta::class,

            'meta_investments',

            'investment_id',

            'meta_id'

        );
    }
}
