<x-guest-layout>
    <div class="p-8">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800">会員登録</h2>
            <p class="text-sm text-gray-600 mt-2">無料アカウントを作成して婚活力診断を始めましょう</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    お名前 <span class="text-red-500">*</span>
                </label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-konkatsu-primary focus:border-transparent @error('name') border-red-500 @enderror"
                       placeholder="山田 太郎">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    メールアドレス <span class="text-red-500">*</span>
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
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
                       placeholder="8文字以上のパスワード">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    パスワード確認 <span class="text-red-500">*</span>
                </label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-konkatsu-primary focus:border-transparent"
                       placeholder="パスワードを再入力">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <button type="submit" 
                    class="w-full bg-konkatsu-secondary text-white py-3 rounded-lg hover:bg-pink-700 transition-colors font-medium">
                <i class="fas fa-user-plus mr-2"></i>会員登録
            </button>
        </form>

        <!-- ログインリンク -->
        <div class="mt-8 pt-6 border-t border-gray-200 text-center">
            <p class="text-sm text-gray-600">
                既にアカウントをお持ちの方は
                <a href="{{ route('login') }}" class="text-konkatsu-primary hover:underline font-medium ml-1">
                    こちらからログイン
                </a>
            </p>
        </div>
    </div>
</x-guest-layout>
