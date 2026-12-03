<?php

namespace App\Policies;

use App\Models\Shipping;
use App\Models\User;

/**
 * 便名の操作権限。システム管理者、部長、事務。
 * 名前が「未分類」の行は削除できない。
 */
class ShippingPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->managesMasters();
    }

    public function view(User $actor, Shipping $shipping): bool
    {
        return $actor->managesMasters();
    }

    public function create(User $actor): bool
    {
        return $actor->managesMasters();
    }

    public function update(User $actor, Shipping $shipping): bool
    {
        return $actor->managesMasters();
    }

    public function delete(User $actor, Shipping $shipping): bool
    {
        return $actor->managesMasters() && ! $shipping->isUnclassified();
    }
}
