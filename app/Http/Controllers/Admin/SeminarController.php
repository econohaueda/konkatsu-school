<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SeminarController extends Controller
{
    /**
     * 画像のみ削除
     */
    public function removeImage(Seminar $seminar): RedirectResponse
    {
        if ($seminar->image_url) {
            Storage::disk('public')->delete($seminar->image_url);
            $seminar->image_url = null;
            $seminar->save();
        }
        // 編集画面にリダイレクト
        return redirect()->route('admin.seminars.edit', $seminar)->with('success', '画像を削除しました。');
    }
    public function index(): View
    {
        $seminars = Seminar::withCount(['schedules', 'reviews'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $breadcrumb = [
            ['title' => '講座管理']
        ];

        return view('admin.seminars.index', compact('seminars', 'breadcrumb'));
    }

    public function create(): View
    {
        $breadcrumb = [
            ['title' => '講座管理', 'url' => route('admin.seminars.index')],
            ['title' => '新規作成']
        ];

        return view('admin.seminars.create', compact('breadcrumb'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'overview' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:30|max:480',
            'max_participants' => 'required|integer|min:1|max:100',
            'price' => 'required|numeric|min:0',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'image_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_active'] = $request->has('is_active');

        Seminar::create($validated);

        return redirect()->route('admin.seminars.index')
            ->with('success', '講座を作成しました。');
    }

    public function show(Seminar $seminar): View
    {
        $seminar->load('schedules');
        $breadcrumb = [
            ['title' => '講座管理', 'url' => route('admin.seminars.index')],
            ['title' => $seminar->title]
        ];
        return view('admin.seminars.show', compact('seminar', 'breadcrumb'));
    }

    public function edit(Seminar $seminar): View
    {
        $breadcrumb = [
            ['title' => '講座管理', 'url' => route('admin.seminars.index')],
            ['title' => $seminar->title, 'url' => route('admin.seminars.show', $seminar)],
            ['title' => '編集']
        ];

        return view('admin.seminars.edit', compact('seminar', 'breadcrumb'));
    }

    public function update(Request $request, Seminar $seminar): RedirectResponse
    {
        // 画像削除リクエストがあれば削除
        if ($request->input('remove_image') === '1' && $seminar->image_url) {
            Storage::disk('public')->delete($seminar->image_url);
            $seminar->image_url = null;
            $seminar->save();
        }
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'overview' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:30|max:480',
            'max_participants' => 'required|integer|min:1|max:100',
            'price' => 'required|numeric|min:0',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'is_active' => 'boolean',
        ]);

        if ($validated['title'] !== $seminar->title) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        $validated['is_active'] = $request->has('is_active');

        // 画像アップロード処理
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('seminars', 'public');
            $validated['image_url'] = $imagePath;
        }

        $seminar->update($validated);

        return redirect()->route('admin.seminars.index')
            ->with('success', '講座を更新しました。');
    }
    }

    public function destroy(Seminar $seminar): RedirectResponse
    {
        // スケジュールが存在する場合は削除を拒否
        if ($seminar->schedules()->count() > 0) {
            return redirect()->route('admin.seminars.index')
                ->with('error', 'スケジュールが存在する講座は削除できません。');
        }

        $seminar->delete();

        return redirect()->route('admin.seminars.index')
            ->with('success', '講座を削除しました。');
    }
}
