<?php

namespace App\Models;

use App\Enums\ProjectRequestStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'user_id',
        'requested_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'status' => ProjectRequestStatus::class,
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
