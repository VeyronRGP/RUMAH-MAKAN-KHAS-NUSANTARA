<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice INV-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }} | RUMAH MAKAN KHAS NUSANTARA</title>
    <style>
        :root {
            --brand: #d46a35;
            --ink: #302b27;
            --muted: #716a64;
            --line: #e8e1da;
            --paper: #ffffff;
            --soft: #fff8f2;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 32px 16px;
            background: #f4f1ed;
            color: var(--ink);
            font: 14px/1.55 Arial, Helvetica, sans-serif;
        }
        .invoice {
            width: min(900px, 100%);
            margin: 0 auto;
            padding: 42px 48px;
            background: var(--paper);
            box-shadow: 0 8px 30px rgba(48, 43, 39, .09);
        }
        .toolbar {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            width: min(900px, 100%);
            margin: 0 auto 14px;
        }
        .button {
            display: inline-block;
            padding: 10px 16px;
            border: 0;
            border-radius: 4px;
            background: var(--brand);
            color: #fff;
            cursor: pointer;
            font-weight: 700;
            text-decoration: none;
        }
        .button-secondary { background: #55504b; }
        .heading {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            padding-bottom: 24px;
            border-bottom: 2px solid var(--brand);
        }
        .brand-name {
            margin: 0;
            color: var(--brand);
            font-size: 20px;
            font-weight: 800;
            letter-spacing: .04em;
        }
        .brand-caption { margin: 4px 0 0; color: var(--muted); }
        .invoice-heading { text-align: right; }
        .invoice-heading h1 { margin: 0; font-size: 28px; letter-spacing: .04em; }
        .invoice-number { margin: 4px 0; color: var(--brand); font-weight: 700; }
        .muted { color: var(--muted); }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin: 26px 0;
        }
        .info-card {
            padding: 17px 18px;
            border: 1px solid var(--line);
            border-radius: 5px;
        }
        .info-card h2 { margin: 0 0 10px; font-size: 13px; color: var(--brand); text-transform: uppercase; letter-spacing: .06em; }
        .info-card p { margin: 3px 0; }
        .status {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 20px;
            background: #e8f5eb;
            color: #26713a;
            font-size: 12px;
            font-weight: 700;
        }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        th {
            padding: 11px 10px;
            background: var(--soft);
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        td { padding: 12px 10px; border-bottom: 1px solid var(--line); vertical-align: top; }
        .number, .qty { text-align: center; }
        .money { text-align: right; white-space: nowrap; }
        .product-name { font-weight: 700; }
        .totals { width: min(360px, 100%); margin: 18px 0 0 auto; }
        .totals td { padding: 8px 10px; border: 0; }
        .totals .grand-total td {
            padding-top: 12px;
            border-top: 2px solid var(--brand);
            color: var(--brand);
            font-size: 17px;
            font-weight: 800;
        }
        .note {
            margin-top: 32px;
            padding-top: 15px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            text-align: center;
        }
        @media (max-width: 600px) {
            body { padding: 12px 8px; }
            .invoice { padding: 24px 16px; }
            .heading { flex-direction: column; }
            .invoice-heading { text-align: left; }
            .info-grid { grid-template-columns: 1fr; }
            th, td { padding: 9px 6px; font-size: 12px; }
        }
        @media print {
            @page { size: A4; margin: 14mm; }
            body { padding: 0; background: #fff; font-size: 11px; }
            .toolbar { display: none !important; }
            .invoice { width: 100%; margin: 0; padding: 0; box-shadow: none; }
            .info-card, tr, .totals { break-inside: avoid; }
            a { color: inherit; text-decoration: none; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    @php
        $subtotal = 0;
        foreach ($order->orderItems as $invoiceItem) {
            $subtotal += (float) $invoiceItem->harga * (int) $invoiceItem->quantity;
        }
        $ongkir = (float) ($order->biaya_ongkir ?? 0);
        $totalBayar = $subtotal + $ongkir;
        $pelanggan = optional($order->customer)->user;
        $statusPembayaran = match (strtolower((string) $order->status)) {
            'paid' => 'Sudah dibayar',
            'kirim' => 'Dalam pengiriman',
            'selesai' => 'Selesai',
            'pending' => 'Menunggu pembayaran',
            default => $order->status ?: 'Tidak tersedia',
        };
    @endphp

    <div class="toolbar no-print">
        <a class="button button-secondary" href="{{ route('order.history') }}">Kembali ke Riwayat</a>
        <button class="button" type="button" onclick="window.print()">Cetak Invoice</button>
    </div>

    <main class="invoice">
        <header class="heading">
            <div>
                <p class="brand-name">RUMAH MAKAN KHAS NUSANTARA</p>
                <p class="brand-caption">Invoice pesanan pelanggan</p>
            </div>
            <div class="invoice-heading">
                <h1>INVOICE</h1>
                <p class="invoice-number">INV-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                <p class="muted">No. Pesanan: #{{ $order->id }}</p>
            </div>
        </header>

        <section class="info-grid">
            <div class="info-card">
                <h2>Informasi Pelanggan</h2>
                <p><strong>{{ optional($pelanggan)->nama ?? 'Pelanggan' }}</strong></p>
                @if (optional($pelanggan)->email)
                    <p>{{ $pelanggan->email }}</p>
                @endif
                @if (optional($pelanggan)->hp)
                    <p>{{ $pelanggan->hp }}</p>
                @endif
                <p>{{ $order->alamat ?: 'Alamat tidak tersedia' }}</p>
                @if ($order->pos)
                    <p>Kode pos: {{ $order->pos }}</p>
                @endif
            </div>

            <div class="info-card">
                <h2>Informasi Pesanan</h2>
                <p>Tanggal: <strong>{{ optional($order->created_at)->format('d M Y, H:i') ?? '-' }}</strong></p>
                <p>Status: <span class="status">{{ $statusPembayaran }}</span></p>
                @if ($order->kurir || $order->layanan_ongkir)
                    <p>Pengiriman: {{ trim(($order->kurir ?? '') . ' ' . ($order->layanan_ongkir ?? '')) }}</p>
                @endif
                @if ($order->noresi)
                    <p>No. resi: {{ $order->noresi }}</p>
                @endif
                @if ($order->estimasi_ongkir)
                    <p>Estimasi: {{ $order->estimasi_ongkir }} hari</p>
                @endif
                @if ($order->total_berat)
                    <p>Total berat: {{ number_format((float) $order->total_berat, 0, ',', '.') }} gram</p>
                @endif
            </div>
        </section>

        <table>
            <thead>
                <tr>
                    <th class="number">No.</th>
                    <th>Produk</th>
                    <th class="money">Harga</th>
                    <th class="qty">Qty</th>
                    <th class="money">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($order->orderItems as $item)
                    <tr>
                        <td class="number">{{ $loop->iteration }}</td>
                        <td>
                            <span class="product-name">{{ optional($item->produk)->nama_produk ?? 'Produk tidak tersedia' }}</span>
                            @if (optional(optional($item->produk)->kategori)->nama_kategori)
                                <br><span class="muted">{{ $item->produk->kategori->nama_kategori }}</span>
                            @endif
                        </td>
                        <td class="money">Rp {{ number_format((float) $item->harga, 0, ',', '.') }}</td>
                        <td class="qty">{{ $item->quantity }}</td>
                        <td class="money">Rp {{ number_format((float) $item->harga * (int) $item->quantity, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">Tidak ada item produk pada pesanan ini.</td></tr>
                @endforelse
            </tbody>
        </table>

        <table class="totals">
            <tbody>
                <tr>
                    <td>Subtotal produk</td>
                    <td class="money">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Ongkos kirim</td>
                    <td class="money">Rp {{ number_format($ongkir, 0, ',', '.') }}</td>
                </tr>
                <tr class="grand-total">
                    <td>Total pembayaran</td>
                    <td class="money">Rp {{ number_format($totalBayar, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <p class="note">Terima kasih telah memesan di RUMAH MAKAN KHAS NUSANTARA.</p>
    </main>
</body>
</html>
