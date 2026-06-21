<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $locales = config('portfolio.supported_locales', ['ar', 'en']);
        $schema = config('portfolio.settings_groups', []);

        $rules = [
            'email' => ['required', 'email', 'max:255'],
        ];

        foreach (array_keys(config('portfolio.link_platforms', [])) as $platform) {
            $rules["social.{$platform}"] = ['nullable', 'url', 'max:500'];
        }

        foreach ($schema as $group => $fields) {
            foreach ($locales as $locale) {
                foreach (array_keys($fields) as $field) {
                    $rules["{$group}.{$locale}.{$field}"] = ['required', 'string'];
                }
            }
        }

        return $rules;
    }
}
