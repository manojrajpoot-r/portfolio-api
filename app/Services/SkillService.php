<?php
namespace App\Services;

use App\Models\Skill;
use App\Repositories\Interfaces\SkillRepositoryInterface;
use Illuminate\Support\Collection;

class SkillService
{
    public function __construct(
        private readonly SkillRepositoryInterface $repository
    ) {}

    public function getAll(): Collection
    {
        // Category ke hisaab se group karke return karo
        return $this->repository->getAll()->groupBy('category');
    }

    public function create(array $data): Skill
    {
        return $this->repository->create($data);
    }

    public function update(Skill $skill, array $data): Skill
    {
        return $this->repository->update($skill, $data);
    }

    public function delete(Skill $skill): bool
    {
        return $this->repository->delete($skill);
    }
}