<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'tech_stack'  => explode(',', $this->tech_stack),
            'github_url'  => $this->github_url,
            'live_url'    => $this->live_url,
            'image_url'   => $this->image
                                ? asset('storage/' . $this->image)
                                : null,
            'is_featured' => $this->is_featured,
            'sort_order'  => $this->sort_order,
            'created_at'  => $this->created_at?->toDateString(),
        ];
    }
}
