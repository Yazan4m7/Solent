<?php

namespace App\Modules\Cases\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Shade;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShadeController extends Controller
{
    public function index()
    {
        $shades = Shade::withTrashed()->orderBy('code')->get();

        return view('cases.shades', compact('shades'));
    }

    public function store(Request $request)
    {
        Shade::create($this->validateShade($request));

        return back()->with('success', __('Shade added.'));
    }

    public function update(Request $request, Shade $shade)
    {
        $shade->update($this->validateShade($request, $shade));

        return back()->with('success', __('Shade updated.'));
    }

    public function archive(Shade $shade)
    {
        $shade->delete();

        return back()->with('success', __('Shade archived.'));
    }

    public function restore(int $id)
    {
        Shade::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', __('Shade restored.'));
    }

    private function validateShade(Request $request, ?Shade $shade = null): array
    {
        $unique = Rule::unique('colors', 'code');
        if ($shade) {
            $unique->ignore($shade->id);
        }

        return $request->validate([
            'code' => ['required', 'string', 'max:40', Rule::notIn(['0', 'None']), $unique],
        ]);
    }
}
