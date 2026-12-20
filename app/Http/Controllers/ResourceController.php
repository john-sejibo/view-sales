<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

/**
 * Generic list / create / edit / delete screens driven by $columns and $fields.
 * Role access is enforced in routes/web.php; this class only decides which buttons to show.
 */
abstract class ResourceController extends Controller
{
    protected string $model;
    protected string $route;
    protected string $title;
    protected string $single;
    protected string $icon = 'bi-list-ul';
    protected array $columns = [];
    protected array $fields = [];
    protected array $search = [];
    protected array $with = [];
    protected string $orderBy = 'id';
    protected string $dir = 'desc';
    protected array $createRoles = ['admin', 'manager'];
    protected array $editRoles = ['admin', 'manager'];
    protected array $deleteRoles = ['admin', 'manager'];

    protected function config(): array
    {
        $role = auth()->user()->role;

        return [
            'title' => $this->title, 'single' => $this->single, 'route' => $this->route, 'icon' => $this->icon,
            'columns' => array_values(array_filter($this->columns, fn ($c) => ! isset($c['roles']) || in_array($role, $c['roles'], true))),
            'canCreate' => in_array($role, $this->createRoles, true),
            'canEdit' => in_array($role, $this->editRoles, true),
            'canDelete' => in_array($role, $this->deleteRoles, true),
            'searchable' => (bool) $this->search,
        ];
    }

    protected function query(Request $request)
    {
        $q = ($this->model)::query()->with($this->with);

        if ($term = trim((string) $request->query('q'))) {
            $q->where(function ($w) use ($term) {
                $like = '%'.mb_strtolower(addcslashes($term, '%_\\')).'%';
                foreach ($this->search as $col) {
                    $w->orWhereRaw('LOWER('.$col.') LIKE ?', [$like]);
                }
            });
        }

        return $q->orderBy($this->orderBy, $this->dir);
    }

    public function index(Request $request)
    {
        return view('crud.index', [
            'c' => $this->config(),
            'rows' => $this->query($request)->paginate(15)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('crud.form', ['c' => $this->config(), 'fields' => $this->visibleFields(true), 'item' => new ($this->model)()]);
    }

    public function edit(int $id)
    {
        $item = ($this->model)::findOrFail($id);

        return view('crud.form', ['c' => $this->config(), 'fields' => $this->visibleFields(false), 'item' => $item]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, null, true);
        $item = ($this->model)::create($this->beforeCreate($data));
        $this->afterCreate($item, $data);

        return redirect()->route($this->route.'.index')->with('success', $this->single.' created.');
    }

    public function update(Request $request, int $id)
    {
        $item = ($this->model)::findOrFail($id);
        $data = $this->validated($request, $item, false);
        $item->update($this->beforeUpdate($data, $item));

        return redirect()->route($this->route.'.index')->with('success', $this->single.' updated.');
    }

    public function destroy(int $id)
    {
        $item = ($this->model)::findOrFail($id);

        try {
            $item->delete();
        } catch (QueryException) {
            return back()->with('error', "This {$this->single} is used by other records and cannot be deleted.");
        }

        return redirect()->route($this->route.'.index')->with('success', $this->single.' deleted.');
    }

    // ---- hooks -------------------------------------------------------------------------------------------------

    protected function beforeCreate(array $data): array { return $data; }
    protected function beforeUpdate(array $data, Model $item): array { return $data; }
    protected function afterCreate(Model $item, array $data): void {}

    // ---- helpers -----------------------------------------------------------------------------------------------

    protected function visibleFields(bool $creating): array
    {
        $out = [];
        foreach ($this->fields as $name => $f) {
            if (($f['only'] ?? null) === 'create' && ! $creating) continue;
            if (($f['only'] ?? null) === 'edit' && $creating) continue;
            if (isset($f['options']) && $f['options'] instanceof Closure) {
                $f['options'] = ($f['options'])();
            }
            $out[$name] = $f;
        }

        return $out;
    }

    protected function validated(Request $request, ?Model $item, bool $creating): array
    {
        $rules = [];
        foreach ($this->visibleFields($creating) as $name => $f) {
            $r = $f['rules'] ?? 'nullable';
            $rules[$name] = $r instanceof Closure ? $r($item) : $r;
            if (($f['type'] ?? 'text') === 'checkbox') {
                $request->merge([$name => $request->boolean($name)]);
            }
        }

        return $request->validate($rules);
    }
}
