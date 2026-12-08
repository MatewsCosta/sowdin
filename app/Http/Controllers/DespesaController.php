<?php

namespace App\Http\Controllers;

use App\Repositories\DespesaRepository;
use App\Models\Despesa;
use App\Models\Category;
use App\Models\Cartao;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DespesaController extends Controller
{

    private $repository;

    public function __construct(DespesaRepository $repository)
    {
        $this->repository = $repository;
    }

    // LISTAGEM + PAGINAÇÃO + ORDENAÇÃO

    public function index(Request $request)
    {
        $query = Despesa::with(['category', 'creditCard']);

        // 🔍 FILTROS
        if ($request->filled('search')) {
            $query->where('descricao', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('data_inicio')) {
            $query->whereDate('data', '>=', $request->data_inicio);
        }

        if ($request->filled('data_fim')) {
            $query->whereDate('data', '<=', $request->data_fim);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('mes')) {
            $query->whereMonth('data', $request->mes);
        }

        if ($request->filled('ano')) {
            $query->whereYear('data', $request->ano);
        }

        // 💰 KPIs (ANTES da paginação)
        $totalDespesas = (clone $query)->sum('valor');

        $totalDespesasMes = (clone $query)
            ->whereBetween('data', [
                now()->startOfMonth(),
                now()->endOfMonth()
            ])
            ->sum('valor');

        $totalPagoMes = (clone $query)
            ->where('status', 'pago')
            ->whereBetween('data', [
                now()->startOfMonth(),
                now()->endOfMonth()
            ])
            ->sum('valor');

        // 📊 PAGINAÇÃO COM FILTROS
        $despesas = $query
            ->orderByRaw("
            CASE 
                WHEN MONTH(data) = ? AND YEAR(data) = ? THEN 0
                ELSE 1
            END
        ", [now()->month, now()->year])
            ->orderBy('data', 'desc')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::all();

        return view('despesa.index', compact(
            'despesas',
            'categories',
            'totalDespesas',
            'totalDespesasMes',
            'totalPagoMes'
        ));
    }

    // FORM CREATE
    public function create()
    {
        $categories = Category::all();
        $cartoes = Cartao::all();

        return view('despesa.create', compact('categories', 'cartoes'));
    }

    // SALVAR
    public function store(Request $request)
    {
        $validated = $request->validate([
            'descricao' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'valor' => 'required|numeric',
            'data' => 'required|date',
            'status' => 'required',
            'credit_card_id' => 'nullable|exists:cartoes,id'
        ]);

        // 🔐 multi-tenant
        $validated['user_id'] = auth()->id();

        // checkbox
        $validated['recorrencia'] = $request->has('recorrencia');

        // salvar apenas UMA vez
        $this->repository->create($validated);

        return redirect()->route('app.despesas.index')
            ->with('success', 'Despesa cadastrada com sucesso!');
    }
    // EDITAR
    public function edit($id)
    {

        $despesa = $this->repository->find($id);
        $categories = Category::all();
        $cartoes = Cartao::all();
        return view('despesa.edit', compact('despesa', 'categories', 'cartoes'));
    }

    // ATUALIZAR
    public function update(Request $request, $id)
    {
        $despesa = Despesa::findOrFail($id);

        // Validação
        $validated = $request->validate([
            'descricao' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0',
            'data' => 'required|date',
            'category_id' => 'required|exists:categories,id',
            'credit_card_id' => 'nullable|exists:cartoes,id',
            'status' => 'required',
        ]);

        // Checkbox (importante!)
        $validated['recorrencia'] = $request->has('recorrencia');

        // Atualiza
        $despesa->update($validated);

        // Redireciona com feedback
        return redirect()
            ->route('app.despesas.index')
            ->with('success', 'Despesa atualizada com sucesso!');
    }

    // DELETAR
    public function destroy(Despesa $despesa)
    {

        $despesa->delete();

        return redirect()->route('app.despesas.index')
            ->with('success', 'Despesa removida');
    }

    public function recorrencias(Request $request)
    {
        $query = Despesa::with([
            'category',
            'creditCard'
        ])
            ->where('recorrencia', true);

        // 🔍 BUSCA
        if ($request->filled('search')) {

            $query->where(
                'descricao',
                'like',
                '%' . $request->search . '%'
            );
        }

        // 📂 FILTRO CATEGORIA
        if ($request->filled('category_id')) {

            $query->where(
                'category_id',
                $request->category_id
            );
        }

        // 📅 MÊS
        if ($request->filled('mes')) {

            $query->whereMonth(
                'data',
                $request->mes
            );
        }

        // 📅 ANO
        if ($request->filled('ano')) {

            $query->whereYear(
                'data',
                $request->ano
            );
        }

        // 💰 KPI
        $totalRecorrente = (clone $query)
            ->sum('valor');

        // 📊 DISTRIBUIÇÃO
        $porCategoria = (clone $query)
            ->selectRaw('category_id, SUM(valor) as total')
            ->groupBy('category_id')
            ->with('category')
            ->get();

        // 📈 MÊS A MÊS
        $meses = [];

        $valores = [];

        for ($i = 5; $i >= 0; $i--) {

            $mes = now()->subMonths($i);

            $meses[] = $mes->format('M');

            $valores[] = (clone $query)

                ->whereMonth('data', $mes->month)

                ->whereYear('data', $mes->year)

                ->sum('valor');
        }

        // 📄 PAGINAÇÃO
        $despesas = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // 📂 CATEGORIAS
        $categories = Category::all();

        // 📊 MÉDIA MENSAL
        $mediaMensal = count($valores) > 0
            ? array_sum($valores) / count($valores)
            : 0;

        // 📈 CRESCIMENTO
        $primeiroMes = $valores[0] ?? 0;

        $ultimoMes = end($valores) ?: 0;

        $crescimento = $primeiroMes > 0
            ? (($ultimoMes - $primeiroMes) / $primeiroMes) * 100
            : 0;

        // 📅 PREVISÃO ANUAL
        $previsaoAnual = $mediaMensal * 12;

        // 🔁 RECORRENTES
        $recorrentes = $despesas;

        return view(
            'despesa.recorrencia.index',
            compact(
                'despesas',
                'recorrentes',
                'categories',
                'totalRecorrente',
                'porCategoria',
                'meses',
                'valores',
                'mediaMensal',
                'crescimento',
                'previsaoAnual'
            )
        );
    }
}
