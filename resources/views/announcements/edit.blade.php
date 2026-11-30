<x-app-layout>
    @section('title', 'お知らせ編集')

    <style>
        nav .max-w-7xl > div > div:first-child {
            display: none !important;
        }
        nav .max-w-7xl > div {
            justify-content: flex-end !important;
        }
    </style>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📢 お知らせ編集
            </h2>
            <a href="{{ route('announcements.index') }}" class="text-sm text-blue-600 hover:underline">
                &larr; お知らせ一覧に戻る
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('announcements.update', $announcement) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- タイトル -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700">タイトル（最大20文字）</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $announcement->title) }}" required maxlength="20"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('title')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 【追加】緊急フラグ -->
                    <div class="flex items-center bg-red-50 p-3 rounded-md border border-red-200">
                        <input type="checkbox" name="is_urgent" id="is_urgent" value="1" {{ old('is_urgent', $announcement->is_urgent) ? 'checked' : '' }}
                            class="h-4 w-4 rounded border-gray-300 text-red-600 focus:ring-red-500">
                        <label for="is_urgent" class="ml-2 block text-sm font-bold text-red-700">
                            🚨 緊急のお知らせとして目立たせる（ダッシュボードや一覧の最上部に赤背景で強調表示）
                        </label>
                    </div>

                    <!-- 本文 -->
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700">本文（最大1000文字）</label>
                        <textarea name="content" id="content" rows="6" required maxlength="1000"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('content', $announcement->content) }}</textarea>
                        @error('content')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 掲載日 & 掲載終了日 -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="published_at" class="block text-sm font-medium text-gray-700">掲載開始日</label>
                            <input type="date" name="published_at" id="published_at" value="{{ old('published_at', $announcement->published_at) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('published_at')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="expires_at" class="block text-sm font-medium text-gray-700">掲載終了日</label>
                            <input type="date" name="expires_at" id="expires_at" value="{{ old('expires_at', $announcement->expires_at) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('expires_at')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- 発信元部署 & 発信者氏名 -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="author_department" class="block text-sm font-medium text-gray-700">発信元部署（省略可）</label>
                            <input type="text" name="author_department" id="author_department" value="{{ old('author_department', $announcement->author_department) }}" maxlength="50"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('author_department')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="author_name" class="block text-sm font-medium text-gray-700">発信者氏名</label>
                            <input type="text" name="author_name" id="author_name" value="{{ old('author_name', $announcement->author_name) }}" required maxlength="50"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('author_name')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- 更新ボタン -->
                    <div class="flex justify-end space-x-3 pt-4 border-t">
                        <a href="{{ route('announcements.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md text-sm font-medium transition">
                            キャンセル
                        </a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md text-sm font-medium transition">
                            更新する
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>