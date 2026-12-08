<?php

namespace App\Repositories;

use App\Models\Category;

class CategoryRepository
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

        return Category::latest()->get();
    }

    public function find($id)
    {
        return Category::findOrFail($id);
    }

    public function create($data)
    {
        return Category::create($data);
    }

    public function update($id, $data)
    {

        $category = Category::findOrFail($id);

        $category->update($data);

        return $category;
    }

    public function delete($id)
    {
        return Category::destroy($id);
    }
}
