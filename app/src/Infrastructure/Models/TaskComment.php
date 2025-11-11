<?php
namespace ArionKoderFMR\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;

class TaskComment extends Model
{
    protected $fillable = ['task_id','author_sub','author_email','body'];
    public function task() { return $this->belongsTo(Task::class); }
}
