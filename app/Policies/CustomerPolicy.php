<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

/**
 * お客様の操作権限。システム管理者、部長、事務。
 * 名前が「未分類」の行は削除できない。
 */
class CustomerPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->managesMasters();
    }

    public function view(User $actor, Customer $customer): bool
    {
        return $actor->managesMasters();
    }

    public function create(User $actor): bool
    {
        return $actor->managesMasters();
    }

    public function update(User $actor, Customer $customer): bool
    {
        return $actor->managesMasters();
    }

    public function delete(User $actor, Customer $customer): bool
    {
        return $actor->managesMasters() && ! $customer->isUnclassified();
    }
}
