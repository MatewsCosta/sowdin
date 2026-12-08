<?php

namespace App\Repositories;

use App\Models\Receita;

class ReceitaRepository
{


    protected $model;

    public function __construct(Receita $despesa)
    {
        $this->model = $despesa;
    }

    // Listar todas
    public function all($filters = [])
    {
        $query = $this->model->with(['category']);

        // 🔎 BUSCA
        if (!empty($filters['search'])) {
            $query->where('descricao', 'like', '%' . $filters['search'] . '%');
        }

        // 📂 CATEGORIA
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // 📊 STATUS
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // 📅 PERÍODO
        if (!empty($filters['data_inicio'])) {
            $query->whereDate('data', '>=', $filters['data_inicio']);
        }

        if (!empty($filters['data_fim'])) {
            $query->whereDate('data', '<=', $filters['data_fim']);
        }

        // 📅 MÊS
        if (!empty($filters['mes'])) {
            $query->whereMonth('data', $filters['mes']);
        }

        // 📅 ANO
        if (!empty($filters['ano'])) {
            $query->whereYear('data', $filters['ano']);
        }

        return $query->latest()->get();
    }

    //  Buscar por ID
    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    //  Criar
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    // Atualizar
    public function update($id, array $data)
    {
        $model = $this->find($id);

        $allowed = collect($data)->only([
            'category_id',
            'valor',
            'data',
            'descricao',
            'recorrencia',
            'status'
        ])->toArray();

        $model->update($allowed);

        return $model;
    }
    //  Excluir
    public function delete($id)
    {
        $despesa = $this->find($id);
        return $despesa->delete();
    }

    // Total
    public function total($filters = [])
    {

        return $this->all($filters)->sum('valor');
    }
    
    public function totalMes($filters = [])
    {
        $query = $this->model;

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query
            ->whereMonth('data', now()->month)
            ->whereYear('data', now()->year)
            ->sum('valor');
    }
}
