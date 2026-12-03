<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Depot;
use App\Models\Shipping;
use App\Models\User;
use App\Services\SheetRecords;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

abstract class SheetController extends Controller
{
    public function __construct(protected SheetRecords $records) {}

    /**
     * @return array<string, mixed>
     */
    abstract protected function definition(): array;

    public function index(): View
    {
        $definition = $this->definition();
        Gate::authorize('viewAny', $definition['model']);

        return view('sheets.index', ['definition' => $definition]);
    }

    public function create(): View
    {
        $definition = $this->definition();
        Gate::authorize('create', $definition['model']);

        return view('sheets.create', [
            'definition' => $definition,
            'names' => $this->masterNames(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $definition = $this->definition();
        Gate::authorize('create', $definition['model']);

        $sheet = $this->records->create(
            $request->user(),
            $definition,
            $this->validatedHeader($request, creating: true),
        );

        return redirect()
            ->route($definition['route'].'.show', $sheet)
            ->with('status', '登録しました');
    }

    protected function showSheet(Request $request, Model $sheet): View
    {
        Gate::authorize('view', $sheet);
        $definition = $this->definition();
        $sheet->load(['user', 'result', 'confirmer', 'issuer', 'items.inspector']);
        $links = $definition['model']::query()
            ->with(['user', 'items'])
            ->withCount([
                'items',
                'items as inspected_count' => fn (Builder $items) => $items->where('inspection_flag', 1),
            ])
            ->whereDate('inout_date', $sheet->inout_date)
            ->whereKeyNot($sheet->getKey())
            ->orderByDesc('id')
            ->get();

        return view('sheets.show', [
            'definition' => $definition,
            'sheet' => $sheet,
            'links' => $links,
            'listQuery' => $this->listQuery($request),
        ]);
    }

    protected function editSheet(Model $sheet): View
    {
        Gate::authorize('update', $sheet);
        $sheet->load('items');

        return view('sheets.edit', [
            'definition' => $this->definition(),
            'sheet' => $sheet,
            'names' => $this->masterNames(),
            'users' => $this->stampUsers($sheet),
        ]);
    }

    protected function updateSheet(Request $request, Model $sheet): RedirectResponse
    {
        Gate::authorize('update', $sheet);
        $definition = $this->definition();
        $sheet->load('items');

        $this->records->updateHeader($sheet, $definition, $this->validatedHeader($request, creating: false));

        return redirect()
            ->route($definition['route'].'.show', [$sheet] + $this->listQuery($request))
            ->with('status', '更新しました');
    }

    protected function destroySheet(Request $request, Model $sheet): RedirectResponse
    {
        Gate::authorize('delete', $sheet);
        $this->records->deleteSheet($sheet);

        return redirect()
            ->route($this->definition()['route'].'.index', $this->listQuery($request))
            ->with('status', '削除しました');
    }

    protected function createItems(Model $sheet): View
    {
        Gate::authorize('update', $sheet);
        $sheet->load('items');

        return view('sheets.create-items', [
            'definition' => $this->definition(),
            'sheet' => $sheet,
        ]);
    }

    protected function storeItems(Request $request, Model $sheet): RedirectResponse
    {
        Gate::authorize('update', $sheet);
        $definition = $this->definition();

        $this->records->addItems($sheet, $definition, $this->validatedLines($request));

        return redirect()
            ->route($definition['route'].'.show', [$sheet] + $this->listQuery($request))
            ->with('status', '明細を追加しました');
    }

    protected function editItemSheet(Model $item): View
    {
        Gate::authorize('update', $item);
        $definition = $this->definition();
        $item->load('sheet');

        return view('sheets.edit-item', [
            'definition' => $definition,
            'item' => $item,
            'sheet' => $item->sheet,
            'users' => $this->stampUsers($item->sheet, [$item->user_id]),
        ]);
    }

    protected function updateItemSheet(Request $request, Model $item): RedirectResponse
    {
        Gate::authorize('update', $item);
        $definition = $this->definition();
        $item->load('sheet');

        $this->records->updateItem($item, $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'style_name' => ['nullable', 'string', 'max:255'],
            'num_name' => ['nullable', 'string', 'max:255'],
            'palette_name' => ['nullable', 'string', 'max:255'],
            'inspection_flag' => ['required', Rule::in(['0', '1'])],
            'user_id' => ['nullable', 'exists:users,id'],
        ], [], [
            'name' => __('sheets.'.$definition['key'].'.name'),
            'style_name' => __('sheets.'.$definition['key'].'.style_name'),
            'num_name' => __('sheets.'.$definition['key'].'.num_name'),
            'palette_name' => __('sheets.'.$definition['key'].'.palette_name'),
            'inspection_flag' => __('sheets.'.$definition['key'].'.inspection'),
            'user_id' => __('sheets.'.$definition['key'].'.inspector'),
        ]));

        return redirect()
            ->route($definition['route'].'.show', [$item->sheet] + $this->listQuery($request))
            ->with('status', '更新しました');
    }

    protected function destroyItemSheet(Request $request, Model $item): RedirectResponse
    {
        Gate::authorize('delete', $item);
        $definition = $this->definition();
        $sheet = $item->sheet()->firstOrFail();
        $item->delete();

        return redirect()
            ->route($definition['route'].'.show', [$sheet] + $this->listQuery($request))
            ->with('status', '明細を削除しました');
    }

    protected function savePiece(Request $request, Model $item): RedirectResponse
    {
        Gate::authorize('piece', $item);
        $definition = $this->definition();
        $sheet = $item->sheet()->firstOrFail();

        $validated = $request->validate([
            'piece' => ['nullable', 'string', 'max:255'],
        ], [], [
            'piece' => __('sheets.'.$definition['key'].'.piece'),
        ]);

        $this->records->updatePiece($item, $validated['piece'] ?? null);

        return redirect()
            ->route($definition['route'].'.show', [$sheet] + $this->listQuery($request))
            ->with('status', '個数を保存しました');
    }

    protected function toggleInspection(Request $request, Model $item): RedirectResponse
    {
        Gate::authorize('inspect', $item);
        $definition = $this->definition();
        $sheet = $item->sheet()->firstOrFail();
        $message = $this->records->toggleInspection($item, $request->user());

        return redirect()
            ->route($definition['route'].'.show', [$sheet] + $this->listQuery($request))
            ->with('status', $message);
    }

    protected function toggleApproval(Request $request, Model $sheet): RedirectResponse
    {
        Gate::authorize('approve', $sheet);
        $definition = $this->definition();
        $message = $this->records->toggleApproval($sheet, $request->user());

        return redirect()
            ->route($definition['route'].'.show', [$sheet] + $this->listQuery($request))
            ->with('status', $message);
    }

    protected function renderPdf(Model $sheet): Response
    {
        Gate::authorize('pdf', $sheet);
        $definition = $this->definition();
        $fontDirectory = storage_path('fonts');

        if (! is_dir($fontDirectory)) {
            mkdir($fontDirectory, 0755, true);
        }

        $sheet->load(['result', 'confirmer', 'issuer', 'items.inspector']);

        $pdf = Pdf::loadView('sheets.pdf', [
            'sheet' => $sheet,
            'definition' => $definition,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream($definition['filename'].'_'.$sheet->work_date->format('Ymd').'.pdf');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedHeader(Request $request, bool $creating): array
    {
        $definition = $this->definition();
        $rules = [
            'inout_date' => ['required', 'date'],
            'attachment_flag' => ['required', Rule::in(['0', '1'])],
            'valid' => ['required', Rule::in(['0', '1'])],
            'customer' => ['nullable', 'string', 'max:255'],
            'shipping' => ['nullable', 'string', 'max:255'],
            'memo' => ['nullable', 'string'],
        ];
        $attributes = [
            'inout_date' => __('sheets.'.$definition['key'].'.inout_date'),
            'attachment_flag' => __('sheets.'.$definition['key'].'.attachment'),
            'valid' => __('sheets.'.$definition['key'].'.valid'),
            'customer' => __('sheets.'.$definition['key'].'.customer'),
            'shipping' => __('sheets.'.$definition['key'].'.shipping'),
            'memo' => __('sheets.'.$definition['key'].'.memo'),
        ];

        if ($definition['hasDepot']) {
            $rules['depot'] = ['nullable', 'string', 'max:255'];
            $attributes['depot'] = __('sheets.'.$definition['key'].'.depot');
        }

        if ($definition['hasHeaderPiece']) {
            $rules['piece'] = ['nullable', 'string', 'max:255'];
            $attributes['piece'] = __('sheets.'.$definition['key'].'.piece');
        }

        if ($creating) {
            foreach ($definition['lineColumns'] as $column) {
                $rules[$column] = ['nullable', 'string'];
                $rules['blank_'.$column] = ['nullable', Rule::in(['1'])];
                $attributes[$column] = __('sheets.'.$definition['key'].'.'.$column);
            }
        } else {
            foreach (['result_id', 'confirm_id', 'issue_id'] as $column) {
                $rules[$column] = ['nullable', 'exists:users,id'];
            }
            $attributes['result_id'] = __('sheets.'.$definition['key'].'.result');
            $attributes['confirm_id'] = __('sheets.'.$definition['key'].'.confirm');
            $attributes['issue_id'] = __('sheets.'.$definition['key'].'.issue');
        }

        return $request->validate($rules, [], $attributes);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedLines(Request $request): array
    {
        $definition = $this->definition();
        $rules = [];
        $attributes = [];

        foreach ($definition['lineColumns'] as $column) {
            $rules[$column] = ['nullable', 'string'];
            $rules['blank_'.$column] = ['nullable', Rule::in(['1'])];
            $attributes[$column] = __('sheets.'.$definition['key'].'.'.$column);
        }

        return $request->validate($rules, [], $attributes);
    }

    /**
     * @return array<string, mixed>
     */
    private function listQuery(Request $request): array
    {
        return $request->only([
            'date',
            'start',
            'finish',
            'customer',
            'shipping',
            'name',
            'style_name',
            'user_id',
            'attachment',
            'valid',
            'approval',
            'per_page',
            'page',
        ]);
    }

    /**
     * @return array<string, \Illuminate\Support\Collection<int, string>>
     */
    private function masterNames(): array
    {
        return [
            'customers' => Customer::query()->where('valid', Customer::VALID_OK)->orderBy('id')->pluck('name'),
            'shippings' => Shipping::query()->where('valid', Shipping::VALID_OK)->orderBy('id')->pluck('name'),
            'depots' => Depot::query()->where('valid', Depot::VALID_OK)->orderBy('id')->pluck('name'),
        ];
    }

    /**
     * @param  list<int|null>  $extraIds
     * @return \Illuminate\Database\Eloquent\Collection<int, User>
     */
    private function stampUsers(Model $sheet, array $extraIds = []): \Illuminate\Database\Eloquent\Collection
    {
        $ids = array_filter([
            $sheet->result_id,
            $sheet->confirm_id,
            $sheet->issue_id,
            ...$extraIds,
        ]);

        return User::query()
            ->where(function ($query) use ($ids) {
                $query->whereIn('role', ['manager', 'clerk'])->where('status', User::STATUS_ENROLLMENT);

                if ($ids !== []) {
                    $query->orWhereIn('id', $ids);
                }
            })
            ->orderBy('id')
            ->get();
    }
}
