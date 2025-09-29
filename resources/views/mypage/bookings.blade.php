@extends('layouts.mypage')

@section('title', '予約履歴')
@section('page-title', '予約履歴')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-4">予約履歴</h1>
            <p class="text-gray-600 mb-6">過去の予約とセミナー受講履歴を確認できます。</p>
            
            <!-- プレースホルダーコンテンツ -->
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                <i class="fas fa-calendar-check text-4xl text-gray-400 mb-4"></i>
                <p class="text-gray-500">予約履歴データは準備中です</p>
            </div>
        </div>
    </div>
@endsection