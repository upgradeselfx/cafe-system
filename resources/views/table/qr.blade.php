<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>QR Code Meja {{ $table->number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            display: flex; align-items: center; justify-content: center;
            min-height: 100vh; background: #fdf8f0;
        }
        .card {
            background: white; border-radius: 20px; padding: 40px;
            text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            max-width: 380px; width: 100%;
        }
        .cafe-name { color: #d4882a; font-size: 22px; font-weight: bold; margin-bottom: 4px; }
        .table-number {
            font-size: 48px; font-weight: bold; color: #4a2a15;
            margin: 15px 0;
        }
        .scan-text { color: #666; font-size: 14px; margin-bottom: 20px; }
        .qr-container { margin: 20px 0; }
        .qr-container img { width: 200px; height: 200px; }
        .url { font-size: 10px; color: #999; word-break: break-all; margin-top: 15px; }
        .capacity {
            display: inline-block; background: #f0fdf4; color: #059669;
            padding: 4px 16px; border-radius: 20px; font-size: 13px;
            font-weight: bold; margin-bottom: 10px;
        }
        @media print {
            body { background: white; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="cafe-name">☕ Kopi Nusantara</div>
        <div class="capacity">👥 Kapasitas {{ $table->capacity }} orang</div>
        <div class="table-number">Meja {{ $table->number }}</div>
        <p class="scan-text">Scan QR untuk memesan</p>

        <div class="qr-container">
            {!! QrCode::size(200)->generate($url) !!}
        </div>

        <p class="url">{{ $url }}</p>

        <div class="no-print" style="margin-top: 25px;">
            <button onclick="window.print()"
                    style="background: #d4882a; color: white; border: none;
                           padding: 12px 30px; border-radius: 10px; font-size: 15px;
                           cursor: pointer; font-weight: bold;">
                🖨️ Print QR Code
            </button>
        </div>
    </div>
</body>
</html>
