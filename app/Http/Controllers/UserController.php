<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends ResourceController
{
    protected string $model = User::class;
    protected string $route = 'users';
    protected string $title = 'Users';
    protected string $single = 'User';
    protected string $icon = 'bi-person-gear';
    protected array $search = ['name', 'email'];
    protected array $createRoles = ['admin'];
    protected array $editRoles = ['admin'];
    protected array $deleteRoles = ['admin'];
    protected array $columns = [
        ['label' => 'Name', 'key' => 'name'],
        ['label' => 'Email', 'key' => 'email'],
        ['label' => 'Role', 'key' => 'role', 'type' => 'role'],
        ['label' => 'Status', 'key' => 'is_active', 'type' => 'bool'],
        ['label' => 'Last login', 'key' => 'last_login_at', 'type' => 'datetime'],
    ];

    public function __construct()
    {
        $this->fields = [
            'name' => ['label' => 'Full name', 'type' => 'text', 'rules' => 'required|string|max:120', 'col' => 6],
            'email' => ['label' => 'Email', 'type' => 'email', 'col' => 6,
                'rules' => fn ($m) => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($m?->id)]],
            'role' => ['label' => 'Role', 'type' => 'select', 'options' => User::ROLES, 'rules' => 'required|in:admin,manager,cashier', 'col' => 6, 'default' => 'cashier'],
            'password' => ['label' => 'Password', 'type' => 'password', 'col' => 6,
                'help' => 'Minimum 10 characters with upper and lower case letters and a number. Leave blank when editing to keep the current password.',
                'rules' => fn ($m) => [$m ? 'nullable' : 'required', Password::min(10)->mixedCase()->numbers()]],
            'is_active' => ['label' => 'Account is active', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
        ];
    }

    protected function beforeUpdate(array $data, Model $item): array
    {
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }
        // An admin must not lock themselves out.
        if ($item->id === auth()->id()) {
            $data['role'] = 'admin';
            $data['is_active'] = true;
        }

        return $data;
    }

    public function destroy(int $id)
    {
        abort_if($id === auth()->id(), 422, 'You cannot delete your own account.');

        return parent::destroy($id);
    }
}
