<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::paginate(3);
        return view('todos.index', compact('todos'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('todos.create', compact('categories'));
    }

    public function show(Todo $todo)
    {
        return view('todos.show', compact('todo'));
    }

    public function completed(Todo $todo)
    {
        $todo->update(['status' => true]);

        return redirect()->route('todo.index');
    }

    public function edit(Todo $todo)
    {
        $categories = Category::all();

        return view('todos.edit', compact('categories', 'todo'));
    }

    public function update(Request $request, Todo $todo)
    {
        $request->validate([
            'image' => 'nullable|max:2000|image',
            'title' => 'required|min:5',
            'category_id' => 'required|integer',
            'description' => 'required|min:5',
        ]);

        if ($request->hasFile('image')) {
            Storage::delet('./images/'.$todo->image);
            $file_name = time().'-'.$request->image->getClientOriginalName();
            $request->image->storeAs('images', $file_name);
        }

        $todo->update(
            ['category_id' => $request->category_id,
                'image' => $request->hasFile('image') ? $file_name : $todo->image,
                'title' => $request->title,
                'description' => $request->description,
            ],
        );

        return redirect()->route('todo.index');
    }

    public function delete(Todo $todo)
    {
        $todo->delete();
        Storage::delete('./images/'.$todo->image);
        return redirect()->route('todo.index');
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

        return redirect()->route('todo.index');
    }
}
