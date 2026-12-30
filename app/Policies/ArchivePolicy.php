<?php
namespace App\Policies;

use App\Models\Archive;
use App\Models\User;

class ArchivePolicy
{
    public function view(User $user, Archive $archive): bool
    {
        return $user->isAdmin() || (int) $archive->uploaded_by === $user->id;
    }
}