<x-app-layout>
    @section('title', '(株)○○ ダッシュボード')

    <style>
        /* ナビゲーションバーの右側にあるデフォルトのユーザー名ドロップダウンだけを非表示にする */
        nav .max-w-7xl > div > div:last-child {
            display: none !important;
        }
    </style>

    <x-slot name="header">
        <div class="relative flex items-center justify-between mb-6 pb-2 border-b border-gray-200">
            <!-- タイトル部分 (右側のユーザー名・ボタンが重ならないよう余白を確保) -->
            <h1 class="text-2xl font-bold text-gray-800 pr-80">
                株式会社○○ ポータルサイト ダッシュボード
            </h1>

            <!-- 右端に配置するユーザー名、ログアウトボタン、MSNリンクボタン -->
            <div class="absolute right-0 top-1/2 -translate-y-1/2 flex items-center gap-3">
                <!-- ログインユーザー名の表示 -->
                <span class="text-sm font-medium text-gray-700 hidden sm:inline-block">
                    {{ Auth::user()->name ?? '' }} さん
                </span>

                <!-- ログアウトボタン -->
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-3 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                        ログアウト
                    </button>
                </form>

                <!-- MSNを開くボタン -->
                <a href="https://www.msn.com/ja-jp" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                    MSNを開く
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- 【追加】現在公開中の緊急のお知らせがある場合に最上部に表示するアラートバナー -->
            @php
                $urgentAnnouncements = \App\Models\Announcement::where('published_at', '<=', now()->toDateString())
                    ->where('expires_at', '>=', now()->toDateString())
                    ->where(function($q) {
                        $q->where('is_urgent', 1)
                          ->orWhere('title', 'like', '%緊急%');
                    })
                    ->orderBy('published_at', 'desc')
                    ->get();
            @endphp

            @if($urgentAnnouncements->count() > 0)
                <div class="mb-6">
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-md">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-red-500 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div class="ml-3 flex-1">
                                <h3 class="text-sm font-bold text-red-800">【重要・緊急のお知らせがあります】</h3>
                                <div class="mt-2 text-sm text-red-700 space-y-2">
                                    @foreach($urgentAnnouncements as $urgent)
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between bg-white p-2.5 rounded border border-red-200 shadow-sm gap-2">
                                            <span class="font-semibold text-gray-900">{{ $urgent->title }}</span>
                                            <a href="{{ route('announcements.index') }}" class="inline-flex items-center justify-center text-xs bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded transition font-medium">
                                                詳細を確認する &rarr;
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- 2カラムレイアウト: 左側リンクツリー、右側メインコンテンツ -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                
                <!-- 左側：リンクツリー (phpMyAdminリンクを削除) -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 sticky top-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b border-gray-100">リンク集</h3>
                        <ul class="space-y-3">
                            <li>
                                <a href="{{ route('rules.employment') }}" class="flex items-center text-sm text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-md transition">
                                    <span class="mr-2">📄</span> 就業規則
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('company-calendars.index') }}" class="flex items-center text-sm text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-md transition">
                                    <span class="mr-2">📅</span> 会社カレンダー
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('kenpo') }}" class="flex items-center text-sm text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-md transition">
                                    <span class="mr-2">🏥</span> 健康保険組合(構築中)
                                </a>
                            </li>
                            <li>
                                <a href="{{ $carManagementUrl }}" class="flex items-center text-sm text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-md transition">
                                    <span class="mr-2">🚗</span> 社用車予約
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('internal-phones.index') }}" class="flex items-center text-sm text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-md transition">
                                    <span class="mr-2">☎️</span> 社内電話番号
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('announcements.index') }}" class="flex items-center text-sm text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-md transition">
                                    <span class="mr-2">📢</span> お知らせ
                                </a>
                            </li>
			    <li>
                                <a href="{{ $historyUrl }}" class="flex items-center text-sm text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-md transition">
                                    <span class="mr-2">🟢</span> 在席登録・確認
                                </a>
                            </li>
                            <li>
                            <li>
                                <a href="{{ route('profile.password.edit') }}" class="flex items-center text-sm text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-md transition">
                                    <span class="mr-2">🔑</span> パスワード変更
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- 右側：システム一覧および管理者メニュー -->
                <div class="lg:col-span-3 space-y-6">
                    
                    <!-- システム一覧セクション -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">システム一覧</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- 勤怠・経費管理システムへのリンク -->
                            <a href="{{ $attendanceUrl }}" class="block p-6 bg-yellow-50 hover:bg-yellow-100 rounded-lg border border-yellow-200 transition">
                                <h4 class="font-bold text-yellow-700 text-lg">勤怠・経費管理</h4>
                                <p class="text-sm text-gray-600 mt-1">日々の勤怠打刻や各種経費の申請・精算を行います。</p>
                            </a>

                            <!-- プロフィール管理システムへのリンク -->
                            <a href="{{ $profileUrl }}" class="block p-6 bg-green-50 hover:bg-green-100 rounded-lg border border-green-200 transition">
                                <h4 class="font-bold text-green-700 text-lg">プロフィール管理</h4>
                                <p class="text-sm text-gray-600 mt-1">社員のプロフィール情報やスキルセットを管理します。</p>
                            </a>

                            <!-- スケジュール管理システムへのリンク -->
                            <a href="{{ $scheduleUrl }}" class="block p-6 bg-indigo-50 hover:bg-indigo-100 rounded-lg border border-indigo-200 transition">
                                <h4 class="font-bold text-indigo-700 text-lg">スケジュール管理</h4>
                                <p class="text-sm text-gray-600 mt-1">社内メンバーのスケジュールや予定の共有を行います。</p>
                            </a>

                            <!-- 会議室予約管理システムへのリンク -->
                            <a href="{{ $conferenceRoomUrl }}" class="block p-6 bg-purple-50 hover:bg-purple-100 rounded-lg border border-purple-200 transition">
                                <h4 class="font-bold text-purple-700 text-lg">会議室予約管理</h4>
                                <p class="text-sm text-gray-600 mt-1">社内会議室の空き状況確認や予約を行います。</p>
                            </a>

                            <!-- 訪問者管理システムへのリンク -->
                            <a href="{{ $visitorUrl }}" class="block p-6 bg-teal-50 hover:bg-teal-100 rounded-lg border border-teal-200 transition">
                                <h4 class="font-bold text-teal-700 text-lg">入館申請管理</h4>
                                <p class="text-sm text-gray-600 mt-1">部外者の入館管理を行います。</p>
                            </a>

                            <!-- 資産管理・ライセンス管理（権限がある場合のみ表示） -->
                            @if(auth()->user()->show_asset_management)
                                <a href="{{ $assetUrl }}" class="block p-6 bg-blue-50 hover:bg-blue-100 rounded-lg border border-blue-200 transition">
                                    <h4 class="font-bold text-blue-700 text-lg">資産管理・ライセンス管理</h4>
                                    <p class="text-sm text-gray-600 mt-1">社内資産やソフトウェアライセンスの管理を行います。</p>
                                </a>
                            @endif

                            <!-- 固定資産管理（権限がある場合のみ表示） -->
                            @if(auth()->user()->show_fixed_assets)
                                <a href="{{ $fixedAssetsUrl }}" class="block p-6 bg-sky-50 hover:bg-sky-100 rounded-lg border border-sky-200 transition">
                                    <h4 class="font-bold text-sky-700 text-lg">固定資産管理</h4>
                                    <p class="text-sm text-gray-600 mt-1">社有の固定資産や減価償却などの管理を行います。</p>
                                </a>
                            @endif

                            <!-- 備品・消耗品発注管理（権限がある場合のみ表示） -->
                            @if(auth()->user()->show_supply_order)
                                <a href="{{ $suppliesUrl }}" class="block p-6 bg-orange-50 hover:bg-orange-100 rounded-lg border border-orange-200 transition">
                                    <h4 class="font-bold text-orange-700 text-lg">備品・消耗品発注管理</h4>
                                    <p class="text-sm text-gray-600 mt-1">社内備品や消耗品の在庫確認および発注申請を行います。</p>
                                </a>
                            @endif

                        </div>
                    </div>

                    <!-- 管理者メニューセクション（管理者のみ表示） -->
                    @if(auth()->user()->is_admin)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">管理者メニュー</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- ユーザー一元管理へのリンク -->
                                <a href="{{ route('admin.users.index') }}" class="block p-6 bg-amber-50 hover:bg-amber-100 rounded-lg border border-amber-200 transition">
                                    <h4 class="font-bold text-amber-700 text-lg">全社ユーザー名簿管理</h4>
                                    <p class="text-sm text-gray-600 mt-1">社員番号、氏名、生年月日、所属、入社日、権限などの登録・編集を行います。</p>
                                </a>

                                <!-- 【移動】phpMyAdminへのリンク -->
                                <a href="http://18.182.179.224/phpmyadmin/" target="_blank" rel="noopener noreferrer" class="block p-6 bg-red-50 hover:bg-red-100 rounded-lg border border-red-200 transition">
                                    <h4 class="font-bold text-red-700 text-lg">🗄️ phpMyAdmin</h4>
                                    <p class="text-sm text-gray-600 mt-1">データベースの直接確認やメンテナンスを行います（別タブで開きます）。</p>
                                </a>
                            </div>
                        </div>
                    @endif

                </div>

            </div>
        </div>
    </div>
    
    <!-- キャッシュからの復元を防ぐスクリプト -->
    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</x-app-layout>