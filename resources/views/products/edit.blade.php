
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - VeeSweet</title>

    <base href="{{ asset('assets') }}/">

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Produk Kue</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="name"
                class="form-control"
                value="{{ $product->name }}" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description"
                class="form-control">{{ $product->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price"
                class="form-control"
                value="{{ $product->price }}" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock"
                class="form-control"
                value="{{ $product->stock }}">
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="category_id" class="form-control">

                <option value="">Pilih Kategori</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="mb-3">
    <label>Gambar Produk</label>

        @if ($product->image)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $product->image) }}"
             alt="{{ $product->name }}"
             style="max-width: 150px;">
        </div>
        @endif

        <input type="file" name="image" class="form-control">
        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Produk
        </button>

        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
