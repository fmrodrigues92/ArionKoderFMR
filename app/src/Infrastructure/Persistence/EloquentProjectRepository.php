<?php
namespace ArionKoderFMR\Infrastructure\Persistence;

use ArionKoderFMR\Domain\Projects\ProjectRepositoryInterface;
use ArionKoderFMR\Infrastructure\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentProjectRepository implements ProjectRepositoryInterface
{
    public function paginateByOrg(int $orgId, array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $q = Project::query()->where('organization_id', $orgId);

        if (!empty($filters['status'])) $q->where('status', $filters['status']);
        if (!empty($filters['search'])) {
            $s = '%'.$filters['search'].'%';
            $q->where(function($qq) use ($s) {
                $qq->where('title','like',$s)->orWhere('description','like',$s);
            });
        }
        if (!empty($filters['sort'])) {
            $dir = $filters['dir'] ?? 'asc';
            $q->orderBy($filters['sort'], $dir);
        } else {
            $q->orderByDesc('id');
        }
        return $q->paginate($perPage);
    }

    public function create(array $data): Project { return Project::create($data); }

    public function update(Project $project, array $data): Project { $project->update($data); return $project; }

    public function findInOrgOrFail(int $orgId, int $id): Project
    {
        return Project::where('organization_id',$orgId)->findOrFail($id);
    }

    public function archive(Project $project): void { $project->delete(); }
}
