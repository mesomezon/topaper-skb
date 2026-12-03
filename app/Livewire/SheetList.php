<?php

namespace App\Livewire;

use App\Models\Direction;
use App\Models\Report;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * 入荷連絡書と出荷指示書の一覧。日付の移動と検索はここ。
 */
class SheetList extends Component
{
    use WithPagination;

    /** @var list<int> */
    private const PER_PAGE_OPTIONS = [20, 50, 100];

    public string $kind = 'report';

    #[Url(as: 'date', except: '')]
    public string $date = '';

    #[Url(as: 'start', except: '')]
    public string $start = '';

    #[Url(as: 'finish', except: '')]
    public string $finish = '';

    #[Url(as: 'customer', except: '')]
    public string $customer = '';

    #[Url(as: 'shipping', except: '')]
    public string $shipping = '';

    #[Url(as: 'name', except: '')]
    public string $itemName = '';

    #[Url(as: 'style_name', except: '')]
    public string $styleName = '';

    #[Url(as: 'user_id', except: '')]
    public string $userId = '';

    #[Url(as: 'attachment', except: '')]
    public string $attachment = '';

    #[Url(as: 'valid', except: '')]
    public string $valid = '';

    #[Url(as: 'approval', except: '')]
    public string $approval = '';

    #[Url(as: 'per_page', except: 20)]
    public int $perPage = 20;

    public bool $searchOpen = false;

    public string $startInput = '';

    public string $finishInput = '';

    public string $customerInput = '';

    public string $shippingInput = '';

    public string $itemNameInput = '';

    public string $styleNameInput = '';

    public string $userIdInput = '';

    public string $attachmentInput = '';

    public string $validInput = '';

    public string $approvalInput = '';

    public function mount(string $kind): void
    {
        if (! in_array($kind, ['report', 'direction'], true)) {
            abort(404);
        }

        $this->kind = $kind;
        $this->syncSearchInputs();
    }

    public function showDay(string $date): void
    {
        $this->date = $this->dateOrEmpty($date);
        $this->start = '';
        $this->finish = '';
        $this->syncSearchInputs();
        $this->resetPage();
    }

    public function toggleSearch(): void
    {
        $this->searchOpen = ! $this->searchOpen;

        if ($this->searchOpen) {
            $this->syncSearchInputs();
        }
    }

    public function applySearch(): void
    {
        $this->start = $this->dateOrEmpty($this->startInput);
        $this->finish = $this->dateOrEmpty($this->finishInput);
        $this->customer = trim($this->customerInput);
        $this->shipping = trim($this->shippingInput);
        $this->itemName = trim($this->itemNameInput);
        $this->styleName = trim($this->styleNameInput);
        $this->userId = ctype_digit($this->userIdInput) ? $this->userIdInput : '';
        $this->attachment = in_array($this->attachmentInput, ['0', '1'], true) ? $this->attachmentInput : '';
        $this->valid = in_array($this->validInput, ['0', '1'], true) ? $this->validInput : '';
        $this->approval = in_array($this->approvalInput, ['0', '1'], true) ? $this->approvalInput : '';

        if ($this->start !== '' || $this->finish !== '') {
            $this->date = '';
        }

        $this->syncSearchInputs();
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->reset(
            'start',
            'finish',
            'customer',
            'shipping',
            'itemName',
            'styleName',
            'userId',
            'attachment',
            'valid',
            'approval',
            'startInput',
            'finishInput',
            'customerInput',
            'shippingInput',
            'itemNameInput',
            'styleNameInput',
            'userIdInput',
            'attachmentInput',
            'validInput',
            'approvalInput',
        );
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->perPage = $this->perPageValue();
        $this->resetPage();
    }

    public function render()
    {
        $definition = $this->definition();
        $this->authorize('viewAny', $definition['model']);

        $base = $this->date !== '' ? $this->date : ($this->start !== '' && $this->start === $this->finish ? $this->start : now()->toDateString());

        return view('livewire.sheet-list', [
            'definition' => $definition,
            'sheets' => $this->sheets(),
            'authors' => User::query()
                ->whereIn('role', ['system', 'manager', 'clerk'])
                ->where('status', User::STATUS_ENROLLMENT)
                ->orderBy('id')
                ->get(),
            'previousDay' => \Carbon\Carbon::parse($base)->subDay()->toDateString(),
            'today' => now()->toDateString(),
            'nextDay' => \Carbon\Carbon::parse($base)->addDay()->toDateString(),
            'shownDay' => $this->date,
            'hasSearch' => $this->hasSearch(),
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'listQuery' => $this->listQuery(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function definition(): array
    {
        return $this->kind === 'direction' ? Direction::definition() : Report::definition();
    }

    private function sheets(): LengthAwarePaginator
    {
        $definition = $this->definition();
        $query = $definition['model']::query()
            ->with(['user', 'items'])
            ->withCount([
                'items',
                'items as inspected_count' => fn (Builder $items) => $items->where('inspection_flag', 1),
            ])
            ->orderByDesc('inout_date')
            ->orderByDesc('id');

        if ($this->start !== '' || $this->finish !== '') {
            if ($this->start !== '') {
                $query->whereDate('inout_date', '>=', $this->start);
            }

            if ($this->finish !== '') {
                $query->whereDate('inout_date', '<=', $this->finish);
            }
        } elseif ($this->date !== '') {
            $query->whereDate('inout_date', $this->date);
        }

        foreach ([
            'customer' => $this->customer,
            'shipping' => $this->shipping,
            'name' => $this->itemName,
            'style_name' => $this->styleName,
        ] as $column => $value) {
            if ($value === '') {
                continue;
            }

            $query->whereHas('items', function (Builder $items) use ($column, $value) {
                $items->where($column, 'like', '%'.addcslashes($value, '\\%_').'%');
            });
        }

        if ($this->userId !== '') {
            $query->where('user_id', (int) $this->userId);
        }

        if ($this->attachment !== '') {
            $query->where('attachment_flag', (int) $this->attachment);
        }

        if ($this->valid !== '') {
            $query->where('valid', (int) $this->valid);
        }

        if ($this->approval === '1') {
            $query->whereNotNull('result_id');
        } elseif ($this->approval === '0') {
            $query->whereNull('result_id');
        }

        return $query->paginate($this->perPageValue());
    }

    private function hasSearch(): bool
    {
        return $this->start !== ''
            || $this->finish !== ''
            || $this->customer !== ''
            || $this->shipping !== ''
            || $this->itemName !== ''
            || $this->styleName !== ''
            || $this->userId !== ''
            || $this->attachment !== ''
            || $this->valid !== ''
            || $this->approval !== '';
    }

    /**
     * @return array<string, string|int>
     */
    private function listQuery(): array
    {
        $query = array_filter([
            'date' => $this->date,
            'start' => $this->start,
            'finish' => $this->finish,
            'customer' => $this->customer,
            'shipping' => $this->shipping,
            'name' => $this->itemName,
            'style_name' => $this->styleName,
            'user_id' => $this->userId,
            'attachment' => $this->attachment,
            'valid' => $this->valid,
            'approval' => $this->approval,
        ], fn (string $value): bool => $value !== '');

        if ($this->perPageValue() !== self::PER_PAGE_OPTIONS[0]) {
            $query['per_page'] = $this->perPageValue();
        }

        if ($this->getPage() > 1) {
            $query['page'] = $this->getPage();
        }

        return $query;
    }

    private function perPageValue(): int
    {
        return in_array($this->perPage, self::PER_PAGE_OPTIONS, true)
            ? $this->perPage
            : self::PER_PAGE_OPTIONS[0];
    }

    private function syncSearchInputs(): void
    {
        $this->startInput = $this->start;
        $this->finishInput = $this->finish;
        $this->customerInput = $this->customer;
        $this->shippingInput = $this->shipping;
        $this->itemNameInput = $this->itemName;
        $this->styleNameInput = $this->styleName;
        $this->userIdInput = $this->userId;
        $this->attachmentInput = $this->attachment;
        $this->validInput = $this->valid;
        $this->approvalInput = $this->approval;
    }

    private function dateOrEmpty(string $value): string
    {
        $date = \DateTime::createFromFormat('Y-m-d', $value);

        return $date && $date->format('Y-m-d') === $value ? $value : '';
    }
}
