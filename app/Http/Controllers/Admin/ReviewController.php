<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\User;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $reviews = Review::with(['booking.user', 'seminar'])
            ->latest()
            ->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $bookings = \App\Models\Booking::with('user')->get();
        $seminars = Seminar::where('is_active', true)->orderBy('title')->get();
        
        return view('admin.reviews.create', compact('bookings', 'seminars'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'seminar_id' => 'required|exists:seminars,id',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string|max:1000',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_published'] = $request->has('is_published');

        Review::create($validated);

        return redirect()->route('admin.reviews.index')
            ->with('success', '卒業生の声を作成しました。');
    }

    /**
     * Display the specified resource.
     */
    public function show(Review $review): View
    {
        $review->load(['user', 'seminar']);
        
        return view('admin.reviews.show', compact('review'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Review $review): View
    {
        $bookings = \App\Models\Booking::with('user')->get();
        $seminars = Seminar::where('is_active', true)->orderBy('title')->get();
        
        return view('admin.reviews.edit', compact('review', 'bookings', 'seminars'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Review $review): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'seminar_id' => 'required|exists:seminars,id',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string|max:1000',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_published'] = $request->has('is_published');

        $review->update($validated);

        return redirect()->route('admin.reviews.index')
            ->with('success', '卒業生の声を更新しました。');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')
            ->with('success', '卒業生の声を削除しました。');
    }
}
