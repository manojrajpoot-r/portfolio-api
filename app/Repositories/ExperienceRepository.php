<?php
namespace App\Repositories;

use App\Models\Experience;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class ExperienceRepository implements ExperienceRepositoryInterface
{
    private string $cacheKey = 'experiences_all';

    public function getAll(): Collection
    {
        return Cache::remember(
            $this->cacheKey,
            now()->addMinutes(30),
            fn() => Experience::orderByDesc('is_current')  // current job pehle
                               ->orderByDesc('start_date')  // latest pehle
                               ->get()
        );
    }

    public function findById(int $id): ?Experience
    {
        return Cache::remember(
            "experience_{$id}",
            now()->addMinutes(30),
            fn() => Experience::findOrFail($id)
        );
    }

    public function create(array $data): Experience
    {
        // Agar naya current job hai to purana current job band karo
        if (!empty($data['is_current']) && $data['is_current']) {
            Experience::where('is_current', true)
                      ->update(['is_current' => false]);
        }

        $experience = Experience::create($data);
        $this->clearCache();
        return $experience;
    }

    public function update(Experience $experience, array $data): Experience
    {
        // Agar is_current true ho raha hai to baaki sab false karo
        if (!empty($data['is_current']) && $data['is_current']) {
            Experience::where('is_current', true)
                      ->where('id', '!=', $experience->id)
                      ->update(['is_current' => false]);
        }

        $experience->update($data);
        $this->clearCache($experience->id);
        return $experience->fresh();
    }

    public function delete(Experience $experience): bool
    {
        $this->clearCache($experience->id);
        return $experience->delete();
    }

    private function clearCache(?int $id = null): void
    {
        Cache::forget($this->cacheKey);
        if ($id) {
            Cache::forget("experience_{$id}");
        }
    }
}