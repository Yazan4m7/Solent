<?php

namespace App\Modules\Stock\Http\Middleware;

use App\Modules\Stock\StockAccess;
use Closure;
use Illuminate\Http\Request;

class AuthorizeStock
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless(StockAccess::isWorkspace($request), 404);
        abort_unless(StockAccess::canManage($request->user()), 403);
        abort_unless(StockAccess::isInstalled(), 404);

        return $next($request);
    }
}
