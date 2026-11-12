@php
    $errorTitles = [
        403 => 'Akses ditolak',
        404 => 'Halaman tidak ditemukan',
        419 => 'Sesi berakhir',
        429 => 'Terlalu banyak permintaan',
        500 => 'Terjadi kesalahan',
    ];
    $fallbackMessages = [
        403 => 'Kamu tidak memiliki izin untuk membuka halaman ini.',
        404 => 'Halaman yang kamu cari tidak ditemukan.',
        419 => 'Sesi telah berakhir. Muat ulang halaman dan coba lagi.',
        429 => 'Terlalu banyak permintaan. Silakan coba lagi sebentar lagi.',
        500 => 'Terjadi kesalahan pada server. Silakan coba lagi nanti.',
    ];
    $builtInEnglish = [
        'This action is unauthorized.',
        'Not Found',
        'Page Expired',
        'Too Many Attempts.',
        'Server Error',
        'The given data was invalid.',
        'CSRF token mismatch.',
        'Unauthenticated.',
    ];
    $exceptionMessage = isset($exception) ? trim($exception->getMessage()) : '';
    $isBuiltInEnglish = in_array($exceptionMessage, $builtInEnglish, true)
        || str_starts_with($exceptionMessage, 'No query results for model ')
        || str_starts_with($exceptionMessage, 'The route ');
    $displayMessage = $exceptionMessage !== '' && ! $isBuiltInEnglish
        ? $exceptionMessage
        : ($fallbackMessages[$statusCode] ?? 'Terjadi kesalahan. Silakan coba lagi.');
    if ($statusCode === 500) {
        $displayMessage = $fallbackMessages[500];
    }
    $errorUser = auth()->user();
    $returnUrl = $errorUser
        ? route($errorUser->isDosen() ? 'dosen.dashboard' : 'mahasiswa.dashboard')
        : route('login');
    $returnLabel = $statusCode === 403 ? 'Kembali ke Dashboard' : ($errorUser ? 'Kembali ke Dashboard' : 'Masuk');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $statusCode }} - {{ $errorTitles[$statusCode] ?? 'Terjadi kesalahan' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; padding: 24px; display: grid; place-items: center; background: #F4F6F5; color: #14231F; font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        main { width: min(100%, 480px); padding: 28px 24px; text-align: center; background: #fff; border: 1px solid #DDE5E1; border-radius: 16px; }
        .code { margin: 0; color: #0F6B5E; font-size: 48px; line-height: 1.1; font-weight: 800; }
        h1 { margin: 12px 0 0; font-size: 22px; font-weight: 800; }
        .message { margin: 10px 0 0; color: #52625C; font-size: 14px; line-height: 1.6; overflow-wrap: anywhere; }
        a { display: inline-flex; min-height: 44px; align-items: center; justify-content: center; margin-top: 22px; padding: 0 18px; border-radius: 10px; background: #0F6B5E; color: #fff; font-size: 14px; font-weight: 700; text-decoration: none; }
        a:focus-visible { outline: 2px solid #0F6B5E; outline-offset: 3px; }
    </style>
</head>
<body>
    <main>
        <p class="code">{{ $statusCode }}</p>
        <h1>{{ $errorTitles[$statusCode] ?? 'Terjadi kesalahan' }}</h1>
        <p class="message">{{ $displayMessage }}</p>
        <a href="{{ $returnUrl }}">{{ $returnLabel }}</a>
    </main>
</body>
</html>
