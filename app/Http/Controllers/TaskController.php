<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $query = Task::with(['user', 'category']);

        if ($request->filled('buscar')) {
            $query->buscar($request->buscar);
        }

        if ($request->filled('estado')) {
            if ($request->estado === 'completada') {
                $query->completadas();
            } else {
                $query->pendientes();
            }
        }

        $tareas = $query->orderBy('created_at', 'desc')->get();

        return view('tasks.index', compact('tareas'));
    }

    public function create(): View
    {
        $categorias = Category::all();

        return view('tasks.create', compact('categorias'));
    }

    public function show(Task $task): RedirectResponse
    {
        return redirect()->route('tasks.edit', $task->id);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:150|unique:tasks,titulo',
            'descripcion' => 'nullable|string',
            'fecha_limite' => 'nullable|date|after:today',
            'category_id' => 'required|exists:categories,id',
        ]);

        $validated['user_id'] = auth()->id() ?? 1;
        $validated['estado'] = 'pendiente';

        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Tarea creada exitosamente.');
    }

    public function edit(Task $task): View
    {
        $categorias = Category::all();

        return view('tasks.edit', compact('task', 'categorias'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $request->validate([
            'titulo' => 'required|string|max:150|unique:tasks,titulo,'.$task->id,
            'descripcion' => 'nullable|string',
            'fecha_limite' => 'nullable|date|after:today',
            'category_id' => 'required|exists:categories,id',
            'estado' => 'required|in:pendiente,en_progreso,completada',
        ]);

        $task->update($request->all());

        return redirect()->route('tasks.index')->with('success', 'Tarea actualizada exitosamente.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tarea eliminada.');
    }
}
