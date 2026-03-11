<?php
declare(strict_types=1);

const DEFAULT_THEME = 'ocean';

function available_themes(): array
{
    return [
        'ocean' => ['label_key' => 'theme_ocean'],
        'emerald' => ['label_key' => 'theme_emerald'],
        'sunset' => ['label_key' => 'theme_sunset'],
    ];
}

function is_valid_theme(string $candidate): bool
{
    return isset(available_themes()[$candidate]);
}

function configured_default_theme(): string
{
    $configured = strtolower(trim(get_setting('default_theme', DEFAULT_THEME)));
    return is_valid_theme($configured) ? $configured : DEFAULT_THEME;
}

function theme(): string
{
    return configured_default_theme();
}
