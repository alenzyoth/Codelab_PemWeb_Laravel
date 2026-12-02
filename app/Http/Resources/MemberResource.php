<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MemberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            // Relasi hasMany -> banyak data, jadi memakai collection().
            // whenLoaded: field 'books' hanya muncul jika relasi sudah di-load (eager loading).
            'books' => BookResource::collection($this->whenLoaded('books')),
        ];
    }
}
