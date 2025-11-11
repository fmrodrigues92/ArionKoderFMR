<?php
namespace ArionKoderFMR\Domain\Projects;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use ArionKoderFMR\Infrastructure\Models\Project;

interface ProjectRepositoryInterface
{
    public function paginateByOrg(int $orgId, array $filters = [], int $perPage = 20): LengthAwarePaginator;
    public function create(array $data): Project;
    public function update(Project $project, array $data): Project;
    public function findInOrgOrFail(int $orgId, int $id): Project;
    public function archive(Project $project): void;
}
