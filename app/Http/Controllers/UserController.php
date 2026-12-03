<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * ユーザー詳細。編集・削除は一覧側で行う。
     */
    public function show(Request $request, User $user): View
    {
        Gate::authorize('view', $user);

        return view('users.show', [
            'user' => $user,
            'listQuery' => $request->only([
                'name',
                'abbreviation',
                'username',
                'role',
                'status',
                'sort',
                'dir',
                'per_page',
                'page',
            ]),
        ]);
    }
}
