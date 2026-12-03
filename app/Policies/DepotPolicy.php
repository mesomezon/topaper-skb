<?php

namespace App\Policies;

use App\Models\Depot;
use App\Models\User;

/**
 * 格納場所の操作権限。システム管理者、部長、事務。
 * 名前が「未分類」の行は削除できない。
 */
class DepotPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->managesMasters();
    }

    public function view(User $actor, Depot $depot): bool
    {
        return $actor->managesMasters();
    }

    public function create(User $actor): bool
    {
        return $actor->managesMasters();
    }

    public function update(User $actor, Depot $depot): bool
    {
        return $actor->managesMasters();
    }

    public function delete(User $actor, Depot $depot): bool
    {
        return $actor->managesMasters() && ! $depot->isUnclassified();
    }
}
