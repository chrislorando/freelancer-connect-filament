<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Storage;

class UserObserver
{
    /**
     * Handle the User "updating" event.
     * Hapus avatar lama saat diganti dengan yang baru
     */
    public function updating(User $user): void
    {
        // Cek apakah avatar berubah
        if ($user->isDirty('avatar') && $user->getOriginal('avatar')) {
            $oldAvatar = $user->getOriginal('avatar');

            // Hapus file lama dari storage
            if (Storage::disk()->exists($oldAvatar)) {
                Storage::disk()->delete($oldAvatar);
            }
        }
    }

    /**
     * Handle the User "deleting" event.
     */
    public function deleting(User $user): void
    {

    }

    /**
     * Handle the User "forceDeleting" event.
     * Hapus avatar saat user benar-benar dihapus (force delete)
     */
    public function forceDeleting(User $user): void
    {
        if ($user->avatar) {
            if (Storage::disk()->exists($user->avatar)) {
                Storage::disk()->delete($user->avatar);
            }
        }
    }
}
