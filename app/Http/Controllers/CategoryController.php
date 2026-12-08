<?php

namespace App\Http\Controllers;

use App\Repositories\CategoryRepository;

use App\Models\category;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

    private $repository;

    public function __construct(CategoryRepository $repository)
    {

        $this->repository = $repository;
    }



    //public function index(Request $request) {

    // $categories = Category::latest()->get();

    // 🔥 SE FOR AJAX → retorna JSON
    // if ($request->expectsJson()) {
    //   return response()->json([
    //    'data' => $categories
    // ]);
    // }

    // 👉 se for navegador normal
    //  return view('categoria.index',compact('categories'));
    // }

    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories = $query->latest()->get();

        return view('categoria.index', compact('categories'));
    }

    public function create()
    {
        return view('categoria.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'nullable'
        ]);

        $validated['user_id'] = auth()->id();

        $validated['key'] = Str::slug($validated['name']);

        Category::create($validated);

        return redirect()
            ->route('app.categories.index')
            ->with('success', 'Categoria criada com sucesso');
    }
    // ATUALIZAR
    public function edit($id)
    {

        $category = $this->repository->find($id);
        return view('categoria.edit', compact('category'));
    }
    public function update(Request $request, $id)
    {

        $data = $request->all();

        $this->repository->update($id, $data);
        return redirect()->route('app.categories.index');
    }

    // DELETAR
    public function destroy(Category $category)
    {

        $category->delete();

        return redirect()->route('app.categories.index');
    }
}
