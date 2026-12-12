<?php

namespace App\Policies;

/**
 * Demo only: the app is public and reset every day, so every ui-text-manager ability is open.
 */
class UiTextManagerDemoPolicy
{
    public function __call(string $name, array $arguments): bool
    {
        return true;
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
        return true;
    }

    public function deleteAny(mixed $user = null): bool
    {
        return true;
    }
}
