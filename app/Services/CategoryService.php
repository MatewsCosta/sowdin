<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use Illuminate\Support\Str;

class CategoryService
{

    private $repository;

    public function __construct(CategoryRepository $repository)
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
