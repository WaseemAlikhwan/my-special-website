<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProjectImageStorage
{
    public function store(UploadedFile $file): string
    {
        $path = $file->store('projects', 'public');

        return 'storage/'.$path;
    }

    /**
     * @param  list<UploadedFile>  $files
     * @return list<string>
     */
    public function storeMany(array $files): array
    {
        return array_map(fn (UploadedFile $file) => $this->store($file), $files);
    }

    public function deleteIfStored(string $imagePath): void
    {
        if (! str_starts_with($imagePath, 'storage/')) {
            return;
        }

        $relativePath = str_replace('storage/', '', $imagePath);
        Storage::disk('public')->delete($relativePath);
    }

    /**
     * @param  list<string>  $imagePaths
     */
    public function deleteMany(array $imagePaths): void
    {
        foreach ($imagePaths as $path) {
            $this->deleteIfStored($path);
        }
    }
}
