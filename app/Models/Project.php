<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'image', 'gallery', 'project_url', 'tags'])]
class Project extends Model
{
    /** @use HasFactory<\Database\Factories\ProjectFactory> */
    use HasFactory, HasTranslations;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'title' => 'array',
            'description' => 'array',
            'gallery' => 'array',
        ];
    }

    /**
     * @return list<string>
     */
    public function getTagsListAttribute(): array
    {
        if (blank($this->tags)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->tags))));
    }

    /**
     * Cover + extra gallery images for the lightbox.
     *
     * @return list<string>
     */
    public function getGalleryImagesAttribute(): array
    {
        $images = array_filter(array_merge(
            [$this->image],
            $this->gallery ?? [],
        ));

        return array_values(array_unique($images));
    }

    public function hasGallery(): bool
    {
        return $this->gallery_images !== [];
    }

    public function hasLivePreview(): bool
    {
        return filled($this->project_url);
    }

    public function hasPreviewActions(): bool
    {
        return $this->hasGallery() || $this->hasLivePreview();
    }
}
