<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * 会員一覧表示
     */
    public function index(Request $request)
    {
        $query = User::query()->with(['bookings']);

        // 検索フィルター
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // ステータスフィルター
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // ページネーション
        $users = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * 会員詳細表示
     */
    public function show(User $user)
    {
        $user->load([
            'bookings.seminar',
            'bookings.schedule.venue',
            'bookings.reviews'
        ]);

        // スコア履歴の取得
        $scoreHistory = $user->scores()->orderBy('evaluated_at', 'desc')->take(3)->get()->map(function($score) {
            return [
                'date' => $score->evaluated_at->format('Y-m-d'),
                'communication' => $score->communication,
                'grooming' => $score->grooming,
                'manner' => $score->manner,
                'conversation' => $score->conversation,
                'consideration' => $score->consideration,
                'proactivity' => $score->proactivity,
            ];
        });

        // ユーザーのレビュー取得（booking経由）
        $userReviews = Review::whereHas('booking', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->get();

        $stats = [
            'total_bookings' => $user->bookings->count(),
            'completed_bookings' => $user->bookings->where('status', 'completed')->count(),
            'total_reviews' => $userReviews->count(),
            'average_rating' => $userReviews->avg('rating') ?: 0,
            'last_login' => $user->last_login_at,
        ];

        return view('admin.users.show', compact('user', 'scoreHistory', 'stats'));
    }

    /**
     * 会員編集フォーム
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * 会員情報更新
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'is_active' => 'boolean',
            'is_admin' => 'boolean',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', '会員情報を更新しました。');
    }

    /**
     * 会員のスコア管理
     */
    public function scores(User $user)
    {
        // 最新スコアを取得
        $latestScore = $user->scores()->first();
        $currentScores = $latestScore ? $latestScore->getScoresArray() : [
            'communication' => 50,
            'grooming' => 50,
            'manner' => 50,
            'conversation' => 50,
            'consideration' => 50,
            'proactivity' => 50
        ];

        // スコア履歴を取得
        $scoreHistory = $user->scores()->orderBy('evaluated_at', 'desc')->get()->map(function($score) {
            return [
                'date' => $score->evaluated_at->format('Y-m-d'),
                'communication' => $score->communication,
                'grooming' => $score->grooming,
                'manner' => $score->manner,
                'conversation' => $score->conversation,
                'consideration' => $score->consideration,
                'proactivity' => $score->proactivity,
                'total_score' => $score->total_score,
                'note' => $score->note,
            ];
        });

        return view('admin.users.scores', compact('user', 'currentScores', 'scoreHistory'));
    }

    /**
     * スコア更新
     */
    public function updateScores(Request $request, User $user)
    {
        $validated = $request->validate([
            'communication' => 'required|numeric|min:0|max:100',
            'grooming' => 'required|numeric|min:0|max:100',
            'manner' => 'required|numeric|min:0|max:100',
            'conversation' => 'required|numeric|min:0|max:100',
            'consideration' => 'required|numeric|min:0|max:100',
            'proactivity' => 'required|numeric|min:0|max:100',
            'note' => 'nullable|string|max:1000',
        ]);

        // UserScore モデルに保存
        \App\Models\UserScore::create([
            'user_id' => $user->id,
            'communication' => $validated['communication'],
            'grooming' => $validated['grooming'],
            'manner' => $validated['manner'],
            'conversation' => $validated['conversation'],
            'consideration' => $validated['consideration'],
            'proactivity' => $validated['proactivity'],
            'note' => $validated['note'] ?? null,
            'evaluated_by' => Auth::id(),
            'evaluated_at' => now(),
        ]);

        return redirect()
            ->route('admin.users.scores', $user)
            ->with('success', 'スコアを更新しました。');
    }

    /**
     * 会員アクティブ状態切り替え
     */
    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'アクティブ' : '非アクティブ';
        return redirect()->back()->with('success', "会員を{$status}に設定しました。");
    }
}