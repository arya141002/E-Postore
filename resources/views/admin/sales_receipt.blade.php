<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota {{ $sale->invoice_number }}</title>
    <style>
        @page {
            size: 58mm auto;
            margin: 2mm;
        }
        body {
            width: 54mm;
            margin: 0 auto;
            font-family: "Courier New", monospace;
            font-size: 11px;
            line-height: 1.35;
            color: #000;
        }
        .center { text-align: center; }
        .row {
            display: flex;
            justify-content: space-between;
            gap: 8px;
        }
        .separator {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }
        .item { margin-bottom: 4px; }
        .muted { color: #333; }
        .mt-1 { margin-top: 4px; }
        .mt-2 { margin-top: 8px; }
        .bold { font-weight: 700; }
    </style>
</head>
<body onload="window.print()">
    <div class="center bold">{{ config('app.name', 'E-Postore') }}</div>
    <div class="center">Struk Pembelian</div>
    <div class="separator"></div>

    <div>No. {{ $sale->invoice_number }}</div>
    <div>{{ \Illuminate\Support\Carbon::parse($sale->sale_date)->format('d-m-Y H:i:s') }}</div>
    <div>Kasir: {{ $sale->user?->name ?? '-' }}</div>
    <div>Member: {{ $sale->member?->name ?? '-' }}</div>
    <div>Metode: {{ strtoupper($sale->payment_method) }}</div>
    <div class="separator"></div>

    @foreach($details as $detail)
        <div class="item">
            <div>{{ $detail->product_name }}</div>
            <div class="row muted">
                <span>{{ $detail->quantity }} x {{ number_format((float) $detail->price, 0, ',', '.') }}</span>
                <span>{{ number_format((float) $detail->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
    @endforeach

    <div class="separator"></div>
    <div class="row"><span>Subtotal</span><span>{{ number_format($subtotal, 0, ',', '.') }}</span></div>
    <div class="row"><span>Diskon Manual</span><span>{{ number_format((float) $sale->manual_discount, 0, ',', '.') }}</span></div>
    <div class="row"><span>Diskon Poin</span><span>{{ number_format((float) $sale->point_discount_amount, 0, ',', '.') }}</span></div>
    <div class="row"><span>Diskon</span><span>{{ number_format($discount, 0, ',', '.') }}</span></div>
    <div class="row bold"><span>Total</span><span>{{ number_format($total, 0, ',', '.') }}</span></div>
    <div class="row"><span>Bayar</span><span>{{ number_format((float) $sale->paid_amount, 0, ',', '.') }}</span></div>
    <div class="row"><span>Kembali</span><span>{{ number_format((float) $sale->change_amount, 0, ',', '.') }}</span></div>
    <div class="row"><span>Poin Dipakai</span><span>{{ number_format((int) $sale->points_redeemed, 0, ',', '.') }}</span></div>
    <div class="row"><span>Poin Didapat</span><span>{{ number_format((int) $sale->points_earned, 0, ',', '.') }}</span></div>
    <div class="row"><span>Sisa Poin</span><span>{{ number_format((int) ($sale->member?->points ?? 0), 0, ',', '.') }}</span></div>
    <div class="separator"></div>
    <div class="center mt-2">Terima kasih</div>
</body>
</html>
