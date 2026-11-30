<x-app-layout>
    @section('title', '株式会社〇〇 社内電話番号一覧')

    <style>
        nav .max-w-7xl > div > div:first-child {
            display: none !important;
        }
        nav .max-w-7xl > div {
            justify-content: flex-end !important;
        }
    </style>

    @php
        $loginUser = $currentUser ?? auth()->user();
        $loginName = $loginUser->full_name ?: $loginUser->name;
        $loginDept = $loginUser->department ?: '未設定';
        $loginRole = strtolower((string) ($loginUser->role ?? ''));

        if ((int) ($loginUser->is_admin ?? 0) === 1) {
            $permissionLabel = '管理者';
        } elseif ($loginDept === '総務部') {
            $permissionLabel = '総務部（全権限）';
        } elseif ($loginRole === 'class_b') {
            $permissionLabel = 'B級職（自部署編集）';
        } elseif ($loginRole === 'class_k') {
            $permissionLabel = 'k級職（自部署編集）';
        } elseif ($loginRole === 'class_na') {
            $permissionLabel = '一般職（本人編集）';
        } else {
            $permissionLabel = '一般';
        }
    @endphp

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight truncate">
                ☎️ 社内電話番号一覧
            </h2>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <!-- ログイン中ユーザー情報表示 -->
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border border-gray-300">
                    👤 {{ $loginName }} さん（部署: {{ $loginDept }} / 権限: {{ $permissionLabel }}）
                </span>

                @if($canCreate)
                    <a href="{{ route('internal-phones.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition whitespace-nowrap">
                        + 新規登録
                    </a>
                @endif
                <a href="{{ route('dashboard') }}" class="text-sm text-blue-600 hover:underline whitespace-nowrap">
                    &larr; ダッシュボードに戻る
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- 検索フォーム -->
            <div class="bg-white p-4 shadow-sm sm:rounded-lg w-full lg:w-1/2">
                <form method="GET" action="{{ route('internal-phones.index') }}" class="flex flex-wrap sm:flex-nowrap items-end gap-2">
                    <div class="w-full sm:w-28 shrink-0">
                        <label for="department" class="block text-xs font-medium text-gray-700 mb-1">部署名</label>
                        <select name="department" id="department"
                            class="w-full rounded-md border-gray-300 shadow-sm border p-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">すべて</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>
                                    {{ $dept }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="w-full sm:w-24 shrink-0">
                        <label for="role" class="block text-xs font-medium text-gray-700 mb-1">役職</label>
                        <select name="role" id="role"
                            class="w-full rounded-md border-gray-300 shadow-sm border p-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">すべて</option>
                            @foreach($roleOptions as $roleKey => $roleLabel)
                                <option value="{{ $roleKey }}" {{ strtolower((string) request('role')) === $roleKey ? 'selected' : '' }}>
                                    {{ $roleLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="w-full sm:flex-1 min-w-0">
                        <label for="name" class="block text-xs font-medium text-gray-700 mb-1">氏名</label>
                        <input type="text" name="name" id="name" value="{{ request('name') }}" placeholder="氏名で検索..."
                            class="w-full rounded-md border-gray-300 shadow-sm border p-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="flex items-center space-x-2 shrink-0">
                        <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-3 py-2 rounded-md text-sm whitespace-nowrap">検索</button>
                        @if(request()->filled('department') || request()->filled('role') || request()->filled('name'))
                            <a href="{{ route('internal-phones.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-md text-sm whitespace-nowrap">クリア</a>
                        @endif
                    </div>
                </form>
            </div>

            @php
                $userRole = strtolower((string) ($loginUser->role ?? ''));
                $userDept = $loginUser->department ?? '';
            @endphp

            <!-- テーブル一覧 -->
            <div class="bg-white overflow-x-auto shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">部署名</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">役職</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">氏名</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">外線番号</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">内線番号</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">メールアドレス</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($phones as $phone)
                            @php
                                $rowDept = $phone->user->department ?? $phone->department;
                                $canEditRow = false;
                                $canDeleteRow = false;

                                if ($isFullAccess) {
                                    $canEditRow = true;
                                    $canDeleteRow = true;
                                } elseif (in_array($userRole, ['class_b', 'class_k'], true)) {
                                    $canEditRow = ($userDept !== '' && $rowDept === $userDept);
                                    $canDeleteRow = false;
                                } elseif ($userRole === 'class_na') {
                                    $canEditRow = ((int) $phone->user_id === (int) $loginUser->id);
                                    $canDeleteRow = false;
                                }
                            @endphp
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $phone->display_department }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $phone->role_label }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $phone->display_name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $phone->ext_number ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $phone->internal_number ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $phone->display_email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    @if($canEditRow)
                                        <a href="{{ route('internal-phones.edit', $phone) }}" class="text-indigo-600 hover:text-indigo-900">編集</a>
                                    @endif
                                    @if($canDeleteRow)
                                        <form action="{{ route('internal-phones.destroy', $phone) }}" method="POST" class="inline" onsubmit="return confirm('本当に削除しますか？');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">削除</button>
                                        </form>
                                    @endif
                                    @if(!$canEditRow && !$canDeleteRow)
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                                    登録されている社内電話番号はありません。
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $phones->withQueryString()->links() }}
            </div>

        </div>
    </div>
</x-app-layout>