<x-app-layout>
    @section('title', '会社カレンダー予定編集')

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
            📅 年間カレンダー 予定編集
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('company-calendars.update', $companyCalendar) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700">日付</label>
                        <input type="date" name="date" id="date" value="{{ old('date', $companyCalendar->date) }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('date')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700">種別</label>
                        <select name="category" id="category" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="行事" {{ old('category', $companyCalendar->category) == '行事' ? 'selected' : '' }}>行事</option>
                            <option value="休日" {{ old('category', $companyCalendar->category) == '休日' ? 'selected' : '' }}>休日</option>
                            <option value="会議" {{ old('category', $companyCalendar->category) == '会議' ? 'selected' : '' }}>会議</option>
                            <option value="その他" {{ old('category', $companyCalendar->category) == 'その他' ? 'selected' : '' }}>その他</option>
                        </select>
                        @error('category')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700">タイトル（50文字まで）</label>
                        <input type="text" name="title" id="title" maxlength="50" value="{{ old('title', $companyCalendar->title) }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('title')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">内容（任意、500文字まで）</label>
                        <textarea name="description" id="description" rows="4" maxlength="500"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $companyCalendar->description) }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('company-calendars.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md text-sm font-medium transition">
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