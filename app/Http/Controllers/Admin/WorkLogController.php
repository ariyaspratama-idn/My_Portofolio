<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\WorkLog;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;

class WorkLogController extends Controller
{
    protected $cloudinary;

    public function __construct(CloudinaryService $cloudinary)
    {
        $this->cloudinary = $cloudinary;
    }

    public function index()
    {
        $logs = WorkLog::latest()->get();
        return view('admin.work-logs.index', compact('logs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $imageUrl = $this->cloudinary->upload($request->file('image'), 'work_logs');
        }

        WorkLog::create([
            'content' => $request->content,
            'image_url' => $imageUrl,
        ]);

        return back()->with('success', 'Log aktivitas berhasil diposting!');
    }

    public function destroy(WorkLog $workLog)
    {
        $workLog->delete();
        return back()->with('success', 'Log berhasil dihapus!');
    }
}
