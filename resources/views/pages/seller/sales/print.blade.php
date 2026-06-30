<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #TRX-{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }} | Kopi Miring</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            background: #f5f5f5;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .action-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            width: 320px;
        }

        .btn {
            flex: 1;
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        .btn-print { background: #3d1c02; color: white; }
        .btn-back  { background: #f0e8d8; color: #3d1c02; }
        .btn:hover { opacity: 0.85; }

        /* === Thermal Receipt === */
        .receipt {
            width: 320px;
            background: white;
            padding: 20px 16px;
            border-radius: 4px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.12);
            position: relative;
        }
        /* Torn edge top */
        .receipt::before {
            content: '';
            display: block;
            height: 6px;
            background:
                radial-gradient(circle at 10px -3px, transparent 5px, #f5f5f5 6px) 0 0 / 20px 10px repeat-x,
                radial-gradient(circle at 10px 13px, transparent 5px, white 6px) 0 0 / 20px 10px repeat-x;
            background-color: white;
            margin: -20px -16px 16px;
        }
        /* Torn edge bottom */
        .receipt::after {
            content: '';
            display: block;
            height: 6px;
            background:
                radial-gradient(circle at 10px 13px, transparent 5px, #f5f5f5 6px) 0 0 / 20px 10px repeat-x;
            background-color: white;
            margin: 16px -16px -20px;
        }

        .receipt-header { text-align: center; margin-bottom: 12px; }
        .receipt-header .brand { font-size: 20px; font-weight: 900; letter-spacing: 2px; color: #3d1c02; }
        .receipt-header .tagline { font-size: 10px; color: #888; margin-top: 2px; }
        .receipt-header .trx-id { font-size: 11px; font-weight: 700; margin-top: 8px; color: #3d1c02; }

        .divider { border: none; border-top: 1px dashed #ccc; margin: 10px 0; }
        .divider-solid { border: none; border-top: 1px solid #3d1c02; margin: 10px 0; }

        .meta-row { display: flex; justify-content: space-between; margin-bottom: 4px; font-size: 11px; }
        .meta-row .label { color: #888; }
        .meta-row .value { color: #222; font-weight: 600; }

        .items-table { width: 100%; border-collapse: collapse; margin: 8px 0; }
        .items-table th { font-size: 10px; color: #888; text-transform: uppercase; text-align: left; padding: 3px 0; }
        .items-table th:last-child, .items-table td:last-child { text-align: right; }
        .items-table td { font-size: 11px; padding: 5px 0; border-bottom: 1px dashed #eee; vertical-align: top; }
        .item-name { font-weight: 600; color: #222; }
        .item-sub { font-size: 10px; color: #888; }

        .total-section { margin-top: 8px; }
        .total-row { display: flex; justify-content: space-between; font-size: 11px; margin: 3px 0; }
        .total-row.grand { font-size: 14px; font-weight: 900; color: #3d1c02; margin-top: 8px; }

        .status-badge {
            text-align: center;
            margin: 10px 0;
            padding: 5px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
        }
        .status-paid { background: #e6f4ea; color: #137333; }
        .status-recorded { background: #FEF7E0; color: #b06000; }

        .receipt-footer { text-align: center; margin-top: 12px; }
        .receipt-footer p { font-size: 10px; color: #aaa; line-height: 1.6; }
        .receipt-footer .thank-you { font-size: 13px; font-weight: 700; color: #3d1c02; }

        /* === Print Media === */
        @media print {
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            body { background: white; padding: 0; }
            .action-bar { display: none; }
            .receipt {
                box-shadow: none;
                border-radius: 0;
                width: 80mm;
                margin: 0 auto;
            }
            .receipt::before, .receipt::after { display: none; }
        }
    </style>
</head>
<body>

    {{-- Action Bar (hidden on print) --}}
    <div class="action-bar">
        <a href="{{ route('seller.sales.history') }}" class="btn btn-back">← Kembali</a>
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Struk</button>
    </div>

    {{-- Thermal Receipt --}}
    <div class="receipt">

        {{-- Header --}}
        <div class="receipt-header">
            <div class="brand">KOPI MIRING</div>
            <div class="tagline">Artisan Roastery & Distribution</div>
            <div class="trx-id">#TRX-{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</div>
        </div>

        <hr class="divider-solid">

        {{-- Metadata --}}
        <div class="meta-row">
            <span class="label">Seller</span>
            <span class="value">{{ $sale->seller->name }}</span>
        </div>
        <div class="meta-row">
            <span class="label">Tanggal</span>
            <span class="value">{{ $sale->sale_date->format('d/m/Y') }}</span>
        </div>
        <div class="meta-row">
            <span class="label">Waktu Cetak</span>
            <span class="value">{{ now()->format('H:i') }} WIB</span>
        </div>

        <hr class="divider">

        {{-- Items Table --}}
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->details as $detail)
                <tr>
                    <td>
                        <div class="item-name">{{ $detail->variant->product->name ?? '-' }}</div>
                        <div class="item-sub">{{ $detail->variant->weight_grams }}g &times; Rp {{ number_format($detail->subtotal / max(1, $detail->quantity), 0, ',', '.') }}</div>
                    </td>
                    <td style="text-align:center;">{{ $detail->quantity }}</td>
                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <hr class="divider">

        {{-- Total --}}
        <div class="total-section">
            <div class="total-row">
                <span>Subtotal ({{ $sale->details->sum('quantity') }} item)</span>
                <span>Rp {{ number_format($sale->total_price, 0, ',', '.') }}</span>
            </div>
            <div class="total-row grand">
                <span>TOTAL</span>
                <span>Rp {{ number_format($sale->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <hr class="divider">

        {{-- Status --}}
        @php $statusVal = $sale->status->value; @endphp
        <div class="status-badge {{ $statusVal === 'paid' ? 'status-paid' : 'status-recorded' }}">
            {{ $statusVal === 'paid' ? '✓ PENJUALAN TERVERIFIKASI' : '⏳ MENUNGGU VERIFIKASI' }}
        </div>

        @if($sale->notes)
        <hr class="divider">
        <div style="font-size:10px; color:#888; text-align:center; font-style:italic;">{{ $sale->notes }}</div>
        @endif

        {{-- Footer --}}
        <hr class="divider-solid">
        <div class="receipt-footer">
            <p class="thank-you">Terima Kasih!</p>
            <p>Simpan struk ini sebagai bukti<br>transaksi resmi Kopi Miring.</p>
            <p style="margin-top:8px; font-size:9px;">kopimiring.com | support@kopimiring.com</p>
        </div>

    </div>

</body>
</html>
