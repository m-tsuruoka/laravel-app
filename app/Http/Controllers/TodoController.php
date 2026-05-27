<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use App\Models\Todo;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Services\TodoService;

class TodoController extends Controller
{
    private TodoService $todoService;
    public function __construct(TodoService $todoService){
        $this->todoService = $todoService;
    }
    
    public function index(Request $request)
    {
        $todos = Todo::with('category')
            ->latest()
            ->get();
        $keyword = $request->input('keyword');
        $sort = $request->input('sort', 'desc');

        // asc / desc 以外は防ぐ
        if (!in_array($sort, ['asc', 'desc'])) {
            $sort = 'desc';
        }

        $query = Todo::query();

        // 未完了のみ


        // タイトル部分一致
        if (!empty($keyword) && $query->where('is_done', 0)) {
            $query->where('title', 'like', "%{$keyword}%");
        }

        // 並び替え
        $query->orderBy('created_at', $sort);

        $todos = $query->get();

        return view('todos.index', compact('todos'));
    }
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('todos.create', compact('categories'));
    }

public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'attachment' => 'nullable|file|max:2048',
        ]);
        $this->todoService->create($request->all());
        return redirect()->route('todos.index');
    }

    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

  public function update(Request $request, Todo $todo)
{
    $validated = $request->validate([
        'title' => ['required', 'string', 'max:255'],
        'body' => ['nullable', 'string'],
        'is_done' => ['nullable', 'boolean'],
    ]);

    $validated['is_done'] = $request->boolean('is_done');

    $todo->update($validated);

    return redirect()->route('todos.index');
}
    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect()->route('todos.index');
    }
}
