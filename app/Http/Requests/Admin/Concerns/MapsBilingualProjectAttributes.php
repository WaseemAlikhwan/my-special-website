<?php

namespace App\Http\Requests\Admin\Concerns;

trait MapsBilingualProjectAttributes
{
    /**
     * @return array<string, mixed>
     */
    protected function bilingualProjectAttributes(?string $imagePath = null): array
    {
        $attributes = [
            'title' => [
                'ar' => $this->string('title_ar')->value(),
                'en' => $this->string('title_en')->value(),
            ],
            'description' => [
                'ar' => $this->string('description_ar')->value(),
                'en' => $this->string('description_en')->value(),
            ],
            'project_url' => $this->input('project_url'),
            'tags' => $this->input('tags'),
        ];

        if ($imagePath !== null) {
            $attributes['image'] = $imagePath;
        }

        return $attributes;
    }
}
