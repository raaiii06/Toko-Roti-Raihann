<!DOCTYPE html>
<html lang="id">
<head>
    <base href="{{ asset('assets') }}/">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Penjualan - VeeSweet</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">

    <h2>Daftar Penjualan</h2>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pembeli</th>
                <th>Produk</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>
                        @foreach ($order->items as $item)
                            {{ $item->product->name }} x {{ $item->quantity }}<br>
                        @endforeach
                    </td>
                    <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada penjualan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>

</div>
</body>
</html>