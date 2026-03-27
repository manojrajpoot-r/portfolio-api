<?php
namespace App\Http\Controllers\Api\Project;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Services\ProjectService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly ProjectService $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        $perPage  = $request->integer('per_page', 10);
        $projects = $this->service->getAll($perPage);

        return $this->paginated(
            ProjectResource::collection($projects),
            $projects,
            'Projects fetched successfully'
        );
    }

    public function store(ProjectRequest $request): JsonResponse
    {
        $project = $this->service->create(
            $request->validated(),
            $request->file('image')
        );

        return $this->success(
            new ProjectResource($project),
            'Project created',
            201
        );
    }

    public function show(Project $project): JsonResponse
    {
        return $this->success(
            new ProjectResource($project),
            'Project fetched'
        );
    }

    public function update(ProjectRequest $request, Project $project): JsonResponse
    {
        $updated = $this->service->update(
            $project,
            $request->validated(),
            $request->file('image')
        );

        return $this->success(
            new ProjectResource($updated),
            'Project updated'
        );
    }

    public function destroy(Project $project): JsonResponse
    {
        $this->service->delete($project);
        return $this->success(null, 'Project deleted');
    }
}