<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;

class ExperienceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'company'     => $this->company,
            'position'    => $this->position,
            'description' => $this->description,
            'start_date'  => $this->start_date?->format('M Y'),
            'end_date'    => $this->is_current
                                ? 'Present'
                                : $this->end_date?->format('M Y'),
            'is_current'  => $this->is_current,
        ];
    }
}