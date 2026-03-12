<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-left h1 {
            margin: 0;
            font-size: 28px;
        }
        .header-right {
            text-align: right;
        }
        .header-right p {
            margin: 5px 0;
            font-size: 13px;
        }
        .body {
            padding: 30px;
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        .invoice-header h2 {
            margin: 0;
            color: #333;
            font-size: 18px;
        }
        .invoice-meta {
            text-align: right;
            font-size: 13px;
        }
        .customer-info {
            margin-bottom: 30px;
        }
        .customer-info h3 {
            margin: 0 0 10px;
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
        }
        .customer-info p {
            margin: 5px 0;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        th {
            background: #f5f5f5;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #ddd;
            font-size: 13px;
            color: #666;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }
        td:last-child {
            text-align: right;
        }
        .total-row {
            font-weight: 600;
            background: #f9f9f9;
        }
        .summary {
            margin: 30px 0;
            padding: 20px;
            background: #f5f5f5;
            border-radius: 4px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            font-size: 14px;
        }
        .summary-row.total {
            font-weight: 700;
            font-size: 16px;
            color: #3d5a47;
            padding-top: 10px;
            border-top: 2px solid #ddd;
        }
        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        .status.pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status.paid {
            background: #dcfce7;
            color: #166534;
        }
        .status.shipped {
            background: #bfdbfe;
            color: #1e40af;
        }
        .status.completed {
            background: #d1d5db;
            color: #1f2937;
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
                <div class="header-left">
                    <h1>📖 KamarBaca</h1>
                </div>
                <div class="header-right">
                    <p><strong>Invoice</strong></p>
                    <p>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>

            <!-- Body -->
            <div class="body">
                <p>Halo <strong>{{ $customer->name }}</strong>,</p>

                <p>Terima kasih atas pesanan Anda! Berikut adalah detail invoice untuk pembelian Anda.</p>

                <!-- Invoice Header -->
                <div class="invoice-header">
                    <div>
                        <h2>Invoice</h2>
                    </div>
                    <div class="invoice-meta">
                        <p><strong>Status:</strong></p>
                        <p>
                            <span class="status {{ $order->status }}">
                                @if ($order->status === 'pending')
                                    Menunggu Pembayaran
                                @elseif ($order->status === 'paid')
                                    Dibayar
                                @elseif ($order->status === 'shipped')
                                    Dikirim
                                @elseif ($order->status === 'completed')
                                    Selesai
                                @else
                                    {{ $order->status }}
                                @endif
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="customer-info">
                    <h3>Informasi Pelanggan</h3>
                    <p>{{ $customer->name }}</p>
                    <p>{{ $customer->email }}</p>
                    <p><strong>Tanggal Pesanan:</strong> {{ $order->created_at->locale('id')->format('d F Y H:i') }}</p>
                </div>

                <!-- Items Table -->
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th style="text-align: center;">Qty</th>
                            <th style="text-align: right;">Harga Satuan</th>
                            <th style="text-align: right;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td><strong>{{ $item->book->title }}</strong><br><small style="color: #999;">{{ $item->book->author }}</small></td>
                                <td style="text-align: center;">{{ $item->quantity }}</td>
                                <td style="text-align: right;">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Summary -->
                <div class="summary">
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Pengiriman:</span>
                        <span>Rp7.000</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span>Rp{{ number_format($order->total_price + 7000, 0, ',', '.') }}</span>
                    </div>
                </div>

                <p>Pesanan Anda akan dipersiapkan dan dikirim dalam waktu dekat. Kami akan mengirimkan tracking number saat paket Anda dikirim.</p>

                <p>
                    Terima kasih telah berbelanja di KamarBaca!<br>
                    <strong>Tim KamarBaca</strong>
                </p>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p>© 2026 KamarBaca. Semua hak cipta dilindungi.</p>
                <p>Email ini dikirim ke {{ $customer->email }}</p>
                <p>Jika Anda memiliki pertanyaan, hubungi support@kamarbaca.com</p>
            </div>
        </div>
    </div>
</body>
</html>
