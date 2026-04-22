<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Project;
use App\Models\WorkLog;
use App\Models\Skill;
use App\Models\Setting;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        $workLogs = WorkLog::latest()->take(5)->get();
        $skills = Skill::all();
        $settings = Setting::all()->pluck('value', 'key');

        return view('home', compact('projects', 'workLogs', 'skills', 'settings'));
    }
}
