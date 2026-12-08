<?php

namespace App\Services;

use App\Models\cartao;
use App\Repositories\CartaoRepository;
use Illuminate\Support\Str;

class CartaoService
{
    /**
     * Create a new class instance.
     */
     private $repository;

    public function __construct(CartaoRepository $repository)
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
}
