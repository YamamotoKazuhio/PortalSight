<x-app-layout>
    @section('title', 'パスワード変更')
    <style>
        nav .max-w-7xl > div > div:first-child {
            display: none !important;
        }
        nav .max-w-7xl > div {
            justify-content: flex-end !important;
        }
    </style>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                パスワード変更
            </h2>
            <!-- ポータルサイトに戻るボタン -->
            <a href="http://18.182.179.224/dashboard" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150" style="text-decoration: none;">
                ポータルサイトに戻る
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 max-w-xl mx-auto">
                
                @if (session('status') === 'password-updated')
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded text-sm">
                        パスワードを更新しました。
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.password.update') }}">
                    @csrf
                    @method('PUT')

                    <!-- 部署名（表示のみ・変更不可） -->
                    <div class="mb-4">
                        <label class="block font-semibold text-sm text-gray-700 mb-1">部署名</label>
                        <!-- ※データベースのカラム名（例: department, division 等）に合わせて変更してください -->
                        <input type="text" value="{{ $user->department ?? '未設定' }}" disabled 
                            class="w-full rounded-md border-gray-300 bg-gray-100 text-gray-500 shadow-sm text-sm cursor-not-allowed">
                    </div>

                    <!-- ロール / 権限（表示のみ・変更不可） -->
                    <div class="mb-4">
                        <label class="block font-semibold text-sm text-gray-700 mb-1">ロール</label>
                        <!-- ※データベースのカラム名やリレーション（例: $user->role, $user->role_name 等）に合わせて変更してください -->
                        <input type="text" value="{{ $user->role ?? '一般' }}" disabled 
                            class="w-full rounded-md border-gray-300 bg-gray-100 text-gray-500 shadow-sm text-sm cursor-not-allowed">
                    </div>

                    <!-- ユーザー名（表示のみ・変更不可） -->
                    <div class="mb-4">
                        <label class="block font-semibold text-sm text-gray-700 mb-1">ユーザー名</label>
                        <input type="text" value="{{ $user->name }}" disabled 
                            class="w-full rounded-md border-gray-300 bg-gray-100 text-gray-500 shadow-sm text-sm cursor-not-allowed">
                    </div>

                    <!-- 氏名（表示のみ・変更不可） -->
                    <div class="mb-4">
                        <label class="block font-semibold text-sm text-gray-700 mb-1">氏名</label>
                        <!-- ※フルネームのカラム名（例: full_name や real_name 等）に合わせて変更してください -->
                        <input type="text" value="{{ $user->full_name ?? $user->name }}" disabled 
                            class="w-full rounded-md border-gray-300 bg-gray-100 text-gray-500 shadow-sm text-sm cursor-not-allowed">
                    </div>

                    <!-- メールアドレス（表示のみ・変更不可） -->
                    <div class="mb-4">
                        <label class="block font-semibold text-sm text-gray-700 mb-1">メールアドレス</label>
                        <input type="text" value="{{ $user->email }}" disabled 
                            class="w-full rounded-md border-gray-300 bg-gray-100 text-gray-500 shadow-sm text-sm cursor-not-allowed">
                    </div>

                    <!-- 新しいパスワード -->
                    <div class="mb-4">
                        <label for="password" class="block font-semibold text-sm text-gray-700 mb-1">新しいパスワード</label>
                        <input id="password" type="password" name="password" required 
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        @error('password', 'updatePassword')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 新しいパスワード（再入力） -->
                    <div class="mb-6">
                        <label for="password_confirmation" class="block font-semibold text-sm text-gray-700 mb-1">新しいパスワード（再入力）</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required 
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>

                    <!-- ボタンエリア（キャンセル・更新） -->
                    <div class="flex items-center justify-end gap-4">
                        <a href="http://18.182.179.224/dashboard" style="background-color: #e5e7eb; color: #374151; padding: 0.5rem 1rem; border-radius: 0.375rem; font-size: 0.875rem; font-weight: 600; text-decoration: none;">
                            キャンセル
                        </a>
                        <button type="submit" style="background-color: #2563eb; color: #ffffff; padding: 0.5rem 1rem; border-radius: 0.375rem; font-size: 0.875rem; font-weight: 600; border: none; cursor: pointer;">
                            更新
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>