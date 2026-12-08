<?php

namespace App\Http\Controllers;

use App\Models\Investments;
use App\Models\Meta;
use Illuminate\Http\Request;
use App\Repositories\MetaRepository;

class MetaController extends Controller
{
    private $repository;

    public function __construct(
        MetaRepository $repository
    ) {
        $this->repository = $repository;
    }

    // INDEX
    public function index()
    {
        $metas = $this->repository->all();

        return view(
            'metas.index',
            compact('metas')
        );
    }

    // CREATE
    public function create()
    {
        $investments =  Investments::all();
        return view(
            'metas.create',
            compact('investments')
        );
    }

    // STORE
    public function store(Request $request)
{
    $validated = $request->validate([

        'name' => 'required|max:255',

        'descricao' => 'nullable',

        'valor_alvo' => 'required|numeric',

        'prazo' => 'required|date',

        'prioridade' => 'required',

        'icone' => 'nullable',

        'cor' => 'nullable',

        'investments' => 'nullable|array',

        'investments.*' => 'exists:investments,id',

    ]);

    // CRIA META
    $meta = $this->repository->create($validated);

    // SALVA NA PIVOT
    if($request->has('investments')){

        $meta->investments()->attach(

            $request->investments

        );

    }

    return redirect()
        ->route('app.metas.index')
        ->with(
            'success',
            'Meta criada com sucesso!'
        );
}

    // EDIT
    public function edit($id)
    {
        $meta = Meta::with('investments')
            ->findOrFail($id);

        $investments = Investments::all();

        return view(
            'metas.edit',
            compact(
                'meta',
                'investments'
            )
        );
    }

    // UPDATE
    public function update(Request $request, $id)
{
    $validated = $request->validate([

        'name' => 'required|max:255',

        'descricao' => 'nullable',

        'valor_alvo' => 'required|numeric',

        'prazo' => 'required|date',

        'prioridade' => 'required',

        'icone' => 'nullable',

        'cor' => 'nullable',

        'investments' => 'nullable|array',

        'investments.*' => 'exists:investments,id',

    ]);

    // BUSCA META
    $meta = $this->repository->find($id);

    // UPDATE META
    $meta->update($validated);

    // UPDATE PIVOT
    $meta->investments()->sync(

        $request->investments ?? []

    );

    return redirect()
        ->route('app.metas.index')
        ->with(
            'success',
            'Meta atualizada com sucesso!'
        );
}

    // DELETE
    public function destroy($id)
    {
        $this->repository->delete($id);

        return redirect()
            ->route('app.metas.index')
            ->with(
                'success',
                'Meta removida!'
            );
    }
}
