<?php

namespace App\Services;

use App\Models\Despesa;
use App\Models\Investments;

class ReservaEmergenciaService
{
    /*
    |--------------------------------------------------------------------------
    | DESPESAS RECORRENTES
    |--------------------------------------------------------------------------
    */

    public function despesasMensais($userId)
    {
        return Despesa::where(

            'user_id',
            $userId

        )

        ->where(
            'recorrencia',
            true
        )

        ->sum('valor');
    }

    /*
    |--------------------------------------------------------------------------
    | RESERVA IDEAL
    |--------------------------------------------------------------------------
    */

    public function calcularMetas($valorMensal)
    {
        return [

            'essencial' => $valorMensal * 3,

            'ideal' => $valorMensal * 6,

            'blindado' => $valorMensal * 9,

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RESERVA ATUAL
    |--------------------------------------------------------------------------
    */

    public function reservaAtual($userId)
    {
        return Investments::where(

            'user_id',
            $userId

        )

        ->where(
            'reserva_emergencia',
            true
        )

        ->sum('valor_inicial');
    }

    /*
    |--------------------------------------------------------------------------
    | MESES COBERTOS
    |--------------------------------------------------------------------------
    */

    public function mesesCobertos(
        $reservaAtual,
        $despesaMensal
    )
    {
        if($despesaMensal <= 0){

            return 0;

        }

        return
            $reservaAtual / $despesaMensal;
    }

    /*
    |--------------------------------------------------------------------------
    | SCORE FINANCEIRO
    |--------------------------------------------------------------------------
    */

    public function score($meses)
    {
        if($meses < 1){

            return [

                'nivel' => 'Crítico',

                'cor' => 'red',

                'emoji' => '🟥'

            ];

        }

        if($meses < 3){

            return [

                'nivel' => 'Baixo',

                'cor' => 'orange',

                'emoji' => '🟧'

            ];

        }

        if($meses < 6){

            return [

                'nivel' => 'Estável',

                'cor' => 'yellow',

                'emoji' => '🟨'

            ];

        }

        if($meses < 9){

            return [

                'nivel' => 'Seguro',

                'cor' => 'green',

                'emoji' => '🟩'

            ];

        }

        return [

            'nivel' => 'Blindado',

            'cor' => 'purple',

            'emoji' => '🟪'

        ];
    }
}