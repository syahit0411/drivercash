<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111827">
    <title>DriverCash - Sedang Offline</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Favicon & PWA Icons -->
    <link rel="icon" type="image/png" href="/icons/icon-192x192.png">
    <link rel="manifest" href="/manifest.json">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0B1120;
            color: #F8FAFC;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 1.5rem;
            box-sizing: border-box;
        }
        .offline-card {
            background-color: #1E293B;
            border: 1px solid #334155;
            border-radius: 1.5rem;
            max-width: 440px;
            width: 100%;
            padding: 2.25rem;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .icon-box {
            width: 4rem;
            height: 4rem;
            border-radius: 1.25rem;
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(245, 158, 11, 0.25);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #F59E0B;
            margin-bottom: 1.5rem;
        }
        h1 {
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
            color: #FFFFFF;
        }
        p {
            font-size: 0.85rem;
            color: #94A3B8;
            line-height: 1.5;
            margin: 0 0 1.5rem 0;
        }
        .badge-notice {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: #34D399;
            padding: 0.4rem 0.85rem;
            border-radius: 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 1.75rem;
        }
        .btn-reload {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            background-color: #10B981;
            color: #022C22;
            font-weight: 700;
            font-size: 0.875rem;
            padding: 0.75rem 1.25rem;
            border-radius: 0.875rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.25);
        }
        .btn-reload:hover {
            background-color: #059669;
            color: #FFFFFF;
        }
        .logo-footer {
            margin-top: 1.5rem;
            font-size: 0.75rem;
            color: #64748B;
        }
        .pulse-dot {
            width: 0.5rem;
            height: 0.5rem;
            background-color: #F59E0B;
            border-radius: 50%;
            display: inline-block;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.85); }
        }
    </style>
</head>
<body>
    <div class="offline-card">
        <div class="icon-box">
            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636a9 9 0 010 12.728m0 0l-2.829-2.829m2.829 2.829L21 21M15.536 8.464a5 5 0 010 7.072m0 0l-2.829-2.829m-4.243 4.243a9 9 0 01-5.657-2.636m0 0l2.829-2.829m-2.829 2.829L3 21M9.879 9.879a3 3 0 004.242 4.242M3 3l18 18"/>
            </svg>
        </div>

        <h1>Koneksi Sedang Terputus</h1>
        <p>Aplikasi DriverCash tidak dapat terhubung ke server. Pastikan paket data atau Wi-Fi Anda aktif untuk melihat ringkasan keuangan dan mencatat transaksi.</p>

        <div class="badge-notice">
            <span class="pulse-dot"></span>
            Data keuangan Anda tetap aman tersimpan di cloud
        </div>

        <button onclick="handleReload()" class="btn-reload" id="reloadBtn">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            <span>Coba Hubungkan Kembali</span>
        </button>

        <div class="logo-footer">
            Driver<span style="color:#10B981;font-weight:bold;">Cash</span> PWA &bull; Online Driver Finance
        </div>
    </div>

    <script>
        function handleReload() {
            const btn = document.getElementById('reloadBtn');
            btn.innerHTML = 'Menghubungkan...';
            btn.style.opacity = '0.7';
            setTimeout(() => {
                window.location.reload();
            }, 300);
        }

        // Auto reload saat koneksi kembali aktif
        window.addEventListener('online', function() {
            window.location.reload();
        });
    </script>
</body>
</html>

