<?php

namespace App\Repositories;

use App\Models\Meta;

class MetaRepository
{
    public function all()
    {
        return Meta::latest()
            ->paginate(10);
    }

    public function find($id)
    {
        return Meta::findOrFail($id);
    }

    public function create($data)
    {
        return Meta::create($data);
    }

    public function update($id, $data)
    {
        $meta = Meta::findOrFail($id);

        $meta->update($data);

        return $meta;
    }

    public function delete($id)
    {
        return Meta::destroy($id);
    }
}