<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\InternalPhoneController;
use App\Http\Controllers\CompanyCalendarController;
use App\Http\Controllers\UserPasswordController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

// --- トップページ（強力なキャッシュ無効化ヘッダーを付与し、もしセッションが残っていれば強制クリア） ---
Route::get('/', function (Request $request) {
    // 完全にログアウトした状態でトップにいることを保証するため、万が一セッションが残っていれば破棄
    if (Auth::check()) {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    return response(view('TopPage'))
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
        ->header('Pragma', 'no-cache')
        ->header('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');
});

// --- ログアウト処理（GETとPOSTの両方を受け付けてポータルへリダイレクト） ---
Route::match(['get', 'post'], '/logout', function (Request $request) {
    Auth::guard('web')->logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    $targetUrl = config('app.url', 'http://18.182.179.224') . '/';

    // Inertia（Axios）経由のリクエストであれば強制リロード
    if ($request->header('X-Inertia')) {
        return response('', 409)
            ->header('X-Inertia-Location', $targetUrl)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');
    }

    return redirect($targetUrl)
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
        ->header('Pragma', 'no-cache')
        ->header('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');
})->name('portal.logout');

// --- キャッシュ無効化を適用する認証済みルートグループ ---
Route::middleware(['auth', 'prevent.back.history'])->group(function () {
    Route::get('/dashboard', function () {
        // ユーザーのメールアドレスとSSO署名パラメータの準備
        $email = Auth::user()->email;
        $expires = now()->addMinutes(30)->timestamp;
        $signature = hash_hmac('sha256', $email . $expires, config('app.key'));

        // 各子システムのベースURL定義
        $systems = [
            'attendance'      => env('ATTENDANCE_URL', 'http://18.182.179.224/attendance-system'),
            'profile'         => env('PROFILE_URL', 'http://18.182.179.224/profile-app'),
            'asset'           => env('ASSET_URL', 'http://18.182.179.224/asset-management'),
            'fixed_assets'    => env('FIXED_ASSETS_URL', 'http://18.182.179.224/fixed-asset-manager'),
            'visitor'         => env('VISITOR_URL', 'http://18.182.179.224/visitor-management'),
            'car_management'  => env('CAR_MANAGEMENT_URL', 'http://18.182.179.224/car-management-system'),
            'schedule'        => env('SCHEDULE_URL', 'http://18.182.179.224/schedule-management'),
            'supplies'        => env('SUPPLIES_URL', 'http://18.182.179.224/supplies-management'), 
            'conference_room' => env('CONFERENCE_ROOM_URL', 'http://18.182.179.224/conference-room'),
            'history'         => env('HISTORY_URL', 'http://18.182.179.224/history-management'),
        ];

        // 各システムへのリンク生成ヘルパー
        $makeDirectSsoUrl = function($systemKey, $baseUrl) use ($email, $expires, $signature) {
            return "{$baseUrl}/sso-login?email=" . urlencode($email) . "&expires=" . $expires . "&signature=" . $signature;
        };

        $assetUrl         = $makeDirectSsoUrl('asset', $systems['asset']);
        $fixedAssetsUrl    = $makeDirectSsoUrl('fixed_assets', $systems['fixed_assets']);
        $profileUrl        = $makeDirectSsoUrl('profile', $systems['profile']);
        $attendanceUrl     = $makeDirectSsoUrl('attendance', $systems['attendance']);
        $visitorUrl        = $makeDirectSsoUrl('visitor', $systems['visitor']);
        $carManagementUrl  = $makeDirectSsoUrl('car_management', $systems['car_management']);
        $scheduleUrl       = $makeDirectSsoUrl('schedule', $systems['schedule']);
        $suppliesUrl       = $makeDirectSsoUrl('supplies', $systems['supplies']); 
        $conferenceRoomUrl = $makeDirectSsoUrl('conference_room', $systems['conference_room']);
        $historyUrl        = $makeDirectSsoUrl('history', $systems['history']);

        return view('dashboard', compact(
            'assetUrl', 'fixedAssetsUrl', 'profileUrl', 'attendanceUrl', 'visitorUrl', 'carManagementUrl', 'scheduleUrl', 'suppliesUrl', 'conferenceRoomUrl', 'historyUrl'
        ));
    })->name('dashboard');

    // --- 子システムへのアクセス中継および死活チェック用ルート ---
    Route::get('/goto/{system}', function (Request $request, $system) {
        $email = Auth::user()->email;
        $expires = now()->addMinutes(30)->timestamp;
        $signature = hash_hmac('sha256', $email . $expires, config('app.key'));

        $systems = [
            'attendance'      => env('ATTENDANCE_URL', 'http://attendance.test'),
            'profile'         => env('PROFILE_URL', 'http://profile-app.test'),
            'asset'           => env('ASSET_URL', 'http://asset-management.test'),
            'fixed_assets'    => env('FIXED_ASSETS_URL', 'http://fixed-assets.test'),
            'visitor'         => env('VISITOR_URL', 'http://visitor.test'),
            'car_management'  => env('CAR_MANAGEMENT_URL', 'http://car-management.test'),
            'schedule'        => env('SCHEDULE_URL', 'http://18.182.179.224/schedule-management'),
            'supplies'        => env('SUPPLIES_URL', 'http://supplies-management.test'), 
            'conference_room' => env('CONFERENCE_ROOM_URL', 'http://18.182.179.224/conference-room'),
            'history'         => env('HISTORY_URL', 'http://18.182.179.224/history-management'),
        ];

        if (!array_key_exists($system, $systems)) {
            abort(404);
        }

        $baseUrl = $systems[$system];
        $ssoUrl = "{$baseUrl}/sso-login?email=" . urlencode($email) . "&expires=" . $expires . "&signature=" . $signature;

        try {
            $response = Http::timeout(2)->withoutRedirecting()->get($ssoUrl);
            
            if ($response->serverError() || str_contains($response->body(), 'SQLSTATE') || str_contains($response->body(), 'Exception')) {
                return view('errors.system-maintenance', [
                    'systemName' => $system,
                    'message'    => '現在システムメンテナンス中のため、アクセスできません。'
                ]);
            }
        } catch (\Exception $e) {
            return view('errors.system-maintenance', [
                'systemName' => $system,
                'message'    => '現在システムメンテナンス中のため、アクセスできません。'
            ]);
        }

        return redirect($ssoUrl);
    })->name('system.goto');

    // --- 管理者用 ユーザー一元管理ルート ---
    Route::prefix('admin')->name('admin.')->group(function () {
        // CSVエクスポート・インポート用ルート（※resourceよりも上に定義する必要があります）
        Route::get('users/export', [UserController::class, 'export'])->name('users.export');
        Route::post('users/import', [UserController::class, 'import'])->name('users.import');
        
        Route::resource('users', UserController::class);
    });

    // --- 就業規則表示用ルート ---
    Route::get('/rules/employment', function () {
        return view('rules.employment');
    })->name('rules.employment');

    // --- お知らせ関連ルート ---
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    // --- 社内電話番号関連ルート ---
    Route::resource('internal-phones', InternalPhoneController::class)->except(['show']);

    // --- 会社カレンダー関連ルート ---
    Route::resource('company-calendars', CompanyCalendarController::class)->except(['show']);

    // --- パスワード変更画面・更新用ルート ---
    Route::get('/profile/password', [UserPasswordController::class, 'edit'])->name('profile.password.edit');
    Route::put('/profile/password', [UserPasswordController::class, 'update'])->name('profile.password.update');

    // --- 構築中のシステム用仮ページルート ---
    Route::get('/kenpo', function () {
        return view('kenpo');
    })->name('kenpo');

    Route::get('/car-reservation', function () {
        return view('car-reservation');
    })->name('car.reservation');

    Route::get('/supply-order', function () {
        return view('supply-order');
    })->name('supply.order');

    Route::get('/conference-room', function () {
        return view('conference-room');
    })->name('conference.room');

    Route::get('/schedule', function () {
        return view('schedule');
    })->name('schedule');
});

// --- SSO自動ログイン用エンドポイント ---
Route::get('/sso-login', function (Request $request) {
    $email = $request->query('email');
    $user = User::where('email', $email)->first();

    if ($user) {
        Auth::login($user);
        $request->session()->regenerate();
        
        if (isset($user->is_admin) && $user->is_admin == 1) {
            return redirect('/admin/dashboard/index');
        }
        
        return redirect('/user-dashboard');
    }

    abort(403, 'Unauthorized access.');
})->name('sso.login')->middleware('signed');

Route::middleware(['auth', 'prevent.back.history'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');    
});

// --- 標準認証ルート（auth.php）の読み込み ---
require __DIR__.'/auth.php';