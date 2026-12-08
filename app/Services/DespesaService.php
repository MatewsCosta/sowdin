<?php

namespace App\Services;

use App\Models\Despesa;
use Carbon\Carbon;

use App\Repositories\DespesaRepository;
use Illuminate\Support\Str;

class DespesaService
{
    /**
     * Create a new class instance.
     */
    private $repository;

    public function __construct(DespesaRepository $repository)
    {
        $this->repository = $repository;
    }

    public function create($data)
    {

        $data['key'] = Str::slug($data['name']);

        return $this->repository->create($data);
    }

    public function update($id, $data)
    {

        $data['key'] = Str::slug($data['name']);

        return $this->repository->update($id, $data);
    }

    public function gerarRecorrentes()
    {
        $despesas = Despesa::where('recorrencia', true)->get();

        foreach ($despesas as $despesa) {

            for ($i = 1; $i <= 6; $i++) {

                $novaData = Carbon::parse($despesa->data)->addMonths($i);

                // evita duplicar
                $existe = Despesa::where('descricao', $despesa->descricao)
                    ->whereDate('data', $novaData)
                    ->exists();

                if (!$existe) {

                    Despesa::create([
                        'descricao' => $despesa->descricao,
                        'valor' => $despesa->valor,
                        'data' => $novaData,
                        'recorrencia' => true,
                        'category_id' => $despesa->category_id
                    ]);
                }
            }
        }
    }
}
