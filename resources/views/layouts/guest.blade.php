<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', '婚活教習所') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'japanese': ['Noto Sans JP', 'sans-serif']
                    },
                    colors: {
                        'konkatsu': {
                            'primary': '#2563eb',
                            'secondary': '#ec4899',
                            'accent': '#10b981',
                            'warm': '#f59e0b'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="font-japanese text-gray-900 antialiased bg-gradient-to-br from-blue-50 via-white to-pink-50 min-h-screen">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
        <div class="mb-6">
            <a href="/" class="text-4xl font-bold text-konkatsu-primary hover:text-blue-700 transition-colors">
                <i class="fas fa-graduation-cap mr-2"></i>
                婚活教習所
            </a>
        </div>

        <div class="w-full sm:max-w-md bg-white shadow-xl overflow-hidden sm:rounded-2xl border border-gray-100">
            {{ $slot }}
        </div>
        
        <div class="text-center mt-6">
            <a href="/" class="text-gray-600 hover:text-gray-800 transition-colors text-sm">
                <i class="fas fa-arrow-left mr-2"></i>ホームページに戻る
            </a>
        </div>
    </div>
</body>
</html>
