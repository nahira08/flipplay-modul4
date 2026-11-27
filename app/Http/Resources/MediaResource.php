<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'genre' => $this->genre,
            'year' => $this->year,
            'type' => $this->type,

            'users' => UserResource::collection(
                $this->whenLoaded('users')
            ),
        ];
    }
}