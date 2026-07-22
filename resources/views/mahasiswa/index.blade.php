<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4 text-center">CRUD Data Mahasiswa</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary mb-3">
        + Tambah Mahasiswa
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($mahasiswas as $mahasiswa)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $mahasiswa->nim }}</td>

                <td>{{ $mahasiswa->nama }}</td>

                <td>{{ $mahasiswa->jurusan }}</td>

                <td>

                    <a href="{{ route('mahasiswa.edit',$mahasiswa->id) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('mahasiswa.destroy',$mahasiswa->id) }}" method="POST" style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus data?')">
                            Hapus
                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="5" class="text-center">
                    Belum ada data mahasiswa
                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

</body>
</html>