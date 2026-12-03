<?php

namespace App\Http\Controllers;

use App\Models\Direction;
use App\Models\DirectionItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class DirectionController extends SheetController
{
    protected function definition(): array
    {
        return Direction::definition();
    }

    public function show(Request $request, Direction $direction): View
    {
        return $this->showSheet($request, $direction);
    }

    public function edit(Direction $direction): View
    {
        return $this->editSheet($direction);
    }

    public function update(Request $request, Direction $direction): RedirectResponse
    {
        return $this->updateSheet($request, $direction);
    }

    public function destroy(Request $request, Direction $direction): RedirectResponse
    {
        return $this->destroySheet($request, $direction);
    }

    public function createItem(Direction $direction): View
    {
        return $this->createItems($direction);
    }

    public function storeItem(Request $request, Direction $direction): RedirectResponse
    {
        return $this->storeItems($request, $direction);
    }

    public function editItem(DirectionItem $directionItem): View
    {
        return $this->editItemSheet($directionItem);
    }

    public function updateItem(Request $request, DirectionItem $directionItem): RedirectResponse
    {
        return $this->updateItemSheet($request, $directionItem);
    }

    public function destroyItem(Request $request, DirectionItem $directionItem): RedirectResponse
    {
        return $this->destroyItemSheet($request, $directionItem);
    }

    public function piece(Request $request, DirectionItem $directionItem): RedirectResponse
    {
        return $this->savePiece($request, $directionItem);
    }

    public function inspection(Request $request, DirectionItem $directionItem): RedirectResponse
    {
        return $this->toggleInspection($request, $directionItem);
    }

    public function approval(Request $request, Direction $direction): RedirectResponse
    {
        return $this->toggleApproval($request, $direction);
    }

    public function pdf(Direction $direction): Response
    {
        return $this->renderPdf($direction);
    }
}
