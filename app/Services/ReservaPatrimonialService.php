<?php

namespace App\Services;

use App\Models\Investments;

class ReservaPatrimonialService
{
    public function calcularReservaAtual($userId)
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

        foreach ($investimentos as $inv) {

            $valor =
                $inv->valor_inicial
                +
                ($inv->aporte ?? 0);

            $total += $valor;
        }

        return $total;
    }
}
