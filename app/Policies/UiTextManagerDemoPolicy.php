<?php

namespace App\Policies;

/**
 * Demo only: the app is public and reset every day, so viewing, editing and exporting are open.
 * Anything that sends texts out, writes in bulk or destroys data is denied for everyone: AI
 * translation, import, synchronize, delete and version activation (and version delete).
 */
class UiTextManagerDemoPolicy
{
    private const DENIED = ['translateWithAi', 'import', 'synchronize', 'delete', 'deleteAny', 'activate'];

    public function __call(string $name, array $arguments): bool
    {
        return ! in_array($name, self::DENIED, true);
    }

    public function viewAny(mixed $user = null): bool
    {
        return true;
    }

    public function view(mixed $user = null, mixed $model = null): bool
    {
        return true;
    }

    public function create(mixed $user = null): bool
    {
        return true;
    }

    public function update(mixed $user = null, mixed $model = null): bool
    {
        return true;
    }

    public function delete(mixed $user = null, mixed $model = null): bool
    {
        return false;
    }

    public function deleteAny(mixed $user = null): bool
    {
        return false;
    }
}
