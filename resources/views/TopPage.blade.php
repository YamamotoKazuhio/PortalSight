<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="Sat, 26 Jul 1997 05:00:00 GMT">
    <title>株式会社○○ 社内ポータルシステム</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                window.location.reload();
            }
        });
    </script>
</head>
<body class="min-h-screen flex flex-col justify-center items-center bg-gray-100">
    <div class="text-center">
        <h1 class="text-3xl font-bold mb-8">株式会社○○ 社内ポータルシステム</h1>
        <a 
            href="{{ route('login') }}" 
            onClick="event.preventDefault(); window.location.replace('{{ route('login') }}');"
            class="bg-gray-800 text-white px-6 py-2 rounded inline-block cursor-pointer hover:bg-gray-700 transition"
        >
            ログイン画面へ
        </a>
    </div>
</body>
</html>