<x-app-layout>
    @section('title', '社用車予約（構築中）')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            社用車予約（構築中）
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-2">社用車予約機能は現在構築中です</h3>
                <p class="text-sm text-gray-600">公開まで今しばらくお待ちください。</p>
                
                <div class="mt-6">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        &larr; ダッシュボードに戻る
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>