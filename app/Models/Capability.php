<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Capability extends Pivot
{
    protected $table = 'capabilities';

    protected $fillable = [
        'user_id',
        'project_type_id',
        'assigned_by',
        'assigned_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function projectType()
    {
        return $this->belongsTo(ProjectType::class);
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
