<?php
namespace ArionKoderFMR\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectMember extends Model
{
    protected $fillable = ['project_id','user_sub','user_email'];
    public function project() { return $this->belongsTo(Project::class); }
}
