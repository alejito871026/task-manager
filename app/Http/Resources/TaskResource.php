<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'descripcion' => $this->descripcion,
            'estado' => $this->estado,
            'fecha_limite' => $this->fecha_limite,
            'categoria' => [
                'id' => $this->category?->id,
                'nombre' => $this->category?->nombre,
            ],
            'usuario' => [
                'id' => $this->user?->id,
                'name' => $this->user?->name,
            ],
            'fecha_creacion' => optional($this->created_at)?->toDateString(),
        ];
    }
}
