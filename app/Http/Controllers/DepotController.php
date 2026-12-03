<?php

namespace App\Http\Controllers;

use App\Models\Depot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DepotController extends Controller
{
    /**
     * 格納場所詳細。編集・削除は一覧側で行う。
     */
    public function show(Request $request, Depot $depot): View
    {
        Gate::authorize('view', $depot);

        return view('depots.show', [
            'depot' => $depot,
            'listQuery' => $request->only([
                'name',
                'abbreviation',
                'valid',
                'sort',
                'dir',
                'per_page',
                'page',
            ]),
        ]);
    }
}
