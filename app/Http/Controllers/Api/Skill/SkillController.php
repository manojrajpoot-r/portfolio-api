<?php

namespace App\Http\Controllers\Api\Skill;

use App\Http\Controllers\Controller;
use App\Http\Resources\SkillResource;
use App\Models\Skill;
use App\Services\SkillService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly SkillService $service
    ) {}

    public function index(): JsonResponse
    {
        $grouped = $this->service->getAll();

        // Har category ke andar SkillResource lagao
        $data = $grouped->map(
            fn($skills) => SkillResource::collection($skills)
        );

        return $this->success($data, 'Skills fetched successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'category'   => 'required|string|max:50',
            'level'      => 'required|integer|min:1|max:100',
            'icon'       => 'nullable|mimes:png,svg|max:2048',
            'sort_order' => 'integer|min:0',
        ]);

        $skill = $this->service->create($validated);

        return $this->success(
            new SkillResource($skill),
            'Skill created',
            201
        );
    }

    public function update(Request $request, Skill $skill): JsonResponse
    {
        $validated = $request->validate([
            'name'       => 'sometimes|string|max:100',
            'category'   => 'sometimes|string|max:50',
            'level'      => 'sometimes|integer|min:1|max:100',
            'icon'       => 'nullable|string|max:100',
            'sort_order' => 'sometimes|integer|min:0',
        ]);

        $updated = $this->service->update($skill, $validated);

        return $this->success(
            new SkillResource($updated),
            'Skill updated'
        );
    }

    public function destroy(Skill $skill): JsonResponse
    {
        $this->service->delete($skill);
        return $this->success(null, 'Skill deleted');
    }
}