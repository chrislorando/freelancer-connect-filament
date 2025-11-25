<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectInvitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'user_id',
        'invited_at',
        'viewed_at',
        'is_excluded',
    ];

    protected $casts = [
        'invited_at' => 'datetime',
        'viewed_at' => 'datetime',
        'is_excluded' => 'boolean',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
