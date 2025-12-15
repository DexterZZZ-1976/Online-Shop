<!DOCTYPE html>
<html>
<head>
    <title>Invoice {{ $order->invoice_number }}</title>
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; }
        .details { width: 100%; margin-bottom: 20px; }
        .details td { vertical-align: top; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total { font-weight: bold; text-align: right; }
        .paid-stamp {
            color: green; border: 2px solid green; padding: 5px 10px;
            display: inline-block; font-weight: bold; transform: rotate(-10deg);
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>CURVA SUD SHOP</h1>
        <p>Merchandise Resmi Curva Sud Shop<br>
        Sleman, Yogyakarta, ID | WA: +62 812 3456 7890</p>
        <hr>
    </div>

    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="margin:0;">INVOICE PEMBAYARAN</h2>
        <p style="margin:5px;">{{ $order->invoice_number }}</p>
        {{-- Stempel Lunas --}}
        <br>
        <span class="paid-stamp">LUNAS / PAID</span>
    </div>

    <table class="details" style="border: none;">
        <tr style="border: none;">
            <td style="border: none; width: 50%;">
                <strong>Diterbitkan Untuk:</strong><br>
                {{ $order->nama_penerima }}<br>
                {{ $order->no_hp }}<br>
                {{ $order->alamat_lengkap }}
            </td>
            <td style="border: none; width: 50%; text-align: right;">
                <strong>Tanggal Order:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}<br>
                <strong>Metode Pengiriman:</strong> {{ $order->kurir }}<br>
                <strong>Status:</strong> SELESAI
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Ukuran</th>
                <th>Qty</th>
                <th>Harga Satuan</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item->nama_produk }}</td>
                <td>{{ $item->ukuran }}</td>
                <td>{{ $item->jumlah }}</td>
                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="total">Subtotal Barang</td>
                <td>Rp {{ number_format($order->total_harga_barang, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="4" class="total">Ongkos Kirim</td>
                <td>Rp {{ number_format($order->biaya_ongkir, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="4" class="total" style="font-size: 12pt;">GRAND TOTAL</td>
                <td style="font-size: 12pt; font-weight: bold;">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 30px; font-size: 8pt; color: #555;">
        <p>Terima kasih telah berbelanja di Curva Sud Shop. Invoice ini adalah bukti pembayaran yang sah.</p>
    </div>

</body>
</html>