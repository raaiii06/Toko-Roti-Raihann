<!DOCTYPE html>
<html lang="id">
<head>
    <base href="{{ asset('assets') }}/">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VeeSweet - Katalog Produk</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <div class="container-fluid about py-5">
        <div class="container">

            {{-- Bar atas: menu menyesuaikan status login dan role --}}
            <div class="text-end mb-3">

                @guest
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm">Register</a>
                @endguest

                @auth
                    <a href="{{ route('profile.edit') }}" class="me-2">Halo, {{ auth()->user()->name }}</a>

                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('cart.index') }}" class="btn btn-success btn-sm">Keranjang</a>
                        <a href="{{ route('products.create') }}" class="btn btn-success btn-sm">Tambah Produk</a>
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-sm">Kategori</a>
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">Penjualan</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                    </form>
                @endauth

            </div>

            <div class="section-title position-relative text-center mx-auto mb-5 pb-3"
                 style="max-width: 600px;">

                <h2 class="text-primary font-secondary">
                    VeeSweet
                </h2>

                <h1 class="display-4 text-uppercase">
                    Our Cake Collection
                </h1>

            </div>

            {{-- Pesan sukses / error --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            {{-- Form pencarian (GET) --}}
            <form action="{{ route('products.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari produk..."
                           value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </form>

            <div class="row g-3">

                @forelse ($products as $product)

                    <div class="col-lg-6">

                        <div class="d-flex h-100">

                            <div class="flex-shrink-0">

                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         style="width: 150px; height: 150px; object-fit: cover;">
                                @endif

                                <h4 class="bg-dark text-primary p-2 m-0">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </h4>

                            </div>

                            <div class="d-flex flex-column justify-content-center text-start bg-secondary border-inner px-4">

                                <h5 class="text-uppercase">
                                    {{ $product->name }}
                                </h5>

                                <span>
                                    {{ $product->description }}
                                </span>

                                <div class="mt-3">

                                    {{-- Semua orang --}}
                                    <a href="{{ route('products.show', $product->id) }}"
                                       class="btn btn-info btn-sm">Detail</a>

                                    {{-- Hanya admin --}}
                                    @auth
                                        @if (auth()->user()->role === 'admin')
                                            <a href="{{ route('products.edit', $product->id) }}"
                                               class="btn btn-warning btn-sm">Edit</a>

                                            <form action="{{ route('products.destroy', $product->id) }}"
                                                  method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    @endauth

                                    {{-- Tamu dan pengunjung (bukan admin) --}}
                                    @if (!auth()->check() || auth()->user()->role !== 'admin')
                                        <form action="{{ route('cart.add', $product->id) }}"
                                              method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">+ Keranjang</button>
                                        </form>
                                    @endif

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12 text-center">
                        <h4>Belum ada produk tersedia.</h4>
                    </div>

                @endforelse

            </div>

        </div>
    </div>

</body>
</html>