<?php

namespace App\Http\Controllers;

use App\Models\Shipping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ShippingController extends Controller
{
    /**
     * 便名詳細。編集・削除は一覧側で行う。
     */
    public function show(Request $request, Shipping $shipping): View
    {
        Gate::authorize('view', $shipping);

        return view('shippings.show', [
            'shipping' => $shipping,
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
