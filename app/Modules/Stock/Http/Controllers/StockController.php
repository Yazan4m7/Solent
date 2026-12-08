<?php

namespace App\Modules\Stock\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    public function index()
    {
        return view('stock::materials', [
            'materials' => DB::table('solent_stock_materials')->orderBy('name')->orderBy('id')->paginate(25),
        ]);
    }

    public function create()
    {
        return view('stock::create');
    }

    public function store(Request $request)
    {
        if (is_string($request->input('code'))) {
            $request->merge(['code' => strtoupper($request->input('code'))]);
        }
        $material = $request->validate([
            'code' => ['required', 'string', 'max:40', 'regex:/\A[A-Z0-9][A-Z0-9._-]*\z/', 'unique:solent_stock_materials,code'],
            'name' => ['required', 'string', 'max:120'],
            'unit' => ['required', 'string', 'max:24'],
        ]);

        try {
            $id = DB::table('solent_stock_materials')->insertGetId($material + [
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() !== '23000'
                || ! DB::table('solent_stock_materials')->where('code', $material['code'])->exists()) {
                throw $exception;
            }

            throw ValidationException::withMessages(['code' => __('validation.unique', ['attribute' => __('stock.code')])]);
        }

        return redirect()->route('stock.materials.show', $id)->with('status', __('stock.material_created'));
    }

    public function show(int $material)
    {
        $item = DB::table('solent_stock_materials')->find($material);
        abort_if($item === null, 404);

        return view('stock::material', ['material' => $item, 'requestId' => (string) Str::uuid()]);
    }

    public function recordMovement(Request $request, int $material)
    {
        if (is_string($request->input('quantity'))) {
            $request->merge(['quantity' => strtr($request->input('quantity'), [
                '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
                '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9', '٫' => '.',
            ])]);
        }
        $data = $request->validate([
            'type' => ['required', 'in:receive,issue'],
            'quantity' => ['required', 'regex:/\A[0-9]{1,9}(?:[.,][0-9]{1,3})?\z/'],
            'notes' => ['nullable', 'string', 'max:500'],
            'request_id' => ['required', 'uuid'],
        ], ['quantity.regex' => __('stock.invalid_quantity')]);

        // The Stock system tracks quantities in thousandths to avoid floating-point drift.
        [$whole, $fraction] = array_pad(preg_split('/[.,]/', (string) $data['quantity']), 2, '');
        $quantity = (int) $whole * 1000 + (int) str_pad($fraction, 3, '0');
        if ($quantity === 0) {
            throw ValidationException::withMessages(['quantity' => __('stock.invalid_quantity')]);
        }

        $userId = (int) $request->user()->getAuthIdentifier();
        $notes = $data['notes'] ?? null;

        DB::transaction(function () use ($material, $data, $quantity, $userId, $notes): void {
            $item = DB::table('solent_stock_materials')->where('id', $material)->lockForUpdate()->first();
            abort_if($item === null, 404);

            $previous = DB::table('solent_stock_movements')
                ->where('stock_material_id', $item->id)->where('request_id', $data['request_id'])->first();
            if ($previous) {
                if ($previous->type !== $data['type'] || (int) $previous->quantity !== $quantity
                    || (int) $previous->user_id !== $userId || $previous->notes !== $notes) {
                    throw ValidationException::withMessages(['quantity' => __('stock.movement_already_saved')]);
                }

                return;
            }

            $balance = (int) $item->quantity + ($data['type'] === 'issue' ? -$quantity : $quantity);
            if ($balance < 0) {
                throw ValidationException::withMessages(['quantity' => __('stock.insufficient_stock')]);
            }

            $now = now();
            DB::table('solent_stock_materials')->where('id', $item->id)->update(['quantity' => $balance, 'updated_at' => $now]);
            DB::table('solent_stock_movements')->insert([
                'stock_material_id' => $item->id,
                'user_id' => $userId,
                'type' => $data['type'],
                'quantity' => $quantity,
                'notes' => $notes,
                'request_id' => $data['request_id'],
                'created_at' => $now,
            ]);
        }, 3);

        return redirect()->route('stock.materials.show', $material)->with('status', __('stock.movement_saved'));
    }

    public function movements()
    {
        $movements = DB::table('solent_stock_movements')
            ->join('solent_stock_materials', 'solent_stock_materials.id', '=', 'solent_stock_movements.stock_material_id')
            ->leftJoin('users', 'users.id', '=', 'solent_stock_movements.user_id')
            ->select('solent_stock_movements.*', 'solent_stock_materials.name', 'solent_stock_materials.unit', 'users.username')
            ->orderByDesc('solent_stock_movements.id')
            ->paginate(25);

        return view('stock::movements', ['movements' => $movements]);
    }
}
