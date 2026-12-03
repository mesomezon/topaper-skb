<?php

namespace App\Livewire;

use App\Livewire\Concerns\AnnouncesSaveFailure;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * ユーザー一覧。登録・編集・削除・検索はここ。
 * 検索状態は URL に載せる。メール・種別・状態は入力欄を出さない。
 */
class UserList extends Component
{
    use AnnouncesSaveFailure;
    use WithPagination;

    /** @var list<int> */
    private const PER_PAGE_OPTIONS = [20, 50, 100];

    /** @var list<string> */
    private const PARTIAL_MATCH_COLUMNS = ['name', 'abbreviation', 'username'];

    public string $name = '';

    public string $abbreviation = '';

    public string $username = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $role = 'liftman';

    public string $status = '1';

    public ?int $editingId = null;

    public bool $formOpen = false;

    #[Url(as: 'name', except: '')]
    public string $searchName = '';

    #[Url(as: 'abbreviation', except: '')]
    public string $searchAbbreviation = '';

    #[Url(as: 'username', except: '')]
    public string $searchUsername = '';

    #[Url(as: 'role', except: '')]
    public string $searchRole = '';

    #[Url(as: 'status', except: '')]
    public string $searchStatus = '';

    public bool $searchOpen = false;

    public string $searchNameInput = '';

    public string $searchAbbreviationInput = '';

    public string $searchUsernameInput = '';

    public string $searchRoleInput = '';

    public string $searchStatusInput = '';

    #[Url(as: 'sort', except: 'id')]
    public string $sort = 'id';

    #[Url(as: 'dir', except: 'asc')]
    public string $direction = 'asc';

    #[Url(as: 'per_page', except: 20)]
    public int $perPage = 20;

    public function toggleForm(): void
    {
        if (! $this->formOpen) {
            $this->authorize('create', User::class);
        }

        $this->formOpen = ! $this->formOpen;
        $this->clearForm();
    }

    public function edit(int $userId): void
    {
        $user = User::query()->findOrFail($userId);
        $this->authorize('update', $user);

        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->abbreviation = $user->abbreviation;
        $this->username = $user->username;
        $this->password = '';
        $this->password_confirmation = '';
        $this->role = $user->role;
        $this->status = (string) $user->status;
        $this->formOpen = true;
        $this->saveFailed = false;
        $this->resetValidation();

        $this->js(<<<'JS'
            (() => {
                const panel = document.getElementById('user-form');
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
        $this->username = trim($this->username);

        if ($this->editingId) {
            $user = User::query()->findOrFail($this->editingId);
            $this->authorize('update', $user);
        } else {
            $user = null;
            $this->authorize('create', User::class);
        }

        $allowedRoles = array_keys(auth()->user()->assignableRoles());
        if ($user) {
            $allowedRoles[] = $user->role;
        }

        try {
            $validated = $this->validate([
                'name' => ['required', 'string', 'max:255'],
                'abbreviation' => ['required', 'string', 'max:255'],
                'username' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('users', 'username')->ignore($this->editingId),
                ],
                'password' => [
                    Rule::excludeIf($this->editingId !== null && $this->password === ''),
                    Rule::requiredIf($this->editingId === null),
                    'string',
                    'alpha_num',
                    'min:8',
                    'max:12',
                    'confirmed',
                ],
                'role' => ['required', Rule::in(array_unique($allowedRoles))],
                'status' => ['required', Rule::in(['0', '1', '2'])],
            ]);
        } catch (ValidationException $e) {
            $this->failSave('user-form', 'user-save-error');
            throw $e;
        }

        $attributes = [
            'name' => $validated['name'],
            'abbreviation' => $validated['abbreviation'],
            'username' => $validated['username'],
            'role' => $validated['role'],
            'status' => (int) $validated['status'],
        ];

        if (array_key_exists('password', $validated)) {
            $attributes['password'] = $validated['password'];
        }

        if ($user) {
            $user->update($attributes);
        } else {
            User::query()->create($attributes);
        }

        $this->clearForm();
        $this->formOpen = false;
    }

    public function destroy(int $userId): void
    {
        $user = User::query()->findOrFail($userId);
        $this->authorize('delete', $user);
        $user->delete();

        if ($this->editingId === $userId) {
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
        $this->searchUsername = trim($this->searchUsernameInput);
        $this->searchRole = array_key_exists($this->searchRoleInput, __('roles'))
            ? $this->searchRoleInput
            : '';
        $this->searchStatus = $this->existingStatus($this->searchStatusInput);

        $this->syncSearchInputs();
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->reset(
            'searchName',
            'searchAbbreviation',
            'searchUsername',
            'searchRole',
            'searchStatus',
            'searchNameInput',
            'searchAbbreviationInput',
            'searchUsernameInput',
            'searchRoleInput',
            'searchStatusInput',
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
        $this->authorize('viewAny', User::class);

        $conditions = $this->searchConditions();

        return view('livewire.user-list', [
            'users' => $this->filteredUsers($conditions),
            'hasSearch' => $conditions !== [],
            'sortableColumns' => $this->sortableColumns(),
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'listQuery' => $this->listQuery($conditions),
            'roleOptions' => $this->roleOptions(),
        ]);
    }

    /**
     * @param  array<string, string>  $conditions
     */
    private function filteredUsers(array $conditions): LengthAwarePaginator
    {
        $sort = $this->sortColumn();
        $query = User::query()->orderBy($sort, $this->sortDirection());

        if ($sort !== 'id') {
            $query->orderBy('id');
        }

        foreach (self::PARTIAL_MATCH_COLUMNS as $column) {
            if (isset($conditions[$column])) {
                $query->where($column, 'like', '%'.$this->escapeLike($conditions[$column]).'%');
            }
        }

        if (isset($conditions['role'])) {
            $query->where('role', $conditions['role']);
        }

        if (isset($conditions['status'])) {
            $query->where('status', (int) $conditions['status']);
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
            'username' => trim($this->searchUsername),
        ], fn (string $value): bool => $value !== '');

        if (array_key_exists($this->searchRole, __('roles'))) {
            $conditions['role'] = $this->searchRole;
        }

        $status = $this->existingStatus($this->searchStatus);
        if ($status !== '') {
            $conditions['status'] = $status;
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
            'name' => __('validation.attributes.name'),
            'abbreviation' => __('validation.attributes.abbreviation'),
            'username' => __('validation.attributes.username'),
            'role' => __('validation.attributes.role'),
            'status' => __('validation.attributes.status'),
        ];
    }

    /**
     * @return array<string, string>
     */
    private function roleOptions(): array
    {
        $roles = auth()->user()->assignableRoles();

        if ($this->editingId !== null && ! array_key_exists($this->role, $roles) && array_key_exists($this->role, __('roles'))) {
            $roles = [$this->role => __('roles.'.$this->role)] + $roles;
        }

        return $roles;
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

    private function existingStatus(string $value): string
    {
        if ($value !== '' && ctype_digit($value) && array_key_exists((int) $value, __('statuses'))) {
            return (string) (int) $value;
        }

        return '';
    }

    private function syncSearchInputs(): void
    {
        $this->searchNameInput = $this->searchName;
        $this->searchAbbreviationInput = $this->searchAbbreviation;
        $this->searchUsernameInput = $this->searchUsername;
        $this->searchRoleInput = $this->searchRole;
        $this->searchStatusInput = $this->searchStatus;
    }

    private function clearForm(): void
    {
        $this->reset(
            'name',
            'abbreviation',
            'username',
            'password',
            'password_confirmation',
            'role',
            'status',
            'editingId',
        );
        $this->saveFailed = false;
        $this->resetValidation();
    }

    private function escapeLike(string $value): string
    {
        return addcslashes($value, '\\%_');
    }
}
