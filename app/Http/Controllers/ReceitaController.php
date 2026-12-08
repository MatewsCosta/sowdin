<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\ReceitaRepository;
use App\Models\Category;
use App\Models\Cartao;
use App\Models\Receita;
use Carbon\Carbon;

class ReceitaController extends Controller
{
    private $repository;

    public function __construct(ReceitaRepository $repository)
    {
        $this->repository = $repository;
    }

    //  LISTAR
    public function index(Request $request)
    {
        $query = Receita::query();

        $receitas = $this->repository->all($request->all());

        $mes = request('mes', now()->month);
        $ano = request('ano', now()->year);

        $query = Receita::query();

        $totalRecebidoMes = (clone $query)
            ->where('status', 'recebido')
            ->whereMonth('data', $mes)
            ->whereYear('data', $ano)
            ->sum('valor');

        $totalAreceberMes = (clone $query)
            ->where('status', 'pendente')
            ->whereMonth('data', $mes)
            ->whereYear('data', $ano)
            ->sum('valor');

        $categories = Category::all();

        return view('receita.index', compact(
            'categories',
            'receitas',
            'totalRecebidoMes',
            'totalAreceberMes'
        ));
    }

    // FORM CREATE
    public function create()
    {
        $categories = Category::all();
        $cartoes = Cartao::all();

        return view('receita.create', compact('categories', 'cartoes'));
    }

    //  STORE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'descricao' => 'required|string|max:255',
            'valor' => 'required',
            'data' => 'required|date',
            'category_id' => 'required|exists:categories,id',

        ]);

        //  Corrigir valor
        $valor = str_replace('.', '', $request->valor);
        $valor = str_replace(',', '.', $valor);
        $validated['valor'] = $valor;

        //Checkbox
        $validated['recorrencia'] = $request->has('recorrencia');

        $this->repository->create($validated);

        return redirect()
            ->route('app.receitas.index')
            ->with('success', 'Receita cadastrada com sucesso!');
    }
    // EDIT
    public function edit($id)
    {
        $receitas = $this->repository->find($id);
        $categories = Category::all();
        $cartoes = Cartao::all();

        return view('receita.edit', compact('receitas', 'categories', 'cartoes'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {

        $data = $this->validateData($request);

        $receita = $this->repository->update($id, $data);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $receita
            ]);
        }

        return redirect()
            ->route('app.receitas.index')
            ->with('success', 'Despesa atualizada com sucesso!');
    }

    // 🗑 DELETE
    public function destroy($id)
    {
        $this->repository->delete($id);

        return view('receitas.index');
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDAÇÃO CENTRALIZADA
    |--------------------------------------------------------------------------
    */

    private function validateData(Request $request)
    {
        $validated = $request->validate([
            'descricao' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0',
            'data' => 'required|date',
            'category_id' => 'required|exists:categories,id',
            'credit_card_id' => 'nullable|exists:cartoes,id',
            'status' => 'required',
        ]);

        // ⚠️ Checkbox
        $validated['recorrencia'] = $request->has('recorrencia');

        return $validated;
    }
}
