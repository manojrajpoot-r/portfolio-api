<?php
namespace App\Repositories\Interfaces;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Collection;

interface SkillRepositoryInterface
{
    public function getAll(): Collection;
    public function findById(int $id): ?Skill;
    public function create(array $data): Skill;
    public function update(Skill $skill, array $data): Skill;
    public function delete(Skill $skill): bool;
}