<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    // 一覧表示（期限内のもの、または期限当日まで）
    public function index()
    {
        // 期限切れ（expires_at が今日より前）のものを自動削除
        Announcement::where('expires_at', '<', now()->toDateString())->delete();

        // 緊急のお知らせを最優先し、その上で公開日時の新しい順に並び替え
        $announcements = Announcement::orderBy('is_urgent', 'desc')
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        return view('announcements.index', compact('announcements'));
    }

    // 詳細表示
    public function show(Announcement $announcement)
    {
        // 期限切れの場合は404
        if ($announcement->expires_at < now()->toDateString()) {
            abort(404, 'このお知らせは掲載期限が終了しました。');
        }

        return view('announcements.show', compact('announcement'));
    }

    // 管理者用：新規作成画面
    public function create()
    {
        $this->authorizeAdmin();
        return view('announcements.create');
    }

    // 管理者用：登録処理
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:20',
            'content' => 'required|string|max:1000',
            'published_at' => 'required|date',
            'expires_at' => 'required|date|after_or_equal:published_at',
            'author_department' => 'nullable|string|max:50',
            'author_name' => 'required|string|max:50',
            'is_urgent' => 'nullable|boolean',
        ]);

        // チェックボックスのオン/オフを 1 / 0 に変換して格納
        $validated['is_urgent'] = $request->has('is_urgent') ? 1 : 0;

        Announcement::create($validated);

        return redirect()->route('announcements.index')->with('success', 'お知らせを登録しました。');
    }

    // 管理者用：編集画面表示
    public function edit(Announcement $announcement)
    {
        $this->authorizeAdmin();
        return view('announcements.edit', compact('announcement'));
    }

    // 管理者用：更新処理
    public function update(Request $request, Announcement $announcement)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:20',
            'content' => 'required|string|max:1000',
            'published_at' => 'required|date',
            'expires_at' => 'required|date|after_or_equal:published_at',
            'author_department' => 'nullable|string|max:50',
            'author_name' => 'required|string|max:50',
            'is_urgent' => 'nullable|boolean',
        ]);

        // チェックボックスのオン/オフを 1 / 0 に変換して格納
        $validated['is_urgent'] = $request->has('is_urgent') ? 1 : 0;

        $announcement->update($validated);

        return redirect()->route('announcements.index')->with('success', 'お知らせを更新しました。');
    }

    // 管理者用：削除処理
    public function destroy(Announcement $announcement)
    {
        $this->authorizeAdmin();
        $announcement->delete();

        return redirect()->route('announcements.index')->with('success', 'お知らせを削除しました。');
    }

    // 管理者権限チェック用プライベートメソッド
    private function authorizeAdmin()
    {
        $user = Auth::user();
        if (!$user || !isset($user->is_admin) || $user->is_admin != 1) {
            abort(403, '管理者権限が必要です。');
        }
    }
}