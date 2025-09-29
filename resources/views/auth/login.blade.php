<x-guest-layout>
    <div class="p-8">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800">ログイン</h2>
            <p class="text-sm text-gray-600 mt-2">アカウントにサインインしてマイページにアクセス</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    メールアドレス <span class="text-red-500">*</span>
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-konkatsu-primary focus:border-transparent @error('email') border-red-500 @enderror"
                       placeholder="your-email@example.com">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    パスワード <span class="text-red-500">*</span>
                </label>
                <input id="password" type="password" name="password" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-konkatsu-primary focus:border-transparent @error('password') border-red-500 @enderror"
                       placeholder="パスワードを入力">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-konkatsu-primary focus:ring-konkatsu-primary" name="remember">
                    <span class="ml-2 text-sm text-gray-600">ログイン状態を保持</span>
                </label>
                
                @if (Route::has('password.request'))
                    <a class="text-sm text-konkatsu-primary hover:underline" href="{{ route('password.request') }}">
                        パスワードを忘れた方
                    </a>
                @endif
            </div>

            <button type="submit" 
                    class="w-full bg-konkatsu-primary text-white py-3 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                <i class="fas fa-sign-in-alt mr-2"></i>ログイン
            </button>
        </form>

        <!-- 登録リンク -->
        <div class="mt-8 pt-6 border-t border-gray-200 text-center">
            <p class="text-sm text-gray-600">
                アカウントをお持ちでない方は
                <a href="{{ route('register') }}" class="text-konkatsu-primary hover:underline font-medium ml-1">
                    こちらから会員登録
                </a>
            </p>
        </div>
    </div>
</x-guest-layout>
