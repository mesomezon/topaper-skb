<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * お客様詳細。編集・削除は一覧側で行う。
     */
    public function show(Request $request, Customer $customer): View
    {
        Gate::authorize('view', $customer);

        return view('customers.show', [
            'customer' => $customer,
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
