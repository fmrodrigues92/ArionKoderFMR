<?php
namespace ArionKoderFMR\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'organization_id','title','description','start_date','end_date',
        'status','project_manager_sub','is_public'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_public'  => 'boolean',
    ];

    public function organization() { return $this->belongsTo(Organization::class); }
    public function members() { return $this->hasMany(ProjectMember::class); }
    public function tasks() { return $this->hasMany(Task::class); }

    // Accessor simples: contagem de tasks
    public function getTasksCountAttribute(): int { return $this->tasks()->count(); }
}
