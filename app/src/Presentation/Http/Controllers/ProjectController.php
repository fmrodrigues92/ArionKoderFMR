<?php
namespace ArionKoderFMR\Presentation\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use ArionKoderFMR\Domain\Projects\ProjectRepositoryInterface;
use ArionKoderFMR\Infrastructure\Models\Project;
use ArionKoderFMR\Presentation\Http\Services\ApiResponse;
use Illuminate\Validation\Rule;
use Illuminate\Pagination\LengthAwarePaginator;

class ProjectController
{
    public function __construct(
        private ProjectRepositoryInterface $repo,
        private ApiResponse $response
    ) {}

    public function index(Request $req): JsonResponse
    {
        $user = $req->user();
        $perPage = (int) $req->get('per_page', 20);
        $filters = $req->only(['status','search','sort','dir']);

        $paginator = $this->repo->paginateByOrg($user->orgId, $filters, $perPage);

        // eager count de tasks
        $items = collect($paginator->items())->map(function(Project $p) {
            return [
                'id' => $p->id,
                'title' => $p->title,
                'description' => $p->description,
                'status' => $p->status,
                'start_date' => $p->start_date?->toDateString(),
                'end_date' => $p->end_date?->toDateString(),
                'project_manager_sub' => $p->project_manager_sub,
                'tasks_count' => $p->tasks()->count(),
            ];
        });

        $paginator = new LengthAwarePaginator(
            $items,
            $paginator->total(),
            $paginator->perPage(),
            $paginator->currentPage(),
            ['path' => $req->url(), 'query' => $req->query()]
        );

        return $this->response->success($paginator, 'Projects listed');
    }

    public function store(Request $req): JsonResponse
    {
        $user = $req->user();

        $data = $req->validate([
            'title'       => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'start_date'  => ['nullable','date'],
            'end_date'    => ['nullable','date','after_or_equal:start_date'],
            'status'      => ['required', Rule::in(['Planning','Active','On Hold','Completed'])],
            'project_manager_sub' => ['nullable','string','max:64'],
            'is_public'   => ['boolean'],
        ]);

        $data['organization_id'] = $user->orgId;

        $project = $this->repo->create($data);

        return $this->response->success([
            'id' => $project->id,
            'title' => $project->title
        ], 'Project created', status: 201);
    }

    public function show(Request $req, int $id): JsonResponse
    {
        $user = $req->user();

        try {
            $project = $this->repo->findInOrgOrFail($user->orgId, $id);
        } catch (\Exception $e) {
            return $this->response->error('Project not found', 404);
        }

        return $this->response->success([
            'id' => $project->id,
            'title' => $project->title,
            'description' => $project->description,
            'status' => $project->status,
            'start_date' => $project->start_date?->toDateString(),
            'end_date' => $project->end_date?->toDateString(),
            'project_manager_sub' => $project->project_manager_sub,
            'tasks_count' => $project->tasks()->count(),
        ], 'Project detail');
    }

    public function update(Request $req, int $id): JsonResponse
    {
        $user = $req->user();
        $project = $this->repo->findInOrgOrFail($user->orgId, $id);

        $data = $req->validate([
            'title'       => ['sometimes','string','max:255'],
            'description' => ['nullable','string'],
            'start_date'  => ['nullable','date'],
            'end_date'    => ['nullable','date','after_or_equal:start_date'],
            'status'      => ['sometimes', Rule::in(['Planning','Active','On Hold','Completed'])],
            'project_manager_sub' => ['nullable','string','max:64'],
            'is_public'   => ['boolean'],
        ]);

        $updated = $this->repo->update($project, $data);

        return $this->response->success([
            'id' => $updated->id,
            'title' => $updated->title
        ], 'Project updated');
    }

    public function archive(Request $req, int $id): JsonResponse
    {
        $user = $req->user();
        $project = $this->repo->findInOrgOrFail($user->orgId, $id);
        $this->repo->archive($project);

        return $this->response->success([], 'Project archived');
    }
}
