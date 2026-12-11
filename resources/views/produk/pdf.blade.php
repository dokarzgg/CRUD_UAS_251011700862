<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Produk Toko</title>
    <style>
        @page {
            margin: 18mm 14mm;
        }
        body {
            font-family: "DejaVu Sans", Arial, sans-serif;
            font-size: 10.5px;
            color: #222925;
            line-height: 1.45;
        }
        .header-box {
            border-bottom: 2px solid #1B3B2B;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header-title {
            font-size: 17px;
            font-weight: bold;
            color: #1B3B2B;
            margin: 0 0 3px 0;
        }
        .header-subtitle {
            font-size: 10px;
            color: #525C56;
            margin: 0;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .meta-table td {
            font-size: 10px;
            color: #525C56;
            padding: 2px 0;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .summary-table td {
            width: 33.33%;
            background-color: #F2ECE1;
            border: 1px solid #DFD7C8;
            padding: 8px 10px;
        }
        .summary-label {
            font-size: 9px;
            color: #525C56;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .summary-value {
            font-size: 13px;
            font-weight: bold;
            color: #1B3B2B;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th {
            background-color: #1B3B2B;
            color: #FFFFFF;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #1B3B2B;
            font-size: 10px;
        }
        .data-table td {
            padding: 6px 8px;
            border: 1px solid #DFD7C8;
            vertical-align: middle;
        }
        .data-table tr:nth-child(even) td {
            background-color: #FAF7F2;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .thumb-img {
            width: 42px;
            height: 32px;
            border: 1px solid #DFD7C8;
        }
        .status-text {
            font-weight: bold;
            font-size: 9.5px;
        }
        .status-success {
            color: #1E6F4B;
        }
        .status-warning {
            color: #854D0E;
        }
        .status-danger {
            color: #B42318;
        }
        .footer-note {
            margin-top: 16px;
            font-size: 9.5px;
            color: #525C56;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header-box">
        <div class="header-title">LAPORAN DATA PRODUK TOKO</div>
        <div class="header-subtitle">Toko SerbaAda | Proyek UAS Rekayasa Web - Sistem Informasi S-1, Universitas Pamulang (NIM: 251011700862)</div>
    </div>

    <table class="meta-table">
        <tr>
            <td><strong>Tanggal Cetak:</strong> {{ $tanggalCetak }} WIB</td>
            <td class="text-right"><strong>Sumber Data:</strong> Inventaris Toko SerbaAda</td>
        </tr>
    </table>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Jenis Produk</div>
                <div class="summary-value">{{ $totalProduk }} Produk</div>
            </td>
            <td>
                <div class="summary-label">Total Unit Stok</div>
                <div class="summary-value">{{ number_format($totalStok, 0, ',', '.') }} Unit</div>
            </td>
            <td>
                <div class="summary-label">Total Nilai Inventaris</div>
                <div class="summary-value">Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th style="width: 74px;">ID Produk</th>
                @if ($canEmbedImages)
                    <th class="text-center" style="width: 56px;">Gambar</th>
                @endif
                <th>Nama Produk</th>
                <th style="width: 115px;">Kategori</th>
                <th class="text-right" style="width: 105px;">Harga</th>
                <th class="text-center" style="width: 52px;">Stok</th>
                <th class="text-center" style="width: 82px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produks as $index => $produk)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $produk->kode_produk }}</td>
                    @if ($canEmbedImages)
                        <td class="text-center">
                            @if ($produk->gambar_absolute_path)
                                <img src="{{ $produk->gambar_absolute_path }}" alt="{{ $produk->nama_produk }}" class="thumb-img">
                            @else
                                <span>-</span>
                            @endif
                        </td>
                    @endif
                    <td>{{ $produk->nama_produk }}</td>
                    <td>{{ $produk->kategori }}</td>
                    <td class="text-right">{{ $produk->harga_rupiah }}</td>
                    <td class="text-center">{{ $produk->stok }}</td>
                    <td class="text-center">
                        <span class="status-text status-{{ $produk->status_stok['tone'] }}">
                            {{ $produk->status_stok['label'] }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $canEmbedImages ? 8 : 7 }}" class="text-center" style="padding: 16px;">
                        Belum ada data produk yang tercatat di database.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-note">
        Dicetak otomatis dari Panel Admin Toko SerbaAda (crud_uas_251011700862).
    </div>
</body>
</html>
