<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index(): JsonResponse
    {
        $tareas = Task::with(['category', 'user'])->latest()->get();

        return response()->json(TaskResource::collection($tareas), 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:150|unique:tasks,titulo',
            'descripcion' => 'nullable|string',
            'fecha_limite' => 'nullable|date|after:today',
            'category_id' => 'required|exists:categories,id',
        ]);

        $task = DB::transaction(function () use ($validated): Task {
            return Task::create([
                'titulo' => $validated['titulo'],
                'descripcion' => $validated['descripcion'] ?? null,
                'fecha_limite' => $validated['fecha_limite'] ?? null,
                'category_id' => $validated['category_id'],
                'user_id' => auth('api')->id(),
                'estado' => 'pendiente',
            ]);
        });

        return response()->json(new TaskResource($task->load(['category', 'user'])), 201);
    }

    public function show(string $id): JsonResponse
    {
        $task = Task::with(['category', 'user'])->findOrFail($id);

        return response()->json(new TaskResource($task), 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $task = Task::findOrFail($id);

        $validated = $request->validate([
            'titulo' => 'sometimes|string|max:150|unique:tasks,titulo,'.$task->id,
            'descripcion' => 'nullable|string',
            'fecha_limite' => 'nullable|date|after:today',
            'category_id' => 'sometimes|exists:categories,id',
            'estado' => 'sometimes|in:pendiente,en_progreso,completada',
        ]);

        $user = auth('api')->user();
        $isAdmin = $user && $user->rol === 'admin';

        if (! $isAdmin && $user?->id !== $task->user_id) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $task->update($validated);

        return response()->json(new TaskResource($task->fresh()->load(['category', 'user'])), 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $task = Task::findOrFail($id);

        $user = auth('api')->user();
        $isAdmin = $user && $user->rol === 'admin';

        if (! $isAdmin && $user?->id !== $task->user_id) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $task->delete();

        return response()->json(null, 204);
    }
}
