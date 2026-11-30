<x-app-layout>
    @section('title', 'ユーザー情報編集')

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
            ユーザー情報編集: {{ $user->full_name ?? $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                            <strong class="font-bold">入力エラーがあります。</strong>
                            <ul class="mt-2 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- ログインID (name) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">ユーザー名 <span class="text-red-500">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
                            </div>

                            <!-- メールアドレス -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">メールアドレス <span class="text-red-500">*</span></label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
                            </div>

                            <!-- 社員番号 -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">社員番号</label>
                                <input type="text" name="employee_number" value="{{ old('employee_number', $user->employee_number) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
                            </div>

                            <!-- 部署（5部門選択式） -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">部署 <span class="text-red-500">*</span></label>
                                <select name="department" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2 bg-white">
                                    <option value="">部署を選択してください</option>
                                    <option value="システム部" {{ old('department', $user->department) === 'システム部' ? 'selected' : '' }}>システム部（システム部門・管理者対象）</option>
                                    <option value="総務部" {{ old('department', $user->department) === '総務部' ? 'selected' : '' }}>総務部（総務部門）</option>
                                    <option value="営業部" {{ old('department', $user->department) === '営業部' ? 'selected' : '' }}>営業部（営業部門）</option>
                                    <option value="開発部" {{ old('department', $user->department) === '開発部' ? 'selected' : '' }}>開発部（開発部門）</option>
                                    <option value="製造部" {{ old('department', $user->department) === '製造部' ? 'selected' : '' }}>製造部（製造部門）</option>
                                </select>
                                <p class="text-xs text-gray-500 mt-1">※「システム部」を選択すると管理者権限（is_admin = 1）が自動連動します。</p>
                            </div>

                            <!-- 職域・ロール（Class_B, Class_K, Class_NA） ※ position_class から role に変更 -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">職域（ロール）</label>
                                <select name="role"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2 bg-white">
                                    <option value="">職域を選択してください</option>
                                    <option value="Class_B" {{ old('role', $user->role) === 'Class_B' ? 'selected' : '' }}>Class_B（B級職：部長職以上）</option>
                                    <option value="Class_K" {{ old('role', $user->role) === 'Class_K' ? 'selected' : '' }}>Class_K（K級職：係長職以上〜部長職未満）</option>
                                    <option value="Class_NA" {{ old('role', $user->role) === 'Class_NA' ? 'selected' : '' }}>Class_NA（一般職：一般社員層）</option>
                                </select>
                            </div>

                            <!-- 氏名 -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">氏名（フルネーム）</label>
                                <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
                            </div>

                            <!-- フリガナ -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">フリガナ</label>
                                <input type="text" name="furigana" value="{{ old('furigana', $user->furigana) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
                            </div>

                            <!-- 生年月日 -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">生年月日</label>
                                <input type="date" name="birthday" value="{{ old('birthday', $user->birthday) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
                            </div>

                            <!-- 居住地 -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">居住地（市区町村）</label>
                                <input type="text" name="address_city" value="{{ old('address_city', $user->address_city) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
                            </div>

                            <!-- 入社日 -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">入社日</label>
                                <input type="date" name="joined_date" value="{{ old('joined_date', $user->joined_date) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
                            </div>

                            <!-- パスワード（変更時のみ） -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">パスワード変更（変更する場合のみ入力）</label>
                                <input type="password" name="password" placeholder="空欄の場合は変更しません"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
                            </div>
                        </div>

                        <!-- 権限設定 -->
                        <div class="mt-6 space-y-4 border-t pt-4">
                            <div class="bg-blue-50 p-4 rounded-md border border-blue-200">
                                <span class="block text-sm font-medium text-blue-900">管理者権限について</span>
                                <p class="text-xs text-blue-700 mt-1">
                                    管理者権限（is_admin）は部署が「システム部」の場合に自動で「1（管理者）」に連動します。システム部以外の場合は「0（一般）」となります。
                                </p>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-md border border-gray-200">
                                <span class="block text-sm font-medium text-gray-700 mb-2">システム表示設定</span>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="show_asset_management" value="1" {{ old('show_asset_management', $user->show_asset_management) ? 'checked' : '' }}
                                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <span class="ml-2 text-sm text-gray-700">資産管理・ライセンス管理を表示する</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="show_fixed_assets" value="1" {{ old('show_fixed_assets', $user->show_fixed_assets) ? 'checked' : '' }}
                                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <span class="ml-2 text-sm text-gray-700">固定資産管理を表示する</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="show_supply_order" value="1" {{ old('show_supply_order', $user->show_supply_order) ? 'checked' : '' }}
                                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <span class="ml-2 text-sm text-gray-700">備品・消耗品管理を表示する</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="show_car_reservation" value="1" {{ old('show_car_reservation', $user->show_car_reservation) ? 'checked' : '' }}
                                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <span class="ml-2 text-sm text-gray-700">社用車予約を表示する</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- ボタン類 -->
                        <div class="mt-8 flex justify-end space-x-3">
                            <a href="{{ route('admin.users.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md text-sm font-medium transition">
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
    </div>
</x-app-layout>