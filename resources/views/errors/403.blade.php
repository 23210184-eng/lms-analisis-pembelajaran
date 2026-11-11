<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>403 &mdash; Akses Ditolak</title>
        <style>
            body {
                font-family: ui-sans-serif, system-ui, sans-serif;
                background-color: #f3f4f6;
                color: #111827;
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
                margin: 0;
            }

            .card {
                background-color: #ffffff;
                border-radius: 12px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                padding: 40px;
                max-width: 420px;
                text-align: center;
            }

            .code {
                font-size: 56px;
                font-weight: 800;
                color: #dc2626;
                line-height: 1;
            }

            .message {
                margin-top: 16px;
                font-size: 18px;
                font-weight: 600;
            }

            .hint {
                margin-top: 8px;
                font-size: 14px;
                color: #6b7280;
            }

            .button {
                display: inline-block;
                margin-top: 24px;
                background-color: #4f46e5;
                color: #ffffff;
                border-radius: 8px;
                padding: 10px 20px;
                font-size: 14px;
                font-weight: 600;
                text-decoration: none;
            }

            .button:hover {
                background-color: #4338ca;
            }
        </style>
    </head>
    <body>
        <div class="card">
            @php
                $message = $exception->getMessage();
                $message = $message === '' || $message === 'This action is unauthorized.'
                    ? 'Anda tidak memiliki izin untuk membuka halaman ini.'
                    : $message;
            @endphp

            <p class="code">403</p>

            <p class="message">{{ $message }}</p>

            <p class="hint">Halaman ini hanya dapat diakses oleh peran yang berwenang.</p>

            @auth
                <a class="button" href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
            @endauth
        </div>
    </body>
</html>
