<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::orderBy('category')->get();
        return view('admin.skills.index', compact('skills'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:Software,Mechanical,Electronics',
            'proficiency_level' => 'required|integer|min:1|max:100',
        ]);

        Skill::create($request->all());

        return back()->with('success', 'Keahlian berhasil ditambahkan!');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();
        return back()->with('success', 'Keahlian berhasil dihapus!');
    }
}
