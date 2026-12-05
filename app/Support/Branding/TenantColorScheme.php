<?php

namespace App\Support\Branding;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class TenantColorScheme
{
    public const DEFAULTS = [
        'primary_color' => '#696355',
        'secondary_color' => '#52616a',
        'accent_color' => '#696355',
        'background_color' => '#edeeeb',
    ];

    public static function rules(): array
    {
        $rules = ['enabled' => ['required', 'boolean']];
        foreach (self::DEFAULTS as $field => $default) {
            $rules[$field] = ['required', 'string', 'regex:/\A#[0-9a-fA-F]{6}\z/'];
        }
        return $rules;
    }

    public function read(string $connection, string $key): array
    {
        $row = DB::connection($connection)->table('brand_settings')->where('tenant', $key)->first();
        $extra = $row ? (json_decode($row->extra ?? '{}', true) ?: []) : [];
        $colors = self::DEFAULTS;
        if (array_key_exists('theme_colors_enabled', $extra)) {
            foreach ($colors as $field => $default) {
                $colors[$field] = self::valid($row->$field ?? null) ? $row->$field : $default;
            }
        }
        return ['enabled' => (bool) ($extra['theme_colors_enabled'] ?? false), 'colors' => $colors];
    }

    public function save(string $connection, string $key, string $name, array $data): void
    {
        $columns = Schema::connection($connection)->getColumnListing('brand_settings');
        if (array_diff(array_merge(array_keys(self::DEFAULTS), ['tenant', 'extra']), $columns)) {
            throw new RuntimeException('This tenant does not support color settings yet.');
        }
        DB::connection($connection)->transaction(function () use ($connection, $key, $name, $data, $columns) {
            $table = DB::connection($connection)->table('brand_settings');
            $row = (clone $table)->where('tenant', $key)->lockForUpdate()->first();
            $extra = $row ? (json_decode($row->extra ?? '{}', true) ?: []) : [];
            $extra['theme_colors_enabled'] = (bool) $data['enabled'];
            $values = ['extra' => json_encode($extra, JSON_UNESCAPED_SLASHES), 'updated_at' => now()];
            foreach (self::DEFAULTS as $field => $default) {
                $values[$field] = strtolower($data[$field]);
            }
            if (!$row) {
                $values['name'] = $name;
                $values['created_at'] = now();
            }
            $table->updateOrInsert(['tenant' => $key], array_intersect_key($values, array_flip($columns)));
        });
        Cache::forget('branding:' . $key);
    }

    public static function valid($color): bool
    {
        return is_string($color) && preg_match('/\A#[0-9a-fA-F]{6}\z/', $color) === 1;
    }

    public static function variables(array $colors): array
    {
        $colors = array_replace(self::DEFAULTS, array_filter($colors, [self::class, 'valid']));
        $primary = $colors['primary_color'];
        $secondary = $colors['secondary_color'];
        $accent = $colors['accent_color'];
        return [
            '--accent' => $primary,
            '--accent-detail' => $primary,
            '--accent-hover' => self::mix($primary, '#000000', .2),
            '--accent-lt' => self::mix($accent, '#ffffff', .65),
            '--accent-bg' => self::mix($accent, '#ffffff', .9),
            '--accent-ring' => self::mix($accent, '#ffffff', .75),
            '--primary-button-start' => $primary,
            '--primary-button-hover-end' => self::mix($primary, '#000000', .3),
            '--case-modal-header-bg' => self::mix($primary, '#000000', .55),
            '--control-border' => self::mix($secondary, '#ffffff', .55),
            '--control-focus' => $accent,
            '--control-inset-shadow' => self::mix($secondary, '#ffffff', .9),
            '--table-heading-bg' => self::mix($secondary, '#ffffff', .75),
            '--table-heading-border' => self::mix($secondary, '#ffffff', .6),
            '--text-2' => $secondary,
            '--sidebar-link' => $secondary,
            '--sidebar-label' => self::mix($secondary, '#000000', .25),
            '--sidebar-border' => self::mix($secondary, '#ffffff', .78),
            '--chart-axis' => self::mix($secondary, '#ffffff', .45),
            '--surface-subtle' => self::mix($secondary, '#ffffff', .95),
            '--sidebar-hover' => self::mix($secondary, '#ffffff', .9),
            '--surface-raised' => $colors['background_color'],
            '--brand-primary' => $primary,
            '--brand-secondary' => $secondary,
            '--brand-accent' => $accent,
            '--brand-background' => $colors['background_color'],
        ];
    }

    private static function mix(string $color, string $target, float $amount): string
    {
        $rgb = [];
        foreach ([1, 3, 5] as $offset) {
            $rgb[] = (int) round(hexdec(substr($color, $offset, 2)) * (1 - $amount)
                + hexdec(substr($target, $offset, 2)) * $amount);
        }
        return sprintf('#%02x%02x%02x', ...$rgb);
    }
}
