<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', '婚活教習所')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'konkatsu': {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                            'primary': '#1e40af',
                            'secondary': '#ec4899',
                            'accent': '#1e3a8a',
                            'light': '#dbeafe',
                            'dark': '#1e293b',
                        }
                    },
                    fontFamily: {
                        'japanese': ['Noto Sans JP', 'sans-serif']
                    }
                }
            }
        }
    </script>
    
    @stack('styles')
    
    <style>
        body {
            font-family: 'Noto Sans JP', sans-serif;
        }
        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 300ms;
        }
    </style>
</head>
<body class="font-japanese bg-gray-50 antialiased min-h-screen">
    
    @include('partials.header')
    
    <main class="@yield('main-class', '')">
        @yield('content')
    </main>
    
    @include('partials.footer')
    
    @stack('scripts')
    
</body>
</html>