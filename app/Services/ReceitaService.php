<?php

namespace App\Services;

use App\Repositories\ReceitaRepository;
use App\Models\Receita;
class ReceitaService
{
    protected $repository;

    public function __construct(ReceitaRepository $repository)
    {
        $this->repository = $repository;
    }

    // Listagem com total
    public function listar($filters = [])
    {
        $despesas = $this->repository->all($filters);
        $total = $despesas->sum('valor');

        return [
            'data' => $despesas,
            'total' => $total
        ];
    }

    // Criar despesa
    public function criar(array $data)
    {
        $data['recorrencia'] = $data['recorrencia'] ?? false;

        return $this->repository->create($data);
    }

    //  Atualizar despesa
    public function atualizar($id, array $data)
    {
        $data['recorrencia'] = isset($data['recorrencia']);

        return $this->repository->update($id, $data);
    }

    // Remover
    public function deletar($id)
    {
        return $this->repository->delete($id);
    }

    //  Buscar
    public function buscar($id)
    {
        return $this->repository->find($id);
    }
}