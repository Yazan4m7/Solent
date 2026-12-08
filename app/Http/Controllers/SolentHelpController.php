<?php

namespace App\Http\Controllers;

use App\Support\Tenancy\TenantContext;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

class SolentHelpController extends Controller
{
    public function index(): View
    {
        $directory = $this->directory();
        $sections = config('solent_help.sections', []);
        $ready = [];

        foreach ($sections as $section) {
            foreach ($section['videos'] as $id => $title) {
                $ready[$id] = $this->isVideoPresent($directory . '/' . $id . '.mp4');
            }
        }

        return view('solent-help.index', compact('sections', 'ready'));
    }

    public function video(string $id): BinaryFileResponse
    {
        $directory = $this->directory();
        abort_unless(preg_match('/^0[1-9]$/D', $id), 404);
        $path = $directory . '/' . $id . '.mp4';
        abort_unless($this->isVideoPresent($path), 404);

        $response = response()->file($path, [
            'Content-Type' => 'video/mp4',
            'X-Content-Type-Options' => 'nosniff',
            'Cross-Origin-Resource-Policy' => 'same-origin',
        ]);
        $response->setPrivate();
        $response->headers->addCacheControlDirective('no-store');
        $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_INLINE, 'solent-help-' . $id . '.mp4');

        return $response;
    }

    private function directory(): string
    {
        $context = app()->bound('app.tenant_context') ? app('app.tenant_context') : null;
        abort_unless($context instanceof TenantContext && $context->isResolved()
            && $context->isActive() && $context->source !== 'platform_admin', 404);

        return storage_path('app/private/solent-help/shared-training');
    }

    private function isVideoPresent(string $path): bool
    {
        return is_file($path) && !is_link($path) && is_readable($path) && filesize($path) > 0;
    }
}
