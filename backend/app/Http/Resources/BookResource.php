<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $coverImage = null;
        if ($this->cover_image) {
            // Check if it's a full URL or a relative path
            if (str_starts_with($this->cover_image, 'http')) {
                $coverImage = $this->cover_image;
            } else {
                // It's a relative path, create full storage URL
                $coverImage = asset('storage/' . $this->cover_image);
            }
        }

        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'author'      => $this->author,
            'description' => $this->description,
            'price'       => (float) $this->price,
            'stock'       => $this->stock,
            'cover_image' => $coverImage,
            'category'    => new CategoryResource($this->whenLoaded('category')),
            'created_at'  => $this->created_at,
        ];
    }
}
