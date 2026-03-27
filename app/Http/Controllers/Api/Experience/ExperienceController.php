<?php

namespace App\Http\Controllers\Api\Experience;
use App\Http\Controllers\Controller;
use App\Http\Requests\ExperienceRequest;
use App\Http\Resources\ExperienceResource;
use App\Models\Experience;
use App\Services\ExperienceService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class ExperienceController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly ExperienceService $service
    ) {}

    public function index(): JsonResponse
    {
        $experiences = $this->service->getAll();

        return $this->success(
            ExperienceResource::collection($experiences),
            'Experiences fetched successfully'
        );
    }

    public function store(ExperienceRequest $request): JsonResponse
    {
        $experience = $this->service->create($request->validated());

        return $this->success(
            new ExperienceResource($experience),
            'Experience created',
            201
        );
    }

    public function show(Experience $experience): JsonResponse
    {
        return $this->success(
            new ExperienceResource($experience),
            'Experience fetched'
        );
    }

    public function update(ExperienceRequest $request, Experience $experience): JsonResponse
    {
        $updated = $this->service->update(
            $experience,
            $request->validated()
        );

        return $this->success(
            new ExperienceResource($updated),
            'Experience updated'
        );
    }

    public function destroy(Experience $experience): JsonResponse
    {
        $this->service->delete($experience);
        return $this->success(null, 'Experience deleted');
    }
}