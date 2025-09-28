<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['company_id', 'title', 'description', 'budget', 'status'];

    public function company()
    {
        return $this->belongsTo(User::class, 'company_id');
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function team()
    {
        return $this->belongsToMany(User::class, 'project_team', 'project_id', 'freelancer_id')->withPivot('role');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function milestones()
    {
        return $this->hasMany(Milestone::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}

