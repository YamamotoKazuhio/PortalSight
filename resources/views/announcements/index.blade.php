<x-app-layout>
    @section('title', '株式会社〇〇 お知らせ一覧')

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
                📢 お知らせ一覧
            </h2>
            <div class="flex items-center space-x-4">
                @if(auth()->user()->is_admin)
                    <a href="{{ route('announcements.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition">
                        + 新規お知らせ投稿
                    </a>
                @endif
                <a href="{{ route('dashboard') }}" class="text-sm text-blue-600 hover:underline">
                    &larr; ダッシュボードに戻る
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @forelse($announcements as $announcement)
                @php
                    // 緊急フラグがON、またはタイトルに「緊急」が含まれるかを判定
                    $isUrgent = ($announcement->is_urgent ?? false) || str_contains($announcement->title, '緊急');
                @endphp

                <!-- カード全体：緊急の場合は赤を基調とした強調スタイルにする -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4 border {{ $isUrgent ? 'border-red-400 bg-red-50/30 ring-2 ring-red-400/20' : 'border-gray-100' }}">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="flex items-center space-x-2">
                                <!-- 緊急バッジ -->
                                @if($isUrgent)
                                    <span class="px-2.5 py-0.5 text-xs font-bold text-white bg-red-600 rounded-full animate-bounce">
                                        🚨 緊急
                                    </span>
                                @endif
                                <h3 class="text-lg font-bold text-gray-900">{{ $announcement->title }}</h3>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                掲載日: {{ $announcement->published_at }} 〜 期限: {{ $announcement->expires_at }} 
                                ｜ 投稿者: {{ $announcement->author_department }} {{ $announcement->author_name }}
                            </p>
                        </div>
                        @if(auth()->user()->is_admin)
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('announcements.edit', $announcement) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">編集</a>
                                <form action="{{ route('announcements.destroy', $announcement) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">削除</button>
                                </form>
                            </div>
                        @endif
                    </div>
                    
                    <div class="text-sm text-gray-700 whitespace-pre-line border-t pt-3">
                        {{ $announcement->content }}
                    </div>
                </div>
            @empty
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center text-gray-500">
                    現在、公開されているお知らせはありません。
                </div>
            @endforelse

            <div class="mt-4">
                {{ $announcements->links() }}
            </div>

        </div>
    </div>
</x-app-layout>