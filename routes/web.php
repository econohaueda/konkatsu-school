<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SeminarController;
use App\Http\Controllers\MypageController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\Admin\InstructorController as AdminInstructorController;
use App\Http\Controllers\Admin\SeminarController as AdminSeminarController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// セミナー・イベント（ログイン不要で詳細まで閲覧可能）
Route::get('/seminars', [SeminarController::class, 'index'])->name('seminars.index');
Route::get('/seminars/{seminar}', [SeminarController::class, 'show'])->name('seminars.show');

// 講師紹介（ログイン不要で閲覧可能）
Route::get('/instructors', [\App\Http\Controllers\InstructorController::class, 'index'])->name('instructors.index');
Route::get('/instructors/{instructor}', [\App\Http\Controllers\InstructorController::class, 'show'])->name('instructors.show');

// 卒業生の声（ログイン不要で閲覧可能）
Route::get('/testimonials', [\App\Http\Controllers\TestimonialController::class, 'index'])->name('testimonials.index');

// 当サイトについて（ログイン不要で閲覧可能）
Route::get('/about', [\App\Http\Controllers\AboutController::class, 'index'])->name('about.index');

// 予約にはログインが必要
Route::middleware('auth')->group(function () {
    Route::post('/seminars/{seminar}/book', [SeminarController::class, 'book'])->name('seminars.book');
    
    // マイページ機能
    Route::get('/mypage', [MypageController::class, 'index'])->name('mypage');
    Route::get('/mypage/scores', [MypageController::class, 'scores'])->name('mypage.scores');
    Route::get('/mypage/bookings', [MypageController::class, 'bookings'])->name('mypage.bookings');
    Route::get('/mypage/reports', [MypageController::class, 'reports'])->name('mypage.reports');
    
    // 評価システム
    Route::get('/evaluation/start', [EvaluationController::class, 'start'])->name('evaluation.start');
    Route::post('/evaluation/submit', [EvaluationController::class, 'submit'])->name('evaluation.submit');
    Route::get('/evaluation/results', [EvaluationController::class, 'results'])->name('evaluation.results');
});

// 管理画面（要認証 & 管理者権限）
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('instructors', AdminInstructorController::class);
    Route::delete('seminars/{seminar}/remove-image', [AdminSeminarController::class, 'removeImage'])->name('seminars.removeImage');
    Route::resource('seminars', AdminSeminarController::class);
    Route::resource('reviews', AdminReviewController::class);
    Route::resource('schedules', \App\Http\Controllers\Admin\ScheduleController::class);
    Route::resource('bookings', \App\Http\Controllers\Admin\BookingController::class);
    
    // 会員管理
    Route::resource('users', AdminUserController::class)->except(['create', 'store']);
    Route::get('users/{user}/scores', [AdminUserController::class, 'scores'])->name('users.scores');
    Route::post('users/{user}/scores', [AdminUserController::class, 'updateScores'])->name('users.update-scores');
    Route::patch('users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle-active');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
