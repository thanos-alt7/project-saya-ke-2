<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::latest()->get();

        return view('skills.index', compact('skills'));
    }

    public function create()
    {
        return view('skills.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:skills,name',
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;

        while (Skill::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        Skill::create([
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        Cache::forget('portfolio.skills');

        return redirect()
            ->route('post.skills.index')
            ->with('success', 'Skill berhasil ditambahkan.');
    }

    public function edit(Skill $skill)
    {
        return view('skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:skills,name,' . $skill->id,
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;

        while (
            Skill::where('slug', $slug)
            ->where('id', '!=', $skill->id)
            ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $skill->update([
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        Cache::forget('portfolio.skills');

        return redirect()
            ->route('post.skills.index')
            ->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroy(Skill $skill)
    {
        // Hapus hubungan Skill dengan Project
        $skill->projects()->detach();

        // Hapus Skill
        $skill->delete();

        // Bersihkan cache Skill
        Cache::forget('portfolio.skills');

        return redirect()
            ->route('post.skills.index')
            ->with('success', 'Skill berhasil dihapus.');
    }
}
