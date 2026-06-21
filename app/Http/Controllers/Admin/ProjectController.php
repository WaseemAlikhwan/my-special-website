<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProjectRequest;
use App\Http\Requests\Admin\UpdateProjectRequest;
use App\Models\Project;
use App\Services\ProjectImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        private readonly ProjectImageStorage $images,
    ) {}

    public function index(): View
    {
        $projects = Project::query()->latest()->paginate(10);

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $attributes = $request->toProjectAttributes(
            $this->images->store($request->file('image')),
        );

        $attributes['gallery'] = $this->uploadGalleryFiles($request);

        Project::query()->create($attributes);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project created.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $attributes = $request->toProjectAttributes(
            $request->hasFile('image')
                ? $this->images->store($request->file('image'))
                : null,
        );

        if ($request->hasFile('image')) {
            $this->images->deleteIfStored($project->image);
        }

        $attributes['gallery'] = $this->mergeGallery($project, $request);

        $project->update($attributes);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->images->deleteIfStored($project->image);
        $this->images->deleteMany($project->gallery ?? []);

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted.');
    }

    /**
     * @return list<string>|null
     */
    private function uploadGalleryFiles(Request $request): ?array
    {
        if (! $request->hasFile('gallery')) {
            return null;
        }

        $paths = $this->images->storeMany($request->file('gallery'));

        return $paths !== [] ? $paths : null;
    }

    /**
     * @return list<string>|null
     */
    private function mergeGallery(Project $project, Request $request): ?array
    {
        $gallery = $project->gallery ?? [];

        foreach ($request->input('remove_gallery', []) as $path) {
            if (! in_array($path, $gallery, true)) {
                continue;
            }

            $this->images->deleteIfStored($path);
            $gallery = array_values(array_filter($gallery, fn (string $item) => $item !== $path));
        }

        if ($request->hasFile('gallery')) {
            $gallery = array_merge($gallery, $this->images->storeMany($request->file('gallery')));
        }

        return $gallery !== [] ? $gallery : null;
    }
}
