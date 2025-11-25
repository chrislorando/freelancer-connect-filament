<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Chat extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['project_id'];

    protected $keyType = 'string';
    public $incrementing = false;

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at', 'asc');
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    // Helper: Get unread messages count for a user
    public function unreadCount(User $user): int
    {
        return $this->messages()
            ->where('user_id', '!=', $user->id)
            ->where('is_read', false)
            ->count();
    }

    // Helper: Mark all messages as read for a user
    public function markAsRead(User $user): void
    {
        $this->messages()
            ->where('user_id', '!=', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
    }
}
