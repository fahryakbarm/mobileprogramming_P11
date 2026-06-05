<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Product</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        h3 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h3>DATA PRODUK</h3>
    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="25%">Nama Product</th>
                <th width="45%">Deskripsi</th>
                <th width="10%" class="text-center">Stok</th>
                <th width="15%" class="text-right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($product as $p)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->descriptions }}</td>
                <td class="text-center">{{ $p->stock }}</td>
                <td class="text-right">{{ $p->format_price }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data product.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top: 30px; font-size: 11px; text-align: center;">
        <hr>
        Dicetak pada: {{ date('d-m-Y H:i:s') }}
    </div>
</body>
</html>