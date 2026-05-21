<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryContoller extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    }

    public function Create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:5',
        ]);

        Category::create([
            'name' => $request->name,
        ]);

        return redirect()->route('category.index');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|min:5']);
        $category->update([
            'name' => $request->name,
        ]);

        return redirect()->route('category.index');
    }

    public function delete(Category $category)
    {
        $category->delete();

        return redirect()->route('category.index');
    }
}
