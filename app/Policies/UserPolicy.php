<?php

namespace App\Policies;

use App\Models\User;

/**
 * ユーザーの操作権限。
 * 一覧・詳細・登録はシステム管理者、部長、事務。
 * システム管理者は編集・削除できない。部長は編集できるが削除できない。自分自身は削除できない。
 */
class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->managesMasters();
    }

    public function view(User $actor, User $user): bool
    {
        return $actor->managesMasters();
    }

    public function create(User $actor): bool
    {
        return $actor->managesMasters();
    }

    public function update(User $actor, User $user): bool
    {
        return $actor->managesMasters() && $user->role !== 'system';
    }

    public function delete(User $actor, User $user): bool
    {
        if ($actor->id === $user->id || ! $this->update($actor, $user)) {
            return false;
        }

        return $user->role !== 'manager';
    }
}
