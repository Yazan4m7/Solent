<?php

namespace App\Modules\Users\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PermissionPreset;
use App\Permission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PermissionPresetController extends Controller
{
    public function index()
    {
        $presets = PermissionPreset::orderBy('name')->get();

        return view('users.permission-presets.index', compact('presets'));
    }

    public function create()
    {
        return $this->form(new PermissionPreset());
    }

    public function edit(PermissionPreset $preset)
    {
        return $this->form($preset);
    }

    public function store(Request $request)
    {
        PermissionPreset::create($this->validatePreset($request));

        return redirect()->route('permission-presets.index')->with('success', __('Role preset created.'));
    }

    public function update(Request $request, PermissionPreset $preset)
    {
        $preset->update($this->validatePreset($request, $preset));

        return redirect()->route('permission-presets.index')->with('success', __('Role preset updated.'));
    }

    private function form(PermissionPreset $preset)
    {
        $permissions = Permission::all();

        return view('users.permission-presets.form', compact('preset', 'permissions'));
    }

    private function validatePreset(Request $request, ?PermissionPreset $preset = null): array
    {
        $unique = Rule::unique('permission_presets', 'name');
        if ($preset) {
            $unique->ignore($preset->id);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::notIn(['Custom']), $unique],
            'permission' => ['required', 'array', 'min:1'],
            'permission.*' => ['integer', 'distinct', Rule::exists('permissions', 'id')->whereNull('deleted_at')],
        ]);

        return ['name' => $data['name'], 'permission_ids' => array_map('intval', $data['permission'])];
    }
}
