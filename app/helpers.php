<?php

use App\Services\PortfolioSettings;

if (! function_exists('portfolio')) {
    function portfolio(string $key, ?string $locale = null): string
    {
        return app(PortfolioSettings::class)->trans($key, $locale);
    }
}

if (! function_exists('portfolio_email')) {
    function portfolio_email(): string
    {
        return app(PortfolioSettings::class)->email();
    }
}

if (! function_exists('portfolio_direction')) {
    function portfolio_direction(?string $locale = null): string
    {
        return app(PortfolioSettings::class)->direction($locale);
    }
}

if (! function_exists('portfolio_professional')) {
    /** @return array<string, string> */
    function portfolio_professional(): array
    {
        return app(PortfolioSettings::class)->professional();
    }
}

if (! function_exists('portfolio_social')) {
    /** @return array<string, string> */
    function portfolio_social(): array
    {
        return app(PortfolioSettings::class)->social();
    }
}

if (! function_exists('portfolio_links')) {
    /** @return array<string, string> */
    function portfolio_links(): array
    {
        return app(PortfolioSettings::class)->allLinks();
    }
}
