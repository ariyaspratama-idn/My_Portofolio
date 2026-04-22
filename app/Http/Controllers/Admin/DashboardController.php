<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Project;
use App\Models\WorkLog;
use App\Models\Skill;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects' => Project::count(),
            'work_logs' => WorkLog::count(),
            'skills' => Skill::count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }
}
