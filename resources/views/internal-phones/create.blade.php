<x-app-layout>
    @section('title', '社内電話番号新規登録 - 株式会社◯◯ ポータルサイト')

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
            ☎️ 社内電話番号 新規登録
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('internal-phones.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="user_id" class="block text-sm font-medium text-gray-700">社員（部署・役職・氏名・メールは自動連携）</label>
                        <select name="user_id" id="user_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">選択してください</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>
                                    {{ $u->department ?? '部署未設定' }} / {{ $u->full_name ?? $u->name }}（{{ $u->email }}）
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="ext_number" class="block text-sm font-medium text-gray-700">外線番号</label>
                        <input type="text" name="ext_number" id="ext_number" value="{{ old('ext_number') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('ext_number')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="internal_number" class="block text-sm font-medium text-gray-700">内線番号</label>
                        <input type="text" name="internal_number" id="internal_number" value="{{ old('internal_number') }}"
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
                            登録する
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>