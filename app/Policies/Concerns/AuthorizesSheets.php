<?php

namespace App\Policies\Concerns;

use App\Models\User;

/**
 * 入荷連絡書と出荷指示書の権限。
 * 一覧・詳細・受入検査・個数はログインしていれば誰でも。
 * 登録・編集・削除・PDFはシステム管理者、部長、事務。
 * 承認の切り替えはシステム管理者と部長。
 */
trait AuthorizesSheets
{
    public function viewAny(User $actor): bool
    {
        return true;
    }

    public function view(User $actor, mixed $sheet): bool
    {
        return true;
    }

    public function create(User $actor): bool
    {
        return $actor->managesMasters();
    }

    public function update(User $actor, mixed $sheet): bool
    {
        return $actor->managesMasters();
    }

    public function delete(User $actor, mixed $sheet): bool
    {
        return $actor->managesMasters();
    }

    public function pdf(User $actor, mixed $sheet): bool
    {
        return $actor->managesMasters();
    }

    public function approve(User $actor, mixed $sheet): bool
    {
        return $actor->approvesSheets();
    }

    public function inspect(User $actor, mixed $item): bool
    {
        return true;
    }

    public function piece(User $actor, mixed $item): bool
    {
        return true;
    }
}
