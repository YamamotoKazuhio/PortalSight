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

Route::get('/', function () {
    return view('TopPage');
});

// --- ログアウト処理（GETとPOSTの両方を受け付けてポータルへリダイレクト） ---
Route::match(['get', 'post'], '/logout', function (Request $request) {
    Auth::guard('web')->logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    $targetUrl = config('app.url', 'http://portalsight.test') . '/';

    // Inertia（Axios）経由のリクエストであれば強制リロード
    if ($request->header('X-Inertia')) {
        return response('', 409)
            ->header('X-Inertia-Location', $targetUrl)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    return redirect($targetUrl)
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache');
})->name('logout');

// --- キャッシュ無効化を適用する認証済みルートグループ ---
Route::middleware(['auth', 'verified', 'prevent.back.history'])->group(function () {
    Route::get('/dashboard', function () {
        // 各システムへのリンクをポータルの中継ルート（system.goto）に設定
        $assetUrl         = route('system.goto', 'asset');
        $fixedAssetsUrl   = route('system.goto', 'fixed_assets');
        $profileUrl       = route('system.goto', 'profile');
        $attendanceUrl    = route('system.goto', 'attendance');
        $visitorUrl       = route('system.goto', 'visitor');
        $carManagementUrl = route('system.goto', 'car_management');

        return view('dashboard', compact(
            'assetUrl', 'fixedAssetsUrl', 'profileUrl', 'attendanceUrl', 'visitorUrl', 'carManagementUrl'
        ));
    })->name('dashboard');

    // --- ★子システムへのアクセス中継および死活チェック用ルート ---
    Route::get('/goto/{system}', function (Request $request, $system) {
        $email = Auth::user()->email;
        $expires = now()->addMinutes(30)->timestamp;
        $signature = hash_hmac('sha256', $email . $expires, config('app.key'));

        // 各子システムのベースURL定義
        $systems = [
            'attendance'     => env('ATTENDANCE_URL', 'http://attendance.test'),
            'profile'        => env('PROFILE_URL', 'http://profile-app.test'),
            'asset'          => env('ASSET_URL', 'http://asset-management.test'),
            'fixed_assets'   => env('FIXED_ASSETS_URL', 'http://fixed-assets.test'),
            'visitor'        => env('VISITOR_URL', 'http://visitor.test'),
            'car_management' => env('CAR_MANAGEMENT_URL', 'http://car-management-system.test'),
        ];

        if (!array_key_exists($system, $systems)) {
            abort(404);
        }

        $baseUrl = $systems[$system];

        // 実際にアクセスされるSSO用URLを事前に生成
        $ssoUrl = "{$baseUrl}/sso-login?email=" . urlencode($email) . "&expires=" . $expires . "&signature=" . $signature;

        // 1. リンクをクリックした瞬間に、トップではなく「実際のSSOログインURL」に対して死活・状態チェックを行う
        try {
            // リダイレクトを追跡せず、そのエンドポイントのレスポンスを直接取得（タイムアウト2秒）
            $response = Http::timeout(2)->withoutRedirecting()->get($ssoUrl);
            
            // ① サーバー側で 500エラー 等が発生している場合
            // ② レスポンスのHTML内に "SQLSTATE" や "Exception" などのLaravelのエラー文言が含まれている場合
            if ($response->serverError() || str_contains($response->body(), 'SQLSTATE') || str_contains($response->body(), 'Exception')) {
                return view('errors.system-maintenance', [
                    'systemName' => $system,
                    'message'    => '現在システムメンテナンス中のため、アクセスできません。'
                ]);
            }
        } catch (\Exception $e) {
            // 接続エラー（サーバー停止・ネットワーク不通など）
            return view('errors.system-maintenance', [
                'systemName' => $system,
                'message'    => '現在システムメンテナンス中のため、アクセスできません。'
            ]);
        }

        // 2. 正常に稼働している（エラーにならない）場合のみ、子システムへリダイレクト
        return redirect($ssoUrl);
    })->name('system.goto');

    // --- 管理者用 ユーザー一元管理ルート（admin.users.index 等を生成） ---
    Route::prefix('admin')->name('admin.')->group(function () {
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

    Route::get('/visitor-management', function () {
        return view('visitor-management');
    })->name('visitor.management');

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

// --- 標準の認証ルート（auth.php内のログアウト以外の機能を利用） ---
require __DIR__.'/auth.php';