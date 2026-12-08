<?php

namespace App\Repositories;
use App\Models\Despesa;

class DespesaRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function all()
    {

        return Despesa::latest()->get();
    }

    public function find($id)
    {
        return Despesa::findOrFail($id);
    }

    public function create($data)
    {
        return Despesa::create($data);
    }

    public function update($id, $data)
    {

        $despesa = Despesa::findOrFail($id);

        $despesa->update($data);

        return $despesa;
    }

    public function delete($id)
    {
        return Despesa::destroy($id);
    }
}
