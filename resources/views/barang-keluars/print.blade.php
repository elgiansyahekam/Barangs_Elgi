<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Barang Keluar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #222;
            margin: 0;
            padding: 20px;
        }
        .receipt {
            max-width: 480px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .receipt h2 {
            margin-top: 0;
            font-size: 20px;
            text-align: center;
        }
        .receipt .meta,
        .receipt .items {
            margin-top: 16px;
        }
        .receipt .meta dt,
        .receipt .meta dd {
            display: inline-block;
            width: 50%;
            margin: 0;
            line-height: 1.6;
        }
        .receipt .items table {
            width: 100%;
            border-collapse: collapse;
        }
        .receipt .items th,
        .receipt .items td {
            padding: 8px 0;
            text-align: left;
        }
        .receipt .items th {
            border-bottom: 1px dashed #ccc;
            font-weight: bold;
        }
        .receipt .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            color: #555;
        }
        @media print {
            body {
                padding: 0;
            }
            .receipt {
                border: none;
                border-radius: 0;
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt">
        <h2>Struk Barang Keluar</h2>

        <dl class="meta">
            <dt>Tanggal</dt>
            <dd>{{ $barangKeluar->created_at->format('d M Y H:i') }}</dd>
            <dt>Teknisi</dt>
            <dd>{{ $barangKeluar->teknisi->name ?? '-' }}</dd>
            <dt>Keterangan</dt>
            <dd>{{ $barangKeluar->keterangan ?? '-' }}</dd>
        </dl>

        <div class="items">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $barangKeluar->barang->kode_barang }} - {{ $barangKeluar->barang->nama_barang }}</td>
                        <td>{{ $barangKeluar->jumlah }} {{ $barangKeluar->barang->satuan }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="footer">
            <p>Terima kasih telah menggunakan sistem inventaris.</p>
            <p>Struk ini dicetak otomatis untuk arsip.</p>
        </div>
    </div>
</body>
</html>
