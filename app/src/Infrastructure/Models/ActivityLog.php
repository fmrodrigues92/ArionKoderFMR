<?php
namespace ArionKoderFMR\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['actor_sub','actor_email','entity_type','entity_id','action','before','after'];
    protected $casts = ['before'=>'array','after'=>'array'];
}
