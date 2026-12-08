<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Investments;
use App\Models\InvestmentTransaction;
use App\Models\InvestmentSnapshot;

class InvestmentController extends Controller
{

    public function index()
    {
        // =========================
        // 📊 QUERY BASE
        // =========================
        $query = Investments::with([
            'transactions',
            'snapshots'
        ]);

        // =========================
        // 📄 PAGINAÇÃO
        // =========================
        $investments = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // =========================
        // 📈 DADOS COMPLETOS
        // =========================
        $allInvestments = $query->get();

        // =========================
        // 💰 TOTAL INVESTIDO
        // =========================
        $totalInvestido = $allInvestments->sum('valor_inicial');

        // =========================
        // 📈 PROJEÇÃO
        // =========================
        $totalProjetado = 0;

        foreach ($allInvestments as $inv) {

            $valor = $inv->valor_inicial;

            $taxa = ($inv->taxa ?? 0) / 100;

            for ($i = 1; $i <= 12; $i++) {

                $valor = $valor * (1 + $taxa);
            }

            $totalProjetado += $valor;
        }

        // =========================
        // 📊 EVOLUÇÃO MENSAL
        // =========================
        $labels = [];
        $grafico = [];

        for ($i = 5; $i >= 0; $i--) {

            $mes = now()->subMonths($i);

            $labels[] = $mes->format('M/Y');

            $totalMes = 0;

            foreach ($allInvestments as $inv) {

                $totalMes += $inv->valor_inicial;
            }

            $grafico[] = $totalMes;
        }

        // =========================
        // 🎯 META
        // =========================
        $meta = 10000;

        $progresso = $totalInvestido > 0
            ? ($totalInvestido / $meta) * 100
            : 0;

        // =========================
        // 🧠 POR TIPO
        // =========================
        $porTipo = $allInvestments
            ->groupBy('tipo')
            ->map(function ($items) {

                return $items->sum('valor_inicial');
            });
          $valorInvestido = $totalInvestido;
        // =========================
        // 💰 TOTAL INVESTIDO REAL
        // =========================
        $totalInvestido = 0;

        foreach ($allInvestments as $inv) {

            $totalInvestido +=
                $inv->transactions
                ->where('tipo', 'aporte')
                ->sum('valor');
        }

        // =========================
        // 📈 VALOR ATUAL
        // =========================
        $valorAtual = 0;

        foreach ($allInvestments as $inv) {

            $ultimo = $inv->snapshots->last();

            $valorAtual +=
                $ultimo->valor_atual ?? 0;
        }
        // =========================
        // 📊 LUCRO
        // =========================
        $lucro = $valorAtual - $totalInvestido;

        // =========================
        // 📅 SNAPSHOTS
        // =========================
        $snapshots = InvestmentSnapshot::orderBy('data')->get();

        $valores = [];

        foreach ($snapshots as $snap) {

            $valores[] = $snap->valor_atual;
        }

        // =========================
        // 🧁 DISTRIBUIÇÃO
        // =========================
        $tipos = $allInvestments->groupBy('tipo');

        $categoriasLabels = [];

        $categoriasValores = [];

        foreach ($tipos as $tipo => $items) {

            $categoriasLabels[] = ucfirst($tipo);

            $soma = 0;

            foreach ($items as $inv) {

                $soma +=
                    $inv->transactions->sum('valor');
            }

            $categoriasValores[] = $soma;
        }

        // =========================
        // 📈 PROJEÇÃO
        // =========================
        $projecao = $this->calcularProjecao(
            1000,
            1,
            24,
            200
        );

        // =========================
        // 🎯 META
        // =========================
        $mesesMeta = $this->calcularMeta(
            1000,
            0.01,
            200,
            10000
        );

        // =========================
        // 🔔 ALERTA
        // =========================
        $alerta = $this->verificarPerformance(
            $valorAtual,
            $totalInvestido
        );

        // =========================
        // ⚖️ RANKING
        // =========================
        $ranking = $this->compararInvestimentos(
            $allInvestments
        );

        // =========================
        // 📊 DATASETS
        // =========================
        $datasets = [
            [
                'label' => 'Tesouro',
                'data' => [1000, 1200, 1400, 1800],
                'borderColor' => '#22c55e'
            ],
            [
                'label' => 'Ações',
                'data' => [1000, 900, 1500, 2200],
                'borderColor' => '#3b82f6'
            ],
            [
                'label' => 'CDI',
                'data' => [1000, 1100, 1200, 1300],
                'borderColor' => '#f59e0b'
            ]
        ];
    

        // =========================
        // 🚀 VIEW
        // =========================
        return view('investments.index', compact(
            'investments',
            'totalInvestido',
            'totalProjetado',
            'grafico',
            'labels',
            'meta',
            'progresso',
            'porTipo',
            'valorAtual',
            'lucro',
            'valores',
            'categoriasLabels',
            'categoriasValores',
            'projecao',
            'mesesMeta',
            'alerta',
            'ranking',
            'datasets',
            'valorInvestido'
        ));
    }

    public function dashboard()
    {
        $investments = Investments::with(['transactions', 'snapshots'])->get();

        // 💰 total investido
        $totalInvestido = $investments->sum(function ($i) {

            $aportes = $i->transactions->sum('valor');

            return $aportes > 0 ? $aportes : $i->valor_inicial;
        });

        // 📈 valor atual
        $valorAtual = $investments->sum(function ($i) {

            return optional($i->snapshots->last())->valor_atual
                ?? $i->valor_inicial;
        });

        // 📊 lucro
        $lucro = $valorAtual - $totalInvestido;

        // 📈 evolução real (snapshot)
        $snapshots = InvestmentSnapshot::orderBy('data')->get();

        $labels = $snapshots->pluck('data')->map(
            fn($d) => \Carbon\Carbon::parse($d)->format('M/Y')
        );

        // 📈 valores
        $valores = $snapshots
            ->pluck('valor_atual')
            ->filter()
            ->values()
            ->toArray();

        // 🔥 fallback aqui
        if (empty($valores)) {
            $valores = [1000, 1200, 1500, 1400, 1800];
        }
        // 📊 distribuição
        $categorias = $investments->groupBy('tipo');

        $categoriasLabels = $categorias->keys();
        $categoriasValores = $categorias->map(
            fn($items) => $items->sum(fn($i) => $i->transactions->sum('valor'))
        )->values();

        // 🏆 ranking real
        $ranking = $investments->map(function ($inv) {

            $investido = $inv->transactions->sum('valor');
            $atual = optional($inv->snapshots->last())->valor_atual ?? 0;

            return [
                'name' => $inv->nome,
                'retorno' => $atual - $investido,
                'percent' => $investido > 0
                    ? (($atual - $investido) / $investido) * 100
                    : 0
            ];
        })->sortByDesc('retorno')->values();

        // 📊 datasets dinâmicos
        $datasets = $investments->map(function ($inv) {
            return [
                'label' => $inv->nome,
                'data' => $inv->snapshots
                    ->pluck('valor_atual')
                    ->filter() // 🔥 remove null
                    ->values()
                    ->toArray(),
                'borderColor' => $inv->cor ?? '#22c55e',
            ];
        })->values()->toArray();

        // 📈 valores do gráfico principal
        $valores = $snapshots
            ->pluck('valor_atual')
            ->filter() // 🔥 remove null
            ->values()
            ->toArray();

        return view('investments.dashboard', compact(
            'totalInvestido',
            'valorAtual',
            'lucro',
            'labels',
            'valores',
            'categoriasLabels',
            'categoriasValores',
            'ranking',
            'datasets'
        ));
    }

    function calcularProjecao($valorInicial, $taxa, $meses, $aporteMensal = 0)
    {
        $resultado = [];

        $valor = $valorInicial;
        $taxa = $taxa / 100;

        for ($i = 1; $i <= $meses; $i++) {

            $valor = ($valor + $aporteMensal) * (1 + $taxa);

            $resultado[] = round($valor, 2);
        }

        return $resultado;
    }


    function calcularMeta($valorInicial, $taxa, $aporte, $meta)
    {
        $valor = $valorInicial;
        $mes = 0;

        while ($valor < $meta) {
            $valor = ($valor + $aporte) * (1 + $taxa);
            $mes++;
        }

        return $mes;
    }

    function verificarPerformance($valorAtual, $valorInvestido)
    {
        // 🛑 evita divisão por zero
        if ($valorInvestido <= 0) {
            return '⚠️ Sem dados suficientes';
        }

        $rentabilidade = (($valorAtual - $valorInvestido) / $valorInvestido) * 100;

        if ($rentabilidade < 0) {
            return '⚠️ Prejuízo';
        }

        if ($rentabilidade < 5) {
            return '😐 Baixa performance';
        }

        return '🚀 Boa performance';
    }
    function compararInvestimentos($investments)
    {
        return collect($investments)->map(function ($inv) {

            $investido = $inv->transactions->sum('valor');
            $atual = optional($inv->snapshots->last())->valor_atual ?? 0;

            $retorno = $atual - $investido;

            return [
                'name' => $inv->nome,
                'retorno' => $retorno
            ];
        })->sortByDesc('retorno')->values();
    }
    public function create()
    {
        return view('investments.create');
    }

    public function store(Request $request)
    {


        $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'required|string',
            'valor_inicial' => 'required|numeric',
            'aporte' => 'nullable|numeric',
            'data_inicio' => 'required|date',
            'data_retirada' => 'nullable|date',
            'taxa' => 'nullable|numeric',
            'indexador' => 'nullable|string',
            'cor' => 'nullable|string',
        ]);

        Investments::create([
            'nome' => $request->nome,
            'tipo' => $request->tipo,
            'valor_inicial' => $request->valor_inicial,
            'aporte' => $request->aporte,
            'data_inicio' => $request->data_inicio,
            'data_retirada' => $request->data_retirada,
            'taxa' => $request->taxa,
            'indexador' => $request->indexador,
            'cor' => $request->cor,
            'ativo' => $request->has('ativo'),
        ]);

        return redirect()->route('app.investments.index')
            ->with('success', 'Investimento criado com sucesso 🚀');
    }

    public function edit($id)
    {
        $investment = Investments::findOrFail($id);

        return view('investments.edit', compact('investment'));
    }

    public function update(Request $request, $id)
    {
        $investment = Investments::findOrFail($id);


        $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'required|string',
            'valor_inicial' => 'nullable|numeric',
            'data_inicio' => 'required|date',
            'taxa' => 'nullable|numeric',
            'indexador' => 'nullable|string',
            'cor' => 'nullable|string',
        ]);

        $investment->update([
            'nome' => $request->nome,
            'tipo' => $request->tipo,
            'valor_inicial' => $request->valor_inicial ?? 0,
            'data_inicio' => $request->data_inicio,
            'taxa' => $request->taxa,
            'indexador' => $request->indexador,
            'cor' => $request->cor,
            'ativo' => $request->has('ativo'),
        ]);

        return redirect()
            ->route('viewinvestments.index')
            ->with('success', 'Investimento atualizado ✨');
    }

    public function destroy(Investments $investment)
    {
        try {

            $investment->delete();

            return redirect()
                ->route('app.investments.index')
                ->with('success', '💰 Investimento removido com sucesso!');
        } catch (\Exception $e) {

            return redirect()
                ->route('app.investments.index')
                ->with('error', '❌ Não foi possível remover o investimento.');
        }
    }
}
