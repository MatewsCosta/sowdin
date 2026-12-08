<?php

namespace App\Http\Controllers;

use App\Models\Receita;
use App\Models\Despesa;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function index()
    {
        // =========================
        // 💰 TOTAIS
        // =========================
        $receitasTotal = Receita::sum('valor');
        $despesasTotal = Despesa::sum('valor');
        $saldo = $receitasTotal - $despesasTotal;

        // =========================
        // 📅 MÊS ATUAL
        // =========================
        $mesAtualReceita = Receita::whereMonth('data', now()->month)->sum('valor');
        $mesAtualDespesa = Despesa::whereMonth('data', now()->month)->sum('valor');

        // =========================
        // 📊 COMPARATIVO
        // =========================
        $mesAnterior = now()->subMonth();

        $receitaAnterior = Receita::whereMonth('data', $mesAnterior->month)->sum('valor');

        $variacao = $mesAtualReceita - $receitaAnterior;

        // =========================
        // 📈 EVOLUÇÃO 12 MESES
        // =========================
        $labels = [];
        $receitasData = [];
        $despesasData = [];
        $saldoData = [];

        for ($i = 11; $i >= 0; $i--) {

            $mes = now()->subMonths($i);

            $labels[] = $mes->format('M/Y');

            $r = Receita::whereMonth('data', $mes->month)->sum('valor');
            $d = Despesa::whereMonth('data', $mes->month)->sum('valor');

            $receitasData[] = $r;
            $despesasData[] = $d;
            $saldoData[] = $r - $d;
        }

        // =========================
        // 🧁 CATEGORIA
        // =========================
        $categorias = Despesa::with('category')
            ->get()
            ->groupBy('category.name');

        $categoriasLabels = [];
        $categoriasValores = [];

        foreach ($categorias as $nome => $items) {
            $categoriasLabels[] = $nome;
            $categoriasValores[] = $items->sum('valor');
        }

        // =========================
        // 🔁 RECORRÊNCIA
        // =========================
        $despesasRecorrentes = Despesa::where('recorrencia', 1)->sum('valor');
        $despesasUnicas = Despesa::where('recorrencia', 0)->sum('valor');
        $recorrentesMes = Despesa::where('recorrencia', 1)->whereMonth('data', $mes->month)->sum('valor');

        // =========================
        // 🔥 TOP GASTOS
        // =========================
        $topDespesas = Despesa::orderByDesc('valor')->take(5)->get();

        // =========================
        // 📊 MÉDIA + PREVISÃO
        // =========================
        $gastoMedio = $despesasTotal / max(now()->day, 1);
        $previsao = $gastoMedio * now()->daysInMonth;

        // =========================
        // 🔔 ALERTA
        // =========================
        $alerta = null;

        if ($mesAtualDespesa > $mesAtualReceita * 0.8) {
            $alerta = '⚠️ Você está gastando muito!';
        }

        // =========================
        // 🎯 META
        // =========================
        $meta = 1000;
        $progresso = ($saldo / $meta) * 100;
        $saldoMes = ($mesAtualReceita - $mesAtualDespesa);

        // =========================
        // 📌 ÚLTIMOS
        // =========================
        $ultimasReceitas = Receita::latest()->take(5)->get();
        $ultimasDespesas = Despesa::latest()->take(5)->get();
        $labelsMeses = [];
        $recorrentesData = [];
        $unicasData = [];

        for ($i = 5; $i >= 0; $i--) {

            $mes = now()->subMonths($i);

            $labelsMeses[] = $mes->format('M/Y');

            $recorrentes = Despesa::where('recorrencia', 1)
                ->whereMonth('data', $mes->month)
                ->whereYear('data', $mes->year)
                ->sum('valor');

            $unicas = Despesa::where('recorrencia', 0)
                ->whereMonth('data', $mes->month)
                ->whereYear('data', $mes->year)
                ->sum('valor');

            $recorrentesData[] = $recorrentes;
            $unicasData[] = $unicas;
        }

        return view('dashboard.index', compact(
            'receitasTotal',
            'despesasTotal',
            'saldo',
            'mesAtualReceita',
            'mesAtualDespesa',
            'variacao',
            'labels',
            'receitasData',
            'despesasData',
            'saldoData',
            'categoriasLabels',
            'categoriasValores',
            'despesasRecorrentes',
            'despesasUnicas',
            'topDespesas',
            'gastoMedio',
            'previsao',
            'alerta',
            'meta',
            'progresso',
            'ultimasReceitas',
            'ultimasDespesas',
            'saldoMes',
            'recorrentesMes',
            'labelsMeses',
            'recorrentesData',
            'unicasData',
        ));
    }
}
