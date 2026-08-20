<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'project_id',
        'created_by',
        'title',
        'description',
        'status',
        'start_date',
        'due_date',
        'priority',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignedUsers()
    {
        return $this->belongsToMany(User::class, 'user_tasks')
                    ->withPivot('assigned_by', 'assigned_at')
                    ->withTimestamps();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
