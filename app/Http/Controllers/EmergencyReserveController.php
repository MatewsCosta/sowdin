<?php

namespace App\Http\Controllers;

use App\Services\EmergencyReserveService;
use Illuminate\Http\Request;

class EmergencyReserveController extends Controller
{

    public function index(
        EmergencyReserveService $service
    ) {
        $userId = auth()->id();

        // DESPESAS
        $despesaMensal =
            $service->despesasMensais($userId);

        // METAS
        $metas =
            $service->metas($despesaMensal);

        // RESERVA
        $reservaAtual =
            $service->reservaAtual($userId);

        // MESES COBERTOS
        $meses =
            $service->mesesCobertos(
                $reservaAtual,
                $despesaMensal
            );

        // SCORE
        $score =
            $service->score($meses);

        // PROGRESSO
        $progresso =
            $service->progresso(
                $reservaAtual,
                $metas['ideal']
            );

        // ALERTA
        $alerta =
            $service->alerta($meses);

        // RECOMENDAÇÃO
        $recomendacao =
            $service->recomendacao($meses);

        return view(

            'reserva.index',

            compact(

                'despesaMensal',

                'metas',

                'reservaAtual',

                'meses',

                'score',

                'progresso',

                'alerta',

                'recomendacao'
            )
        );
    }
}
