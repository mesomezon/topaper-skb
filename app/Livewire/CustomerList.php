<?php

namespace App\Livewire;

use App\Livewire\Concerns\AnnouncesSaveFailure;
use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * お客様一覧。登録・編集・削除・検索はここ。
 * 名前と略称は部分一致。未分類は名前の完全一致で削除できない。
 */
class CustomerList extends Component
{
    use AnnouncesSaveFailure;
    use WithPagination;

    /** @var list<int> */
    private const PER_PAGE_OPTIONS = [20, 50, 100];

    /** @var list<string> */
    private const PARTIAL_MATCH_COLUMNS = ['name', 'abbreviation'];

    public string $name = '';

    public string $abbreviation = '';

    public string $valid = '1';

    public ?int $editingId = null;

    public bool $formOpen = false;

    #[Url(as: 'name', except: '')]
    public string $searchName = '';

    #[Url(as: 'abbreviation', except: '')]
    public string $searchAbbreviation = '';

    #[Url(as: 'valid', except: '')]
    public string $searchValid = '';

    public bool $searchOpen = false;

    public string $searchNameInput = '';

    public string $searchAbbreviationInput = '';

    public string $searchValidInput = '';

    #[Url(as: 'sort', except: 'id')]
    public string $sort = 'id';

    #[Url(as: 'dir', except: 'asc')]
    public string $direction = 'asc';

    #[Url(as: 'per_page', except: 20)]
    public int $perPage = 20;

    public function toggleForm(): void
    {
        if (! $this->formOpen) {
            $this->authorize('create', Customer::class);
        }

        $this->formOpen = ! $this->formOpen;
        $this->clearForm();
    }

    public function edit(int $customerId): void
    {
        $customer = Customer::query()->findOrFail($customerId);
        $this->authorize('update', $customer);

        $this->editingId = $customer->id;
        $this->name = $customer->name;
        $this->abbreviation = $customer->abbreviation;
        $this->valid = (string) $customer->valid;
        $this->formOpen = true;
        $this->saveFailed = false;
        $this->resetValidation();

        $this->js(<<<'JS'
            (() => {
                const panel = document.getElementById('customer-form');
                if (! panel) {
                    return;
                }
                panel.scrollIntoView({ block: 'start' });
                panel.focus({ preventScroll: true });
            })()
        JS);
    }

    public function save(): void
    {
        $this->name = trim($this->name);
        $this->abbreviation = trim($this->abbreviation);

        if ($this->editingId) {
            $customer = Customer::query()->findOrFail($this->editingId);
            $this->authorize('update', $customer);
        } else {
            $customer = null;
            $this->authorize('create', Customer::class);
        }

        try {
            $validated = $this->validate([
                'name' => ['required', 'string', 'max:255'],
                'abbreviation' => ['required', 'string', 'max:255'],
                'valid' => ['required', Rule::in(['0', '1'])],
            ], [], [
                'name' => __('customers.name'),
                'abbreviation' => __('customers.abbreviation'),
                'valid' => __('customers.valid'),
            ]);
        } catch (ValidationException $e) {
            $this->failSave('customer-form', 'customer-save-error');
            throw $e;
        }

        $attributes = [
            'name' => $validated['name'],
            'abbreviation' => $validated['abbreviation'],
            'valid' => (int) $validated['valid'],
        ];

        if ($customer) {
            $customer->update($attributes);
        } else {
            Customer::query()->create($attributes);
        }

        $this->clearForm();
        $this->formOpen = false;
    }

    public function destroy(int $customerId): void
    {
        $customer = Customer::query()->findOrFail($customerId);
        $this->authorize('delete', $customer);
        $customer->delete();

        if ($this->editingId === $customerId) {
            $this->clearForm();
            $this->formOpen = false;
        }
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
        $this->searchName = trim($this->searchNameInput);
        $this->searchAbbreviation = trim($this->searchAbbreviationInput);
        $this->searchValid = in_array($this->searchValidInput, ['0', '1'], true)
            ? $this->searchValidInput
            : '';

        $this->syncSearchInputs();
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->reset(
            'searchName',
            'searchAbbreviation',
            'searchValid',
            'searchNameInput',
            'searchAbbreviationInput',
            'searchValidInput',
        );
        $this->resetPage();
    }

    public function sortBy(string $column): void
    {
        if (! array_key_exists($column, $this->sortableColumns())) {
            return;
        }

        if ($this->sort === $column) {
            $this->direction = $this->direction === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort = $column;
            $this->direction = 'asc';
        }

        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->perPage = $this->perPageValue();
        $this->resetPage();
    }

    public function render()
    {
        $this->authorize('viewAny', Customer::class);

        $conditions = $this->searchConditions();

        return view('livewire.customer-list', [
            'customers' => $this->filteredCustomers($conditions),
            'hasSearch' => $conditions !== [],
            'sortableColumns' => $this->sortableColumns(),
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'listQuery' => $this->listQuery($conditions),
        ]);
    }

    /**
     * @param  array<string, string>  $conditions
     */
    private function filteredCustomers(array $conditions): LengthAwarePaginator
    {
        $sort = $this->sortColumn();
        $query = Customer::query()->orderBy($sort, $this->sortDirection());

        if ($sort !== 'id') {
            $query->orderBy('id');
        }

        foreach (self::PARTIAL_MATCH_COLUMNS as $column) {
            if (isset($conditions[$column])) {
                $query->where($column, 'like', '%'.$this->escapeLike($conditions[$column]).'%');
            }
        }

        if (isset($conditions['valid'])) {
            $query->where('valid', (int) $conditions['valid']);
        }

        return $query->paginate($this->perPageValue());
    }

    /**
     * @return array<string, string>
     */
    private function searchConditions(): array
    {
        $conditions = array_filter([
            'name' => trim($this->searchName),
            'abbreviation' => trim($this->searchAbbreviation),
        ], fn (string $value): bool => $value !== '');

        if (in_array($this->searchValid, ['0', '1'], true)) {
            $conditions['valid'] = $this->searchValid;
        }

        return $conditions;
    }

    /**
     * @param  array<string, string>  $conditions
     * @return array<string, string|int>
     */
    private function listQuery(array $conditions): array
    {
        $query = $conditions;

        if ($this->sortColumn() !== 'id') {
            $query['sort'] = $this->sortColumn();
        }

        if ($this->sortDirection() === 'desc') {
            $query['dir'] = 'desc';
        }

        if ($this->perPageValue() !== self::PER_PAGE_OPTIONS[0]) {
            $query['per_page'] = $this->perPageValue();
        }

        if ($this->getPage() > 1) {
            $query['page'] = $this->getPage();
        }

        return $query;
    }

    /**
     * @return array<string, string>
     */
    private function sortableColumns(): array
    {
        return [
            'id' => 'ID',
            'name' => __('customers.name'),
            'abbreviation' => __('customers.abbreviation'),
            'valid' => __('customers.valid'),
        ];
    }

    private function sortColumn(): string
    {
        return array_key_exists($this->sort, $this->sortableColumns()) ? $this->sort : 'id';
    }

    private function sortDirection(): string
    {
        return $this->direction === 'desc' ? 'desc' : 'asc';
    }

    private function perPageValue(): int
    {
        $perPage = (int) $this->perPage;

        return in_array($perPage, self::PER_PAGE_OPTIONS, true)
            ? $perPage
            : self::PER_PAGE_OPTIONS[0];
    }

    private function syncSearchInputs(): void
    {
        $this->searchNameInput = $this->searchName;
        $this->searchAbbreviationInput = $this->searchAbbreviation;
        $this->searchValidInput = $this->searchValid;
    }

    private function clearForm(): void
    {
        $this->reset('name', 'abbreviation', 'valid', 'editingId');
        $this->saveFailed = false;
        $this->resetValidation();
    }

    private function escapeLike(string $value): string
    {
        return addcslashes($value, '\\%_');
    }
}
