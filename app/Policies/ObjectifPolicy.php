<?php

namespace App\Policies;

use App\Models\Objectif;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ObjectifPolicy
{
    use HandlesAuthorization;

    // Un objectif est visible par son propriétaire, ou par tous s'il est public
    public function view(User $user, Objectif $objectif)
    {
        return $user->id === $objectif->user_id || $objectif->is_public;
    }

    public function update(User $user, Objectif $objectif)
    {
        return $user->id === $objectif->user_id;
    }

    public function delete(User $user, Objectif $objectif)
    {
        return $user->id === $objectif->user_id;
    }
}
