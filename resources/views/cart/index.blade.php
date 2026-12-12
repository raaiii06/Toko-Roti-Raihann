<!DOCTYPE html>
<html lang="id">
<head>
    <base href="{{ asset('assets') }}/">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Keranjang - VeeSweet</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">

    <h2>Keranjang Belanja</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $cart[$product->id] }}</td>
                    <td>Rp {{ number_format($product->price * $cart[$product->id], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Keranjang masih kosong.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h4 class="text-end">Total: Rp {{ number_format($total, 0, ',', '.') }}</h4>
    @if (count($products) > 0)
    <form action="{{ route('cart.checkout') }}" method="POST" class="text-end mb-3">
        @csrf
        <button type="submit" class="btn btn-primary">Checkout</button>
    </form>
@endif

    <a href="{{ route('products.index') }}" class="btn btn-secondary">Lanjut Belanja</a>

</div>
</body>
</html>