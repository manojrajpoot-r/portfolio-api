<?php
namespace App\Repositories;

use App\Models\Skill;
use App\Repositories\Interfaces\SkillRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class SkillRepository implements SkillRepositoryInterface
{
    private string $cacheKey = 'skills_all';

    public function getAll(): Collection
    {
        return Cache::remember(
            $this->cacheKey,
            now()->addMinutes(30),   // skills jaldi nahi badlti — 30 min cache
            fn() => Skill::orderBy('category')
                         ->orderBy('sort_order')
                         ->get()
        );
    }

    public function findById(int $id): ?Skill
    {
        return Cache::remember(
            "skill_{$id}",
            now()->addMinutes(30),
            fn() => Skill::findOrFail($id)
        );
    }

    public function create(array $data): Skill
    {
        $skill = Skill::create($data);
        $this->clearCache();
        return $skill;
    }

    public function update(Skill $skill, array $data): Skill
    {
        $skill->update($data);
        $this->clearCache($skill->id);
        return $skill->fresh();
    }

    public function delete(Skill $skill): bool
    {
        $this->clearCache($skill->id);
        return $skill->delete();
    }

    private function clearCache(?int $id = null): void
    {
        Cache::forget($this->cacheKey);
        if ($id) {
            Cache::forget("skill_{$id}");
        }
    }
}