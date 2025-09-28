<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    use HasFactory;

    protected $fillable = ['project_id', 'title', 'amount', 'status'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}

