<x-app-layout>
    @section('title', '株式会社○○ 会社カレンダー')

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
                📅 年間会社カレンダー
            </h2>
            <div class="flex items-center space-x-4">
                @if(auth()->user()->is_admin)
                    <a href="{{ route('company-calendars.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition shadow-sm">
                        + 予定を追加
                    </a>
                @endif
                <a href="{{ route('dashboard') }}" class="text-sm text-blue-600 hover:underline">
                    &larr; ダッシュボードに戻る
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- 年度切り替えナビゲーション -->
            <div class="bg-white p-4 shadow-sm sm:rounded-lg flex items-center justify-between">
                @php
                    $prevYear = $year - 1;
                    $nextYear = $year + 1;
                    
                    // 年間休日日数（categoryが「休日」の件数）を計算
                    $annualHolidayCount = $allEvents->filter(function($event) use ($year) {
                        $dateVal = is_array($event) ? ($event['date'] ?? null) : $event->date;
                        $categoryVal = is_array($event) ? ($event['category'] ?? null) : $event->category;
                        if (!$dateVal) return false;
                        return \Carbon\Carbon::parse($dateVal)->year == $year && $categoryVal === '休日';
                    })->count();
                @endphp
                <a href="{{ route('company-calendars.index', ['year' => $prevYear]) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm font-medium transition">
                    &larr; {{ $prevYear }}年度
                </a>
                <div class="flex items-center space-x-3">
                    <span class="text-xl font-bold text-gray-800">{{ $year }}年度 年間スケジュール</span>
                    <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-1 rounded-full">
                        年間休日: {{ $annualHolidayCount }}日
                    </span>
                </div>
                <a href="{{ route('company-calendars.index', ['year' => $nextYear]) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm font-medium transition">
                    {{ $nextYear }}年度 &rarr;
                </a>
            </div>

            <!-- 12ヶ月グリッドレイアウト (3列 × 4行) カレンダー形式 -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @for($m = 1; $m <= 12; $m++)
                    @php
                        $firstDay = \Carbon\Carbon::create($year, $m, 1);
                        $daysInMonth = $firstDay->daysInMonth;
                        $startOfWeek = $firstDay->dayOfWeek; // 0:日曜 〜 6:土曜
                    @endphp
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 flex flex-col justify-between">
                        <div>
                            <!-- 月ヘッダー -->
                            <div class="border-b pb-2 mb-3 flex justify-between items-center">
                                <h3 class="font-bold text-gray-800 text-base">{{ $year }}年 {{ $m }}月</h3>
                            </div>
                            
                            <!-- 曜日ヘッダー -->
                            <div class="grid grid-cols-7 gap-1 text-center text-xs font-semibold text-gray-600 mb-1">
                                <span class="text-red-600">日</span>
                                <span>月</span>
                                <span>火</span>
                                <span>水</span>
                                <span>木</span>
                                <span>金</span>
                                <span class="text-blue-600">土</span>
                            </div>

                            <!-- 日付グリッド -->
                            <div class="grid grid-cols-7 gap-1 text-center text-xs">
                                {{-- 月初めの空白セル --}}
                                @for($i = 0; $i < $startOfWeek; $i++)
                                    <div></div>
                                @endfor

                                {{-- 日付ループ --}}
                                @for($d = 1; $d <= $daysInMonth; $d++)
                                    @php
                                        $dateStr = sprintf('%04d-%02d-%02d', $year, $m, $d);
                                        $dayEvents = $events->get($dateStr, collect());
                                        $currentDate = \Carbon\Carbon::parse($dateStr);
                                        $dayOfWeek = $currentDate->dayOfWeek; // 0:日, 6:土
            
                                        $hasHoliday = $dayEvents->contains(function($e) {
                                            return is_array($e) ? ($e['category'] ?? null) === '休日' : $e->category === '休日';
                                        });
                                        $hasEvent = $dayEvents->isNotEmpty();
                                    @endphp
                                    <div class="h-16 border rounded flex flex-col justify-between p-0.5 overflow-hidden transition-colors
                                        {{ $dayOfWeek === 0 || $hasHoliday ? 'bg-red-50/70 border-red-200 text-red-900' : ($dayOfWeek === 6 ? 'bg-blue-50/70 border-blue-200 text-blue-900' : 'bg-white text-gray-700') }}">
            
                                        <!-- 日付数字 -->
                                        <span class="font-bold text-[11px] leading-none pt-0.5 text-left pl-0.5
                                            {{ $dayOfWeek === 0 || $hasHoliday ? 'text-red-600' : ($dayOfWeek === 6 ? 'text-blue-600' : 'text-gray-800') }}">
                                            {{ $d }}
                                        </span>

                                        <!-- 予定・祝日タイトル表示 -->
                                        @if($hasEvent)
                                            <div class="space-y-0.5 overflow-y-auto mt-auto mb-0.5 max-h-[38px] scrollbar-none">
                                                @foreach($dayEvents as $event)
                                                    @php
                                                        $evtCategory = is_array($event) ? ($event['category'] ?? '') : $event->category;
                                                        $evtTitle = is_array($event) ? ($event['title'] ?? '') : $event->title;
                                                    @endphp
                                                    <span class="block truncate text-[9px] px-1 py-0.5 rounded shadow-2xs leading-tight font-medium
                                                        {{ $evtCategory === '休日' ? 'bg-red-200 text-red-900 font-bold' : 'bg-blue-100 text-blue-900' }}" 
                                                        title="{{ $evtTitle }}">
                                                        {{ $evtTitle }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                @endfor
            </div>

            <!-- 詳細一覧・管理テーブル（月別アコーディオン形式：管理者のみ表示） -->
            @if(auth()->user()->is_admin)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-8 p-6 space-y-4">
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2">{{ $year }}年度 予定一覧・詳細（月別）</h3>

                    <div class="space-y-3">
                        @for($m = 1; $m <= 12; $m++)
                            @php
                                $monthEvents = $allEvents->filter(function($event) use ($year, $m) {
                                    $dateVal = is_array($event) ? ($event['date'] ?? null) : $event->date;
                                    if (!$dateVal) return false;
                                    return \Carbon\Carbon::parse($dateVal)->year == $year && \Carbon\Carbon::parse($dateVal)->month == $m;
                                });
                            @endphp

                            <details class="border border-gray-200 rounded-lg overflow-hidden group">
                                <summary class="bg-gray-50 hover:bg-gray-100 px-4 py-3 cursor-pointer font-semibold text-gray-700 flex justify-between items-center transition">
                                    <span>{{ $year }}年 {{ $m }}月 （予定件数: {{ $monthEvents->count() }}件）</span>
                                    <span class="text-xs text-blue-600 group-open:rotate-180 transition-transform">▼</span>
                                </summary>

                                <div class="p-4 bg-white overflow-x-auto">
                                    @if($monthEvents->isNotEmpty())
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">日付</th>
                                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">種別</th>
                                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">タイトル / 内容</th>
                                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                @foreach($monthEvents as $event)
                                                    @php
                                                        $eventId = is_array($event) ? ($event['id'] ?? null) : ($event->id ?? optional($event)->getKey());
                                                        $eventDate = is_array($event) ? ($event['date'] ?? null) : $event->date;
                                                        $eventCategory = is_array($event) ? ($event['category'] ?? null) : $event->category;
                                                        $eventTitle = is_array($event) ? ($event['title'] ?? null) : $event->title;
                                                        $eventDesc = is_array($event) ? ($event['description'] ?? null) : $event->description;
                                                    @endphp
                                                    <tr>
                                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                                            {{ $eventDate ? \Carbon\Carbon::parse($eventDate)->format('m/d (D)') : '' }}
                                                        </td>
                                                        <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                                {{ $eventCategory === '休日' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                                                {{ $eventCategory }}
                                                            </span>
                                                        </td>
                                                        <td class="px-4 py-3 text-sm text-gray-900">
                                                            <div class="font-bold">{{ $eventTitle }}</div>
                                                            @if($eventDesc)
                                                                <div class="text-gray-500 text-xs mt-0.5 whitespace-pre-line">{{ $eventDesc }}</div>
                                                            @endif
                                                        </td>
                                                        <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                                            @if($eventId)
                                                                <a href="{{ route('company-calendars.edit', $eventId) }}" class="text-indigo-600 hover:text-indigo-900">編集</a>
                                                                <form action="{{ route('company-calendars.destroy', $eventId) }}" method="POST" class="inline" onsubmit="return confirm('本当に削除しますか？');">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="text-red-600 hover:text-red-900">削除</button>
                                                                </form>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <p class="text-sm text-gray-400 text-center py-2">この月の予定は登録されていません。</p>
                                    @endif
                                </div>
                            </details>
                        @endfor
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>