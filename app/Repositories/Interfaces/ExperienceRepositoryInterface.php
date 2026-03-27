<?php
namespace App\Repositories\Interfaces;

use App\Models\Experience;
use Illuminate\Database\Eloquent\Collection;

interface ExperienceRepositoryInterface
{
    public function getAll(): Collection;
    public function findById(int $id): ?Experience;
    public function create(array $data): Experience;
    public function update(Experience $experience, array $data): Experience;
    public function delete(Experience $experience): bool;
}