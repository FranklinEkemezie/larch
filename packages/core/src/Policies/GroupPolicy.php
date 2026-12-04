<?php

namespace Larch\Core\Policies;

use Larch\Core\Models\Group;
use Larch\Core\Models\User;

class GroupPolicy
{
    /**
     * Determine if the user can view the group.
     */
    public function view(User $user, Group $group): bool
    {
        return $user->is($group->user);
    }

    /**
     * Determine if the user can update the group.
     */
    public function update(User $user, Group $group): bool
    {
        return $user->is($group->user);
    }

    /**
     * Determine if the user can delete the group.
     */
    public function delete(User $user, Group $group): bool
    {
        return $user->is($group->user);
    }
}
