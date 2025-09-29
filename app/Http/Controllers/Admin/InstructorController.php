<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstructorController extends Controller
{
    public function index()
    {
        $instructors = Instructor::paginate(10);
        return view('admin.instructors.index', compact('instructors'));
    }

    public function create()
    {
        return view('admin.instructors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'bio' => 'required|string',
            'experience_years' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'certifications' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('instructors', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        Instructor::create($validated);

        return redirect()->route('admin.instructors.index')
            ->with('success', '講師を登録しました。');
    }

    public function edit(Instructor $instructor)
    {
        return view('admin.instructors.edit', compact('instructor'));
    }

    public function update(Request $request, Instructor $instructor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'bio' => 'required|string',
            'experience_years' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'certifications' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($request->hasFile('image')) {
            if ($instructor->image) {
                Storage::disk('public')->delete($instructor->image);
            }
            $validated['image'] = $request->file('image')->store('instructors', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        $instructor->update($validated);

        return redirect()->route('admin.instructors.index')
            ->with('success', '講師情報を更新しました。');
    }

    public function destroy(Instructor $instructor)
    {
        if ($instructor->image) {
            Storage::disk('public')->delete($instructor->image);
        }

        $instructor->delete();

        return redirect()->route('admin.instructors.index')
            ->with('success', '講師を削除しました。');
    }
}
