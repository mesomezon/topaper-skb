<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends SheetController
{
    protected function definition(): array
    {
        return Report::definition();
    }

    public function show(Request $request, Report $report): View
    {
        return $this->showSheet($request, $report);
    }

    public function edit(Report $report): View
    {
        return $this->editSheet($report);
    }

    public function update(Request $request, Report $report): RedirectResponse
    {
        return $this->updateSheet($request, $report);
    }

    public function destroy(Request $request, Report $report): RedirectResponse
    {
        return $this->destroySheet($request, $report);
    }

    public function createItem(Report $report): View
    {
        return $this->createItems($report);
    }

    public function storeItem(Request $request, Report $report): RedirectResponse
    {
        return $this->storeItems($request, $report);
    }

    public function editItem(ReportItem $reportItem): View
    {
        return $this->editItemSheet($reportItem);
    }

    public function updateItem(Request $request, ReportItem $reportItem): RedirectResponse
    {
        return $this->updateItemSheet($request, $reportItem);
    }

    public function destroyItem(Request $request, ReportItem $reportItem): RedirectResponse
    {
        return $this->destroyItemSheet($request, $reportItem);
    }

    public function piece(Request $request, ReportItem $reportItem): RedirectResponse
    {
        return $this->savePiece($request, $reportItem);
    }

    public function inspection(Request $request, ReportItem $reportItem): RedirectResponse
    {
        return $this->toggleInspection($request, $reportItem);
    }

    public function approval(Request $request, Report $report): RedirectResponse
    {
        return $this->toggleApproval($request, $report);
    }

    public function pdf(Report $report): Response
    {
        return $this->renderPdf($report);
    }
}
