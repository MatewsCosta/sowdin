<?php

namespace App\Services;

use App\Models\Despesa;
use App\Models\Investments;

class EmergencyReserveService
{
    /*
    |--------------------------------------------------------------------------
    | DESPESAS RECORRENTES MENSAIS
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
    | METAS DA RESERVA
    |--------------------------------------------------------------------------
    */

    public function metas($valorMensal)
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
        $investimentos = Investments::where(

            'user_id',
            $userId

        )

        ->where(
            'reserva_emergencia',
            true
        )

        ->get();

        $total = 0;

        foreach($investimentos as $inv){

            $valor =
                $inv->valor_inicial
                +
                ($inv->aporte ?? 0);

            $total += $valor;
        }

        return $total;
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
    | PROGRESSO
    |--------------------------------------------------------------------------
    */

    public function progresso(
        $reservaAtual,
        $metaIdeal
    )
    {
        if($metaIdeal <= 0){

            return 0;

        }

        return min(

            ($reservaAtual / $metaIdeal) * 100,

            100

        );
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

                'emoji' => '🟥',

                'descricao' =>
                    'Sua reserva está muito baixa.'

            ];

        }

        if($meses < 3){

            return [

                'nivel' => 'Baixo',

                'cor' => 'orange',

                'emoji' => '🟧',

                'descricao' =>
                    'Você ainda possui pouca proteção financeira.'

            ];

        }

        if($meses < 6){

            return [

                'nivel' => 'Estável',

                'cor' => 'yellow',

                'emoji' => '🟨',

                'descricao' =>
                    'Sua reserva já oferece certa estabilidade.'

            ];

        }

        if($meses < 9){

            return [

                'nivel' => 'Seguro',

                'cor' => 'green',

                'emoji' => '🟩',

                'descricao' =>
                    'Você possui boa proteção financeira.'

            ];

        }

        return [

            'nivel' => 'Blindado',

            'cor' => 'purple',

            'emoji' => '🟪',

            'descricao' =>
                'Sua reserva está extremamente sólida.'

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RECOMENDAÇÃO
    |--------------------------------------------------------------------------
    */

    public function recomendacao($meses)
    {
        if($meses < 3){

            return
                'Priorize liquidez diária e aportes mensais.';

        }

        if($meses < 6){

            return
                'Continue aumentando sua reserva gradualmente.';

        }

        if($meses < 9){

            return
                'Sua reserva já está em um ótimo nível.';

        }

        return
            'Sua reserva está blindada financeiramente.';
    }

    /*
    |--------------------------------------------------------------------------
    | ALERTAS
    |--------------------------------------------------------------------------
    */

    public function alerta($meses)
    {
        if($meses < 1){

            return
                '⚠️ Sua reserva cobre menos de 1 mês.';

        }

        if($meses < 3){

            return
                '⚠️ Sua reserva ainda está baixa.';

        }

        if($meses >= 6){

            return
                '🎉 Sua reserva está saudável.';

        }

        return null;
    }
}