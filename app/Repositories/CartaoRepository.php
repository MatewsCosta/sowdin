<?php

namespace App\Repositories;

use App\Models\cartao;

class CartaoRepository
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
        return cartao::latest()->get();
    }

    public function paginate($perPage = 10)
    {
        return Cartao::latest()->paginate($perPage);
    }

    public function find($id)
    {
        return Cartao::findOrFail($id);
    }

    public function create($data)
    {
        return Cartao::create($data);
    }

    public function update($id, $data)
    {
        $cartao = Cartao::findOrFail($id);

        $cartao->update($data);

        return $cartao;
    }

    public function delete($id)
    {
        return cartao::destroy($id);
    }
}
