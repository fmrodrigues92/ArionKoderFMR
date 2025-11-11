<?php
namespace ArionKoderFMR\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_id','title','description','priority','status',
        'assignee_sub','assignee_email','due_at','due_tz',
        'created_by_sub','updated_by_sub'
    ];

    protected $casts = [
        'due_at' => 'datetime',
    ];

    public function project() { return $this->belongsTo(Project::class); }
    public function comments() { return $this->hasMany(TaskComment::class); }
    public function dependencies() { return $this->hasMany(TaskDependency::class, 'task_id'); }
    public function dependents() { return $this->hasMany(TaskDependency::class, 'depends_on_task_id'); }
}
