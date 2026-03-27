<?php

namespace App\Services;

use App\Models\Experience;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ExperienceService
{
    public function __construct(
        private readonly ExperienceRepositoryInterface $repository
    ) {}

    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }

    public function create(array $data): Experience
    {
        return $this->repository->create($data);
    }

    public function update(Experience $experience, array $data): Experience
    {
        return $this->repository->update($experience, $data);
    }

    public function delete(Experience $experience): bool
    {
        return $this->repository->delete($experience);
    }
}