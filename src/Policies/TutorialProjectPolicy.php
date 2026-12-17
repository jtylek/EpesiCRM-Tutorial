<?php

namespace Custom\Modules\Tutorial\Policies;

use Custom\Modules\Tutorial\Models\TutorialProject;
use Epesi\Modules\Platform\Auth\Roles;
use Epesi\Modules\Platform\Contracts\User;

/** Staff can read/create; creators and managers can change records. */
class TutorialProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'manager', ...Roles::EMPLOYEE_ROLES]);
    }

    public function view(User $user, TutorialProject $record): bool
    {
        return $this->viewAny($user) && $record->newQuery()->whereKey($record->getKey())->exists();
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, TutorialProject $record): bool
    {
        return $this->view($user, $record)
            && ($user->hasAnyRole(['super_admin', 'manager']) || $record->created_by === $user->getKey());
    }

    public function delete(User $user, TutorialProject $record): bool
    {
        return $this->update($user, $record);
    }

    public function restore(User $user, TutorialProject $record): bool
    {
        return $this->viewAny($user)
            && ($user->hasAnyRole(['super_admin', 'manager']) || $record->created_by === $user->getKey());
    }

    public function forceDelete(User $user, TutorialProject $record): bool
    {
        return $user->hasRole('super_admin');
    }
}
