
<!DOCTYPE html>
<html lang="id">
<head>
    <base href="{{ asset('assets') }}/">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VeeSweet - Kategori</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <div class="container-fluid about py-5">
        <div class="container">

            <div class="section-title position-relative text-center mx-auto mb-5 pb-3"
                 style="max-width: 600px;">

                <h2 class="text-primary font-secondary">
                    VeeSweet
                </h2>

                <h1 class="display-4 text-uppercase">
                    Our Cake Categories
                </h1>

            </div>

            {{-- Tombol tambah kategori --}}
            <div class="text-end mb-4">
                <a href="{{ route('categories.create') }}"
                   class="btn btn-success">
                    + Tambah Kategori
                </a>
            </div>

            <div class="row g-3">

                @forelse ($categories as $category)

                    <div class="col-lg-6">

                        <div class="d-flex flex-column justify-content-center text-start bg-secondary border-inner p-4">

                            <h5 class="text-uppercase">
                                {{ $category->name }}
                            </h5>

                            <span>
                                {{ $category->description }}
                            </span>

                            <div class="mt-3">

                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="btn btn-primary btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12 text-center">
                        <h4>Belum ada kategori tersedia.</h4>
                    </div>

                @endforelse

            </div>

        </div>
    </div>

</body>
</html>
