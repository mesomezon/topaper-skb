<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'abbreviation', 'username', 'password', 'role', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** 在職。事務とリフトマンはこれ以外ログインできない。 */
    public const STATUS_ENROLLMENT = 1;

    /** 退職。 */
    public const STATUS_RETIREMENT = 0;

    /** 休職。 */
    public const STATUS_SUSPENSION = 2;

    /** 種別は従業員で固定。画面には出さない。 */
    public const TYPE_EMPLOYEE = 1;

    /** 状態は有効で固定。画面には出さない。 */
    public const VALID_ACTIVE = 1;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'status' => 'integer',
            'type' => 'integer',
            'valid' => 'integer',
        ];
    }

    public function isEnrolled(): bool
    {
        return $this->status === self::STATUS_ENROLLMENT;
    }

    /**
     * 在職以外でもログインできる権限か。システム管理者と部長だけ。
     */
    public function canLoginWhenInactive(): bool
    {
        return in_array($this->role, ['system', 'manager'], true);
    }

    /**
     * ユーザーとお客様を操作できる権限か。
     */
    public function managesMasters(): bool
    {
        return in_array($this->role, ['system', 'manager', 'clerk'], true);
    }

    /**
     * 入荷連絡書と出荷指示書の承認を切り替えられる権限か。システム管理者と部長。
     */
    public function approvesSheets(): bool
    {
        return in_array($this->role, ['system', 'manager'], true);
    }

    /**
     * 登録・編集で付与できる権限。システム管理者は選べない。部長を選べるのはシステム管理者だけ。
     *
     * @return array<string, string>
     */
    public function assignableRoles(): array
    {
        $roles = __('roles');
        unset($roles['system']);

        if ($this->role !== 'system') {
            unset($roles['manager']);
        }

        return $roles;
    }
}
