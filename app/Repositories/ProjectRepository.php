<?php
// app/Repositories/ProjectRepository.php
namespace App\Repositories;

use App\Models\Project;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class ProjectRepository implements ProjectRepositoryInterface
{
    private string $cacheKey = 'projects_all';

    public function getAll(int $perPage = 10): LengthAwarePaginator
    {
        return Cache::remember(
            $this->cacheKey . '_page_' . request('page', 1),
            now()->addMinutes(10),
            fn() => Project::latest()->paginate($perPage)
        );
    }

    public function findById(int $id): ?Project
    {
        return Cache::remember(
            "project_{$id}",
            now()->addMinutes(10),
            fn() => Project::findOrFail($id)
        );
    }

    public function create(array $data): Project
    {
        $project = Project::create($data);
        $this->clearCache();
        return $project;
    }

    public function update(Project $project, array $data): Project
    {
        $project->update($data);
        $this->clearCache($project->id);
        return $project->fresh();
    }

    public function delete(Project $project): bool
    {
        $this->clearCache($project->id);
        return $project->delete();
    }

    private function clearCache(?int $id = null): void
    {
        // Saare pages ka cache clear karo
        Cache::forget($this->cacheKey . '_page_1');
        Cache::forget($this->cacheKey . '_page_2');
        Cache::forget($this->cacheKey . '_page_3');

        if ($id) {
            Cache::forget("project_{$id}");
        }
    }
}
