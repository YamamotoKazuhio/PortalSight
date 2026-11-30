<?php

namespace App\Http\Controllers;

use App\Models\CompanyCalendar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CompanyCalendarController extends Controller
{
    // 年間カレンダー表示
    public function index(Request $request)
    {
        $year = $request->input('year', now()->year);

        // 1. データベースから指定年の登録済みイベントを取得し、日付をキーにした連想配列にする
        $dbEvents = CompanyCalendar::whereYear('date', $year)
            ->get()
            ->keyBy(function($event) {
                return Carbon::parse($event->date)->format('Y-m-d');
            });

        // 2. 指定年の土日および祝日を動的に生成
        $calendarEvents = $this->generateDynamicCalendarEvents($year);

        // 3. 動的生成イベントをベースにしつつ、DB登録データがあればDB側で上書き（マージ）する
        $mergedEvents = $calendarEvents->map(function($defaultEvent) use ($dbEvents) {
            $dateStr = Carbon::parse($defaultEvent->date)->format('Y-m-d');
            // DBに同じ日付の登録があればそちらを優先、なければ動的生成（土日・祝日）を採用
            return $dbEvents->has($dateStr) ? $dbEvents->get($dateStr) : $defaultEvent;
        });

        // 4. 動的生成に含まれない「土日祝日以外でDBに登録されたカスタム予定」を回収して追加する
        $dbEvents->each(function($dbEvent) use ($mergedEvents) {
            $dateStr = Carbon::parse($dbEvent->date)->format('Y-m-d');
            if (!$mergedEvents->contains(function($item) use ($dateStr) {
                return Carbon::parse($item->date)->format('Y-m-d') === $dateStr;
            })) {
                $mergedEvents->push($dbEvent);
            }
        });

        // 日付（'Y-m-d'）ごとにイベントをグループ化
        $events = $mergedEvents->groupBy(function($event) {
            return Carbon::parse($event->date)->format('Y-m-d');
        });

        // 年間の全イベント一覧（詳細管理テーブル用：日付順にソート）
        $allEvents = $mergedEvents->sortBy('date');

        return view('company-calendars.index', compact('events', 'year', 'allEvents'));
    }

    // 管理者用：新規登録画面
    public function create()
    {
        $this->authorizeAdmin();
        return view('company-calendars.create');
    }

    // 管理者用：登録処理
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'date' => 'required|date',
            'title' => 'required|string|max:50',
            'category' => 'required|string|max:20',
            'description' => 'nullable|string|max:500',
        ]);

        CompanyCalendar::create($validated);

        $year = Carbon::parse($validated['date'])->year;

        return redirect()->route('company-calendars.index', ['year' => $year])
            ->with('success', '会社カレンダーに予定を登録しました。');
    }

    // 管理者用：編集画面
    public function edit(CompanyCalendar $companyCalendar)
    {
        $this->authorizeAdmin();
        return view('company-calendars.edit', compact('companyCalendar'));
    }

    // 管理者用：更新処理
    public function update(Request $request, CompanyCalendar $companyCalendar)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'date' => 'required|date',
            'title' => 'required|string|max:50',
            'category' => 'required|string|max:20',
            'description' => 'nullable|string|max:500',
        ]);

        $companyCalendar->update($validated);
        $year = Carbon::parse($validated['date'])->year;

        return redirect()->route('company-calendars.index', ['year' => $year])
            ->with('success', '会社カレンダーの予定を更新しました。');
    }

    // 管理者用：削除処理
    public function destroy(CompanyCalendar $companyCalendar)
    {
        $this->authorizeAdmin();
        $year = Carbon::parse($companyCalendar->date)->year;
        $companyCalendar->delete();

        return redirect()->route('company-calendars.index', ['year' => $year])
            ->with('success', '予定を削除しました。');
    }

    private function authorizeAdmin()
    {
        $user = Auth::user();
        if (!$user || !isset($user->is_admin) || $user->is_admin != 1) {
            abort(403, '管理者権限が必要です。');
        }
    }

    /**
     * 指定された年の土日および日本の祝日を動的に生成する（idを持たない仮想オブジェクトとして生成）
     */
    private function generateDynamicCalendarEvents(int $year)
    {
        $events = collect();
        $start = Carbon::create($year, 1, 1);
        $end = Carbon::create($year, 12, 31);
        $holidays = $this->calculateJapaneseHolidays($year);

        $current = $start->copy();
        while ($current <= $end) {
            $dateStr = $current->format('Y-m-d');
            $dayOfWeek = $current->dayOfWeek; // 0:日曜, 6:土曜

            // 仮想モデル（IDなし）として生成し、ビュー側でDB未登録と判別できるようにする
            $calendarItem = new CompanyCalendar([
                'date' => $dateStr,
                'title' => '',
                'category' => '休日',
                'description' => '',
            ]);
            $calendarItem->id = null; // 明示的にidをnullにする

            if (isset($holidays[$dateStr])) {
                $calendarItem->title = $holidays[$dateStr];
                $calendarItem->description = '国民の祝日';
                $events->push($calendarItem);
            } elseif ($dayOfWeek === 0) {
                $calendarItem->title = '日曜日';
                $calendarItem->description = '定休日';
                $events->push($calendarItem);
            } elseif ($dayOfWeek === 6) {
                $calendarItem->title = '土曜日';
                $calendarItem->description = '定休日';
                $events->push($calendarItem);
            }

            $current->addDay();
        }

        return $events;
    }

    /**
     * 日本の祝日を計算するロジック
     */
    private function calculateJapaneseHolidays(int $year): array
    {
        $holidays = [];

        $holidays["{$year}-01-01"] = '元日';
        $holidays["{$year}-02-11"] = '建国記念の日';
        $holidays["{$year}-02-23"] = '天皇誕生日';
        $holidays["{$year}-04-29"] = '昭和の日';
        $holidays["{$year}-05-03"] = '憲法記念日';
        $holidays["{$year}-05-04"] = 'みどりの日';
        $holidays["{$year}-05-05"] = 'こどもの日';
        $holidays["{$year}-08-11"] = '山の日';
        $holidays["{$year}-11-03"] = '文化の日';
        $holidays["{$year}-11-23"] = '勤労感謝の日';

        $holidays[$this->getNthMonday($year, 1, 2)->format('Y-m-d')] = '成人の日';
        $holidays[$this->getNthMonday($year, 7, 3)->format('Y-m-d')] = '海の日';
        $holidays[$this->getNthMonday($year, 9, 3)->format('Y-m-d')] = '敬老の日';
        $holidays[$this->getNthMonday($year, 10, 2)->format('Y-m-d')] = 'スポーツの日';

        $vernalEquinoxDay = floor(20.8431 + 0.242194 * ($year - 1980)) - floor(($year - 1980) / 4);
        $autumnalEquinoxDay = floor(23.2488 + 0.242194 * ($year - 1980)) - floor(($year - 1980) / 4);

        $holidays[sprintf('%04d-03-%02d', $year, $vernalEquinoxDay)] = '春分の日';
        $holidays[sprintf('%04d-09-%02d', $year, $autumnalEquinoxDay)] = '秋分の日';

        ksort($holidays);
        $baseHolidays = $holidays;

        foreach ($baseHolidays as $dateStr => $name) {
            $carbonDate = Carbon::parse($dateStr);
            if ($carbonDate->isSunday()) {
                $substitute = $carbonDate->copy()->addDay();
                while (isset($holidays[$substitute->format('Y-m-d')])) {
                    $substitute->addDay();
                }
                $holidays[$substitute->format('Y-m-d')] = '振替休日';
            }

            if ($name === '敬老の日') {
                $betweenDate = $carbonDate->copy()->addDay();
                $nextDay = $carbonDate->copy()->addDays(2);
                if (isset($holidays[$nextDay->format('Y-m-d')]) && $holidays[$nextDay->format('Y-m-d')] === '秋分の日') {
                    if ($betweenDate->dayOfWeek !== 0 && !isset($holidays[$betweenDate->format('Y-m-d')])) {
                        $holidays[$betweenDate->format('Y-m-d')] = '国民の休日';
                    }
                }
            }
        }

        ksort($holidays);
        return $holidays;
    }

    /**
     * 指定された年・月の「第N月曜日」のCarbonインスタンスを返す
     */
    private function getNthMonday(int $year, int $month, int $nth): Carbon
    {
        $date = Carbon::create($year, $month, 1);
        $firstMondayDays = (1 - $date->dayOfWeek + 7) % 7;
        $date->addDays($firstMondayDays);
        $date->addWeeks($nth - 1);
        return $date;
    }
}