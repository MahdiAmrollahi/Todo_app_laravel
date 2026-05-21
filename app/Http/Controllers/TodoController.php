<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        return view('todos.index');
    }

    public function create()
    {
        $categories = Category::all();

        return view('todos.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|max:2000|image',
            'title' => 'required|min:5',
            'category_id' => 'required|integer',
            'description' => 'required|min:5',
        ]);
        $file_name = time().'-'.$request->image->getClientOriginalName();
        $request->image->storeAs('images', $file_name);

        Todo::create(
            ['category_id' => $request->category_id,
                'image' => $file_name,
                'title' => $request->title,
                'description' => $request->description,
            ],
        );
        dd('Done');
    }
}
