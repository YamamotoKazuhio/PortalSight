<x-app-layout>
    @section('title', '社内電話番号編集 - 株式会社◯◯ ポータルサイト')

    <style>
        nav .max-w-7xl > div > div:first-child {
            display: none !important;
        }
        nav .max-w-7xl > div {
            justify-content: flex-end !important;
        }
    </style>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ☎️ 社内電話番号 編集
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('internal-phones.update', $internalPhone) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- 社員情報（自動連携・表示のみ） -->
                    <div class="bg-gray-50 border border-gray-200 rounded-md p-4 space-y-2">
                        <p class="text-xs font-medium text-gray-500">社員情報（自動連携・変更不可）</p>
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2 text-sm">
                            <div>
                                <dt class="text-xs text-gray-500">部署名</dt>
                                <dd class="font-medium text-gray-900">{{ $internalPhone->display_department }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-gray-500">役職</dt>
                                <dd class="font-medium text-gray-900">{{ $internalPhone->role_label }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-gray-500">氏名</dt>
                                <dd class="font-medium text-gray-900">{{ $internalPhone->display_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-gray-500">メールアドレス</dt>
                                <dd class="font-medium text-gray-900 break-all">{{ $internalPhone->display_email }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div>
                        <label for="ext_number" class="block text-sm font-medium text-gray-700">外線番号</label>
                        <input type="text" name="ext_number" id="ext_number" value="{{ old('ext_number', $internalPhone->ext_number) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('ext_number')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="internal_number" class="block text-sm font-medium text-gray-700">内線番号</label>
                        <input type="text" name="internal_number" id="internal_number" value="{{ old('internal_number', $internalPhone->internal_number) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('internal_number')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('internal-phones.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md text-sm font-medium transition">
                            キャンセル
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition">
                            更新する
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>