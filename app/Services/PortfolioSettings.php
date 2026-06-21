<?php

namespace App\Services;

use App\Models\Setting;
use App\Support\PortfolioDefaults;

class PortfolioSettings
{
    public function trans(string $key, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        [$group, $field] = explode('.', $key, 2);

        $stored = Setting::getValue($group);

        if (is_array($stored) && isset($stored[$locale][$field])) {
            return (string) $stored[$locale][$field];
        }

        return PortfolioDefaults::trans($key, $locale);
    }

    public function email(): string
    {
        $email = Setting::getValue('email');

        if (is_string($email) && $email !== '') {
            return $email;
        }

        return PortfolioDefaults::email();
    }

    /**
     * @return array<string, string>
     */
    public function professional(): array
    {
        return $this->linksForPlatforms(config('portfolio.professional_platforms', []));
    }

    /**
     * @return array<string, string>
     */
    public function social(): array
    {
        return $this->linksForPlatforms(config('portfolio.social_platforms', []));
    }

    /**
     * @return array<string, string>
     */
    public function allLinks(): array
    {
        return array_merge($this->professional(), $this->social());
    }

    public function direction(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'ar' ? 'rtl' : 'ltr';
    }

    /**
     * @return array<string, array<string, array<string, string>>|string>
     */
    public function all(): array
    {
        $data = [
            'email' => $this->email(),
            'social' => $this->socialLinksForAdmin(),
        ];

        foreach (PortfolioDefaults::localizedGroups() as $group) {
            $stored = Setting::getValue($group);
            $data[$group] = is_array($stored) && $stored !== []
                ? $stored
                : PortfolioDefaults::group($group);
        }

        return $data;
    }

    /**
     * @return array<string, string>
     */
    public function socialLinksForAdmin(): array
    {
        $stored = Setting::getValue('social');
        $defaults = PortfolioDefaults::social();
        $links = [];

        foreach (array_keys(config('portfolio.link_platforms', [])) as $platform) {
            $links[$platform] = is_array($stored) && ! empty($stored[$platform])
                ? $stored[$platform]
                : ($defaults[$platform] ?? '');
        }

        return $links;
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function sync(array $validated): void
    {
        Setting::setValue('email', $validated['email']);

        if (isset($validated['social'])) {
            Setting::setValue('social', $validated['social']);
        }

        foreach (PortfolioDefaults::localizedGroups() as $group) {
            if (isset($validated[$group])) {
                Setting::setValue($group, $validated[$group]);
            }
        }
    }

    /**
     * @param  list<string>  $platforms
     * @return array<string, string>
     */
    private function linksForPlatforms(array $platforms): array
    {
        $all = $this->resolvedLinks();
        $links = [];

        foreach ($platforms as $platform) {
            if (! empty($all[$platform])) {
                $links[$platform] = $all[$platform];
            }
        }

        return $links;
    }

    /**
     * @return array<string, string>
     */
    private function resolvedLinks(): array
    {
        $stored = Setting::getValue('social');
        $defaults = PortfolioDefaults::social();
        $links = [];

        foreach (array_keys(config('portfolio.link_platforms', [])) as $platform) {
            $url = is_array($stored) ? ($stored[$platform] ?? '') : '';
            $links[$platform] = $url !== '' ? $url : ($defaults[$platform] ?? '');
        }

        return array_filter($links);
    }
}
