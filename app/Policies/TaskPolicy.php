<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Any authenticated user can create tasks.
     */
    public function create(User $user): bool
    {
        return $user !== null; // authenticated
    }

    /**
     * Only admin, maintainer, or the author can update.
     */
    public function update(User $user, Task $task): bool
    {
        return in_array($user->role, ['admin', 'maintainer'], true) || $user->id === $task->author_id;
    }

    /**
     * Only admin, maintainer, or the author can delete.
     */
    public function delete(User $user, Task $task): bool
    {
        return in_array($user->role, ['admin', 'maintainer'], true) || $user->id === $task->author_id;
    }
}
