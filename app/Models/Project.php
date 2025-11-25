<?php

namespace App\Models;

use App\Enums\ProjectRequestStatus;
use App\Enums\ProjectStatus;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy(\App\Observers\ProjectObserver::class)]
class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'budget',
        'deadline',
        'project_type_id',
        'posted_by',
        'is_public',
        'status',
        'assigned_to',
        'assigned_at',
        'completed_at',
        'custom_email_message',
        'thumbnail'
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'deadline' => 'date',
        'is_public' => 'boolean',
        'status' => ProjectStatus::class,
        'assigned_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function type()
    {
        return $this->belongsTo(ProjectType::class, 'project_type_id');
    }

    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function invitations()
    {
        return $this->hasMany(ProjectInvitation::class);
    }

    public function requests()
    {
        return $this->hasMany(ProjectRequest::class);
    }

    public function accepted()
    {
        return $this->hasOne(ProjectRequest::class, 'project_id')->where('status', ProjectRequestStatus::ACCEPTED);
    }


    public function applied()
    {
        return $this->hasOne(ProjectRequest::class, 'project_id')->where('user_id', auth()->id());
    }

    public function apply()
    {
        ProjectRequest::create([
            'project_id' => $this->id,
            'user_id' => auth()->id(),
        ]);
    }

    public function withdraw()
    {
        $this->applied()->delete();
    }

    public function chat()
    {
        return $this->hasOne(Chat::class);
    }
}
