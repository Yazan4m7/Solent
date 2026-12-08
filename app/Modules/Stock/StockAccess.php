<?php

namespace App\Modules\Stock;

use App\Support\Tenancy\TenantContext;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class StockAccess
{
    public const MANAGE_PERMISSION = 134;
    public const MANAGE_PERMISSION_NAME = 'Manage Stock';

    public static function isWorkspace(Request $request): bool
    {
        $context = app()->bound('app.tenant_context') ? app('app.tenant_context') : null;

        return $context instanceof TenantContext && $context->isResolved() && $context->isActive()
            && TenantContext::normalizeHost($request->getHost()) !== config('tenancy.platform_admin_host')
            && ! (app()->bound('app.tenant_demo_active') && app('app.tenant_demo_active'));
    }

    public static function canManage(?User $user): bool
    {
        return $user && ($user->is_admin || $user->permissions()
            ->where('permission_id', self::MANAGE_PERMISSION)->exists());
    }

    public static function isInstalled(): bool
    {
        return Schema::hasTable('solent_stock_materials') && Schema::hasTable('solent_stock_movements');
    }

    public static function suppliersInstalled(): bool
    {
        return Schema::hasTable('solent_stock_suppliers')
            && Schema::hasTable('solent_stock_receipts');
    }
}
