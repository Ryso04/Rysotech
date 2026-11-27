<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
public function index()
{
    return view('admin.categories.index', [
        'categories' => Category::withCount('projects')->orderBy('name')->paginate(10),
    ]);
}

public function create()
{
    return view('admin.categories.create');
}

public function store(CategoryRequest $request)
{
    Category::create($request->validated());

    return redirect()->route('admin.categories.index')->with('success', 'Catégorie créée.');
}

public function edit(Category $category)
{
    return view('admin.categories.edit', compact('category'));
}

public function update(CategoryRequest $request, Category $category)
{
    $category->update($request->validated());

    return redirect()->route('admin.categories.index')->with('success', 'Catégorie mise à jour.');
}

public function destroy(Category $category)
{
    $category->delete(); // les projets liés passent à category_id = NULL (nullOnDelete)

    return redirect()->route('admin.categories.index')->with('success', 'Catégorie supprimée.');
}
}
