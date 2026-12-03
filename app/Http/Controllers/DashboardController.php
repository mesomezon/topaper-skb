<?php

namespace App\Http\Controllers;

use App\Services\DashboardSummary;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardSummary $summary): View
    {
        return view('dashboard', [
            'summary' => $summary->build($request->string('month')->toString() ?: null),
        ]);
    }
}
