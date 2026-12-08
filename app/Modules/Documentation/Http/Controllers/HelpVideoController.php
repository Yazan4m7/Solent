<?php

namespace App\Modules\Documentation\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HelpVideoController extends Controller
{
    public function index(): View
    {
        $videos = collect(config('help_videos', []))
            ->filter(fn (array $video): bool => is_readable($this->videoPath($video)));

        return view('documentation.help', compact('videos'));
    }

    public function show(string $video): BinaryFileResponse
    {
        $entry = config('help_videos.'.$video);
        abort_unless(is_array($entry), 404);

        $path = $this->videoPath($entry);
        abort_unless(is_file($path) && is_readable($path), 404);

        return response()->file($path, [
            'Content-Type' => 'video/mp4',
            'Cache-Control' => 'private, no-store',
        ])->setPrivate();
    }

    private function videoPath(array $video): string
    {
        return storage_path('app/help-videos/'.$video['file']);
    }
}
