<?php

namespace App\Http\Controllers;

use App\Repositories\CartaoRepository;
use Illuminate\Http\Request;

class CartaoController extends Controller
{

    private $repository;

    public function __construct(CartaoRepository $repository)
    {
        $this->repository = $repository;
    }

    // LISTAGEM
    public function index(Request $request)
    {

        $cartoes = $this->repository->paginate(10);

        return view('cartaos.index', compact('cartoes'));
    }

    // FORM CREATE
    public function create()
    {
        return view('cartaos.create');
    }

    // SALVAR
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'limit' => 'required|numeric',
            'closing_day' => 'required|date',
            'due_day' => 'required|date',
        ]);

        // valor inicial da fatura
        $validated['valor_fatura'] = 0;

        $this->repository->create($validated);

        return redirect()
            ->route('app.cartaos.index')
            ->with('success', 'Cartão criado com sucesso');
    }

    // EDITAR
    public function edit($id)
    {

        $cartao = $this->repository->find($id);

        return view('cartaos.edit', compact('cartao'));
    }

    // ATUALIZAR
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'limit' => 'required|numeric',
            'closing_day' => 'required|date',
            'due_day' => 'required|date'
        ]);

        $this->repository->update($id, $request->all());

        return redirect()->route('app.cartaos.index')
            ->with('success', 'Cartão atualizado');
    }

    // DELETAR
    public function destroy($id)
    {

        $this->repository->delete($id);

        return redirect()->route('app.cartaos.index')
            ->with('success', 'Cartão removido');
    }
}
