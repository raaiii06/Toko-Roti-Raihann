
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk - VeeSweet</title>

    <base href="{{ asset('assets') }}/">

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Detail Produk Kue</h2>

    <div class="card p-4">

        <h3>{{ $product->name }}</h3>

        <p>
            <strong>Deskripsi:</strong>
            {{ $product->description }}
        </p>

        <p>
            <strong>Harga:</strong>
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </p>

        <p>
            <strong>Stok:</strong>
            {{ $product->stock }}
        </p>

        <p>
            <strong>Kategori:</strong>
            {{ $product->category->name ?? '-' }}
        </p>

        <a href="{{ route('products.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </div>

</div>

</body>
</html>
