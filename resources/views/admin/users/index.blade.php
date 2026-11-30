<x-app-layout>
    @section('title', '株式会社〇〇 全社ユーザー管理')

    <style>
        nav .max-w-7xl > div > div:first-child {
            display: none !important;
        }
        nav .max-w-7xl > div {
            justify-content: flex-end !important;
        }
    </style>

    <x-slot name="header">
        <div class="flex items-center justify-between w-full gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight shrink-0">
                ユーザー管理
            </h2>
            <div class="flex items-center gap-2 ml-auto shrink-0">
                <a href="{{ route('admin.users.export') }}" class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-md text-sm font-medium transition flex items-center whitespace-nowrap">
                    CSVエクスポート
                </a>

                <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 rounded-md text-sm font-medium transition flex items-center whitespace-nowrap">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    ダッシュボードへ戻る
                </a>

                <a href="{{ route('admin.users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm font-medium transition whitespace-nowrap">
                    新規ユーザー登録
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="w-full mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 検索フィルターカード -->
            <div class="mb-6 bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                <h3 class="text-md font-semibold text-gray-700 mb-3">ユーザー検索・絞り込み</h3>
                <form action="{{ route('admin.users.index') }}" method="GET">
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-4">
                        <!-- 社員番号 -->
                        <div>
                            <label for="employee_number" class="block text-xs font-medium text-gray-700 mb-1">社員番号</label>
                            <input type="text" name="employee_number" id="employee_number" value="{{ request('employee_number') }}" placeholder="例: EMP001" class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- ユーザー名 -->
                        <div>
                            <label for="name" class="block text-xs font-medium text-gray-700 mb-1">ユーザー名</label>
                            <input type="text" name="name" id="name" value="{{ request('name') }}" placeholder="例: yamada" class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- 氏名 -->
                        <div>
                            <label for="full_name" class="block text-xs font-medium text-gray-700 mb-1">氏名</label>
                            <input type="text" name="full_name" id="full_name" value="{{ request('full_name') }}" placeholder="例: 山田太郎" class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- メールアドレス -->
                        <div>
                            <label for="email" class="block text-xs font-medium text-gray-700 mb-1">メールアドレス</label>
                            <input type="text" name="email" id="email" value="{{ request('email') }}" placeholder="例: example.com" class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- 部署名（プルダウン選択） -->
                        <div>
                            <label for="department" class="block text-xs font-medium text-gray-700 mb-1">部署名</label>
                            <select name="department" id="department" class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">すべての部署</option>
                                @foreach($departments ?? [] as $dept)
                                    <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- 職域（プルダウン選択） -->
                        <div>
                            <label for="role" class="block text-xs font-medium text-gray-700 mb-1">職域</label>
                            <select name="role" id="role" class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">すべての職域</option>
                                @foreach($roles ?? [] as $r)
                                    <option value="{{ $r }}" {{ request('role') == $r ? 'selected' : '' }}>{{ $r }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('admin.users.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1.5 rounded-md text-xs font-medium transition">
                            リセット
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-md text-xs font-medium transition">
                            検索する
                        </button>
                    </div>
                </form>
            </div>

            <!-- CSVインポート用フォームカード -->
            <div class="mb-6 bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                <h3 class="text-md font-semibold text-gray-700 mb-2">CSV一括インポート</h3>
                <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center space-x-4">
                    @csrf
                    <input type="file" name="csv_file" accept=".csv, .txt" class="block w-full text-xs text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-md text-xs font-medium transition whitespace-nowrap">
                        インポート実行
                    </button>
                </form>
                <p class="text-xs text-gray-500 mt-1">※ エクスポートしたCSVファイルをベースにユーザーを一括登録できます（初期パスワードは <code>password123</code> に設定されます）。</p>
            </div>

            <!-- ユーザー一覧テーブル -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2.5 text-left font-medium text-gray-500 uppercase tracking-wider">社員番号</th>
                                <th class="px-3 py-2.5 text-left font-medium text-gray-500 uppercase tracking-wider">ユーザー名</th>
                                <th class="px-3 py-2.5 text-left font-medium text-gray-500 uppercase tracking-wider">氏名</th>
                                <th class="px-3 py-2.5 text-left font-medium text-gray-500 uppercase tracking-wider">メールアドレス</th>
                                <th class="px-3 py-2.5 text-left font-medium text-gray-500 uppercase tracking-wider">部署</th>
                                <th class="px-3 py-2.5 text-left font-medium text-gray-500 uppercase tracking-wider">職域</th>
                                <th class="px-3 py-2.5 text-left font-medium text-gray-500 uppercase tracking-wider">権限</th>
                                <th class="px-3 py-2.5 text-left font-medium text-gray-500 uppercase tracking-wider">表示システム権限</th>
                                <th class="px-3 py-2.5 text-right font-medium text-gray-500 uppercase tracking-wider">操作</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($users as $user)
                                <tr>
                                    <td class="px-3 py-3 whitespace-nowrap text-gray-900 font-mono">{{ $user->employee_number ?? '-' }}</td>
                                    <td class="px-3 py-3 whitespace-nowrap text-gray-900">{{ $user->name }}</td>
                                    <td class="px-3 py-3 whitespace-nowrap text-gray-900">{{ $user->full_name ?? '-' }}</td>
                                    <td class="px-3 py-3 whitespace-nowrap text-gray-500">{{ $user->email }}</td>
                                    <td class="px-3 py-3 whitespace-nowrap text-gray-500">{{ $user->department ?? '-' }}</td>
                                    <td class="px-3 py-3 whitespace-nowrap text-gray-500">
                                        @if($user->role)
                                            <span class="px-2 inline-flex text-[10px] leading-4 font-semibold rounded-full bg-purple-100 text-purple-800">
                                                {{ $user->role }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap">
                                        @if($user->is_admin)
                                            <span class="px-2 inline-flex text-[10px] leading-4 font-semibold rounded-full bg-red-100 text-red-800">管理者</span>
                                        @else
                                            <span class="px-2 inline-flex text-[10px] leading-4 font-semibold rounded-full bg-green-100 text-green-800">一般</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap text-gray-600">
                                        <div class="flex flex-wrap gap-1">
                                            @if($user->show_asset_management)<span class="px-1 py-0.5 text-[10px] bg-blue-50 text-blue-700 rounded border border-blue-200">資産</span>@endif
                                            @if($user->show_fixed_assets)<span class="px-1 py-0.5 text-[10px] bg-sky-50 text-sky-700 rounded border border-sky-200">固定</span>@endif
                                            @if($user->show_supply_order)<span class="px-1 py-0.5 text-[10px] bg-orange-50 text-orange-700 rounded border border-orange-200">消耗品</span>@endif
                                            @if($user->show_car_reservation)<span class="px-1 py-0.5 text-[10px] bg-emerald-50 text-emerald-700 rounded border border-emerald-200">車両</span>@endif
                                            @if(!$user->show_asset_management && !$user->show_fixed_assets && !$user->show_supply_order && !$user->show_car_reservation)
                                                <span class="text-gray-400">なし</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap text-right font-medium space-x-1">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="text-indigo-600 hover:text-indigo-900">編集</a>
                                        @if(auth()->id() !== $user->id)
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('本当に削除しますか？');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">削除</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-3 py-4 text-center text-gray-500">
                                        条件に一致するユーザーが見つかりませんでした。
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $users->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
```[cite: 9]

※ もしこれでも中央寄りになる場合は、`layouts/app.blade.php` 側の `<header>` タグ自体に中央寄せ（`text-center` や `mx-auto`）が指定されている可能性があるため、状況に合わせて確認してください。

<ElicitationsGroup message="表示結果に合わせて、次の調整を選択してください：">
  <Elicitation label="左右配置が直った" query="「ユーザー管理」が左端に、3つのボタンが右端に配置されるようになりました。"/>
  <Elicitation label="それでも中央に寄る" query="修正してview:clearしても「ユーザー管理」が中央寄りのままなので、layouts/app.blade.php側を確認したいです。"/>
  <Elicitation label="ボタンの文言を調整したい" query="右端ボタンの文言や並び順を微調整したいです。"/>
</ElicitationsGroup>