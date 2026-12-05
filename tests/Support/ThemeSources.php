<?php

namespace Tests\Support;

/** Read markup together with its migrated CSS for existing source-contract tests. */
final class ThemeSources
{
    public static function currentPath(string $path): string
    {
        $relative = str_replace('\\', '/', substr($path, strlen(base_path()) + 1));
        foreach (json_decode(file_get_contents(base_path('docs/solent-theme-sources.json')), true) as $entry) {
            if ($entry['source'] === $relative && !empty($entry['retired'])) {
                return resource_path('css/solent/' . $entry['module'] . '.css');
            }
        }
        return $path;
    }

    public static function read(string $path): string
    {
        $relative = str_replace('\\', '/', substr($path, strlen(base_path()) + 1));
        $manifestPath = base_path('docs/solent-theme-sources.json');
        $manifest = json_decode(file_get_contents($manifestPath), true);
        $source = is_file($path) ? file_get_contents($path) : '';
        if (collect($manifest)->contains(fn ($entry) => $entry['source'] === $relative && !empty($entry['retired']))) {
            $source = '';
        }
        foreach ($manifest as $entry) {
            if ($entry['source'] !== $relative || empty($entry['module'])) {
                continue;
            }
            $css = file_get_contents(resource_path('css/solent/' . $entry['module'] . '.css'));
            $marker = '/* ' . ($entry['sharedSource'] ?? $relative) . ' */';
            if (!preg_match_all('/' . preg_quote($marker, '/') . '(.*?)(?=^\/\* (?:app\/|resources\/|public\/).*? \*\/|\z)/sm', $css, $blocks)) {
                continue;
            }
            $css = implode("\n", $blocks[1]);
            // Source assertions still refer to the original local selectors.
            $css = preg_replace('/body\[data-theme-screens~="[^"]+"\](?=\.)/', 'body', $css);
            $css = preg_replace('/body\[data-theme-screens~="[^"]+"\] ?/', '', $css);
            $source .= "\n" . $css;
        }
        return $source;
    }
}
