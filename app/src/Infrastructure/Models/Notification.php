<?php
namespace ArionKoderFMR\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['user_sub','type','data','read_at'];
    protected $casts = ['data'=>'array','read_at'=>'datetime'];
}
