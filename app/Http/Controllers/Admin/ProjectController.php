<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Project;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    protected $cloudinary;

    public function __construct(CloudinaryService $cloudinary)
    {
        $this->cloudinary = $cloudinary;
    }

    public function index()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'category' => 'required|in:software,hardware',
            'tech_stack' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $imageUrl = $this->cloudinary->upload($request->file('image'), 'projects');

        Project::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5),
            'description' => $request->description,
            'category' => $request->category,
            'tech_stack' => is_array($request->tech_stack) ? $request->tech_stack : explode(',', $request->tech_stack),
            'image_url' => $imageUrl,
            'live_link' => $request->live_link,
            'github_link' => $request->github_link,
        ]);

        return redirect()->route('admin.projects.index')->with('success', 'Proyek berhasil ditambahkan!');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'category' => 'required|in:software,hardware',
            'tech_stack' => 'required',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'tech_stack' => is_array($request->tech_stack) ? $request->tech_stack : explode(',', $request->tech_stack),
            'live_link' => $request->live_link,
            'github_link' => $request->github_link,
        ];

        if ($request->hasFile('image')) {
            $data['image_url'] = $this->cloudinary->upload($request->file('image'), 'projects');
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Proyek berhasil diperbarui!');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Proyek berhasil dihapus!');
    }
}
