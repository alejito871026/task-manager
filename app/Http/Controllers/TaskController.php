<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request )
    {
         = Task::with([user, category]);

        if (->filled(buscar)) {
            ->buscar(->buscar);
        }

        if (->filled(estado)) {
            if (->estado == completada) {
                ->completadas();
            } else {
                ->pendientes();
            }
        }

         = ->orderBy(created_at, desc)->get();

        return view(tasks.index, compact(tareas));
    }

    public function create()
    {
         = Category::all();

        return view(tasks.create, compact(categorias));
    }

    public function store(Request )
    {
        ->validate([
            titulo => required
