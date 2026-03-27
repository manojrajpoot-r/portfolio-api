<?php
// app/Services/ProjectService.php
namespace App\Services;

use App\Models\Project;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class ProjectService
{
    // Constructor injection — Repository inject karo
    public function __construct(
        private readonly ProjectRepositoryInterface $repository
    ) {}

    public function getAll(int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->getAll($perPage);
    }

    public function create(array $data, ?UploadedFile $image = null): Project
    {
        if ($image) {
            $data['image'] = $image->store('projects', 'public');
        }

        return $this->repository->create($data);
    }

    public function update(
        Project $project,
        array $data,
        ?UploadedFile $image = null
    ): Project {
        if ($image) {
            // Purani image delete karo
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }
            $data['image'] = $image->store('projects', 'public');
        }

        return $this->repository->update($project, $data);
    }

    public function delete(Project $project): bool
    {
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }

        return $this->repository->delete($project);
    }
}
