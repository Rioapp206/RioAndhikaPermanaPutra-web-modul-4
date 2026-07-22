<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Edit Data Mahasiswa</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input
                type="text"
                name="nim"
                class="form-control"
                value="{{ $mahasiswa->nim }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input
                type="text"
                name="nama"
                class="form-control"
                value="{{ $mahasiswa->nama }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <input
                type="text"
                name="jurusan"
                class="form-control"
                value="{{ $mahasiswa->jurusan }}">
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>