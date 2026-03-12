<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.5;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background: #f9f9f9;
        }
        .email-content {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #3d5a47 0%, #2a4237 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .body {
            padding: 30px;
        }
        .order-info {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .order-info p {
            margin: 8px 0;
            font-size: 14px;
        }
        .order-info strong {
            display: inline-block;
            width: 120px;
        }
        .items-list {
            margin: 20px 0;
        }
        .item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .item:last-child {
            border-bottom: none;
        }
        .cta-button {
            display: inline-block;
            background: #3d5a47;
            color: white;
            padding: 12px 30px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            margin: 20px 0;
        }
        .footer {
            background: #f5f5f5;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #999;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="email-content">
            <!-- Header -->
            <div class="header">
                <h1>📖 KamarBaca</h1>
                <p>Survei Kepuasan Pembeli</p>
            </div>

            <!-- Body -->
            <div class="body">
                <p>Halo <strong>{{ $customer->name }}</strong>,</p>

                <p>Terima kasih telah mempercayai KamarBaca! Kami ingin mengetahui pengalaman Anda dalam berbelanja bersama kami.</p>

                <p>Pesanan Anda telah kami terima dan kami menghargai setiap detail. Bantuan Anda dalam mengisi survei singkat ini akan sangat membantu kami meningkatkan layanan.</p>

                <div class="order-info">
                    <p><strong>Order ID:</strong> #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
                    <p><strong>Tanggal:</strong> {{ $order->created_at->locale('id')->format('d F Y') }}</p>
                    <p><strong>Total:</strong> Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
                </div>

                <h3>Buku yang Anda Beli:</h3>
                <div class="items-list">
                    @foreach ($items as $item)
                        <div class="item">
                            <strong>{{ $item->book->title }}</strong><br>
                            <small>Jumlah: {{ $item->quantity }} | Harga: Rp{{ number_format($item->price, 0, ',', '.') }}</small>
                        </div>
                    @endforeach
                </div>

                <p>Kami menghargai waktu Anda. Mohon luangkan beberapa menit untuk membantu kami menjadi lebih baik.</p>

                <center>
                    <a href="{{ config('app.url') }}/survei?order={{ $order->id }}" class="cta-button">
                        ✍️ Isi Survei Sekarang
                    </a>
                </center>

                <p>Jika Anda memiliki pertanyaan atau keluhan, jangan ragu untuk menghubungi tim dukungan kami.</p>

                <p>
                    Terima kasih,<br>
                    <strong>Tim KamarBaca</strong>
                </p>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p>© 2026 KamarBaca. Semua hak cipta dilindungi.</p>
                <p>Email ini dikirim ke {{ $customer->email }}</p>
            </div>
        </div>
    </div>
</body>
</html>
