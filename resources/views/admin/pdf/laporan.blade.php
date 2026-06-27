<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px solid #1a3c6e; padding-bottom: 15px; }
        .header h1 { color: #1a3c6e; margin: 0 0 5px; font-size: 18px; }
        .header h3 { color: #e87020; margin: 0 0 5px; font-size: 14px; }
        .header p { margin: 3px 0; color: #666; font-size: 11px; }

        .section-title { background-color: #1a3c6e; color: white; padding: 8px 12px; font-size: 13px; font-weight: bold; margin-bottom: 0; }

        table { width: 100%; border-collapse: collapse; }
        th { background-color: #2d5a9e; color: white; padding: 7px 10px; text-align: left; font-size: 11px; }
        td { padding: 6px 10px; border-bottom: 1px solid #eee; font-size: 11px; }
        tr:nth-child(even) { background-color: #f5f7ff; }

        .badge { background-color: #e87020; color: white; padding: 2px 6px; border-radius: 3px; font-size: 10px; }
        .total-row { background-color: #e8f0fe !important; font-weight: bold; color: #1a3c6e; }
        .footer { margin-top: 30px; border-top: 1px solid #ddd; padding-top: 10px; text-align: center; font-size: 10px; color: #999; }
    </style>
</head>
<body>

{{-- HEADER --}}
<div class="header">
    <h1>PT. Karya Manaru Energi</h1>
    <h3>Laporan Data Produk</h3>
    <p>Tanggal Cetak: {{ date('d F Y, H:i') }} WIB</p>
    <p>Total Produk: {{ $products->count() }}</p>
</div>

{{-- TABEL PRODUK --}}
<div class="section-title">Data Produk</div>
<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="25%">Nama Produk</th>
            <th width="15%">Kategori</th>
            <th width="35%">Deskripsi</th>
            <th width="10%">Harga</th>
            <th width="10%">Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $i => $product)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $product->name }}</td>
            <td><span class="badge">{{ $product->category }}</span></td>
            <td>{{ Str::limit($product->description, 60) }}</td>
            <td>
                @if($product->price)
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                @else
                    -
                @endif
            </td>
            <td>{{ $product->created_at->format('d M Y') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center;">Tidak ada data produk.</td>
        </tr>
        @endforelse
        <tr class="total-row">
            <td colspan="5" style="text-align:right;">Total Produk:</td>
            <td>{{ $products->count() }}</td>
        </tr>
    </tbody>
</table>

{{-- FOOTER --}}
<div class="footer">
    <p>Dokumen ini dicetak oleh sistem PT. Karya Manaru Energi &copy; {{ date('Y') }}</p>
</div>

</body>
</html>
