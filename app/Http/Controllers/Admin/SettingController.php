<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Services\PortfolioSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(PortfolioSettings $settings): View
    {
        return view('admin.settings.edit', [
            'settings' => $settings->all(),
            'schema' => config('portfolio.settings_groups', []),
            'professionalPlatforms' => $this->platformLabels(config('portfolio.professional_platforms', [])),
            'socialPlatforms' => $this->platformLabels(config('portfolio.social_platforms', [])),
            'locales' => config('portfolio.supported_locales', ['ar', 'en']),
            'localeLabels' => config('portfolio.locale_labels', []),
        ]);
    }

    /**
     * @param  list<string>  $keys
     * @return array<string, string>
     */
    private function platformLabels(array $keys): array
    {
        $all = config('portfolio.link_platforms', []);
        $labels = [];

        foreach ($keys as $key) {
            if (isset($all[$key])) {
                $labels[$key] = $all[$key];
            }
        }

        return $labels;
    }

    public function update(UpdateSettingsRequest $request, PortfolioSettings $settings): RedirectResponse
    {
        $settings->sync($request->validated());

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Settings saved.');
    }
}
