
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori - VeeSweet</title>

    <base href="{{ asset('assets') }}/">

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Kategori Kue</h2>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Kategori</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ $category->name }}"
                required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea
                name="description"
                class="form-control">{{ $category->description }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Kategori
        </button>

    </form>

</div>

</body>
</html>
