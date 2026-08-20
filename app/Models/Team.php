<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'team_type_id',
        'name',
        'description',
        'status',
        'created_by',
    ];

    public function teamType()
    {
        return $this->belongsTo(TeamType::class);
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'team_users')
                    ->withPivot('role', 'joined_at')
                    ->withTimestamps();
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
