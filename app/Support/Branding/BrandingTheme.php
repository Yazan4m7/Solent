<?php

namespace App\Support\Branding;

class BrandingTheme
{
    public function renderStyleTag(BrandingSettings $settings): string
    {
        $lines = [];
        $customColors = !empty($settings->extra['theme_colors_enabled']);
        $variables = $settings->cssVariables();
        if ($customColors) {
            $variables = array_merge($variables, TenantColorScheme::variables([
                'primary_color' => $settings->primaryColor,
                'secondary_color' => $settings->secondaryColor,
                'accent_color' => $settings->accentColor,
                'background_color' => $settings->backgroundColor,
            ]));
        }
        foreach ($variables as $key => $value) {
            // Stored legacy values must never introduce markup or CSS declarations.
            if (!TenantColorScheme::valid($value)) {
                continue;
            }
            $lines[] = "    {$key}: {$value};";
        }

        $css = implode("\n", $lines);

        // Enabled tenant colors take precedence over the shared :root defaults.
        $selector = $customColors ? 'html:root' : ':root';
        return "<style>\n{$selector} {\n{$css}\n}\n</style>";
    }
}
