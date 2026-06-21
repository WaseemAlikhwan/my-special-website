<?php

namespace App\Support;

class PortfolioDefaults
{
    /** @var array<string, mixed>|null */
    private static ?array $data = null;

    /**
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        return self::$data ??= require database_path('data/portfolio_defaults.php');
    }

    public static function email(): string
    {
        return (string) (self::all()['email'] ?? '');
    }

    /**
     * @return array<string, string>
     */
    public static function social(): array
    {
        $value = self::all()['social'] ?? [];

        return is_array($value) ? $value : [];
    }

    /**
     * @return array<string, array<string, string>>
     */
    public static function group(string $group): array
    {
        $value = self::all()[$group] ?? [];

        return is_array($value) ? $value : [];
    }

    public static function trans(string $key, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        [$group, $field] = explode('.', $key, 2);
        $fallback = config('app.fallback_locale', 'en');

        $groupData = self::group($group);

        return (string) (
            $groupData[$locale][$field]
            ?? $groupData[$fallback][$field]
            ?? ''
        );
    }

    /**
     * @return list<string>
     */
    public static function localizedGroups(): array
    {
        return array_keys(config('portfolio.settings_groups', []));
    }
}
