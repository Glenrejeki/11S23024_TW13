<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kontak</title>
</head>
<body>
    <h1>Daftar Kontak</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('kontak.create') }}">Tambah Kontak</a>
    <br><br>

    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Pesan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kontaks as $kontak)
                <tr>
                    <td>{{ $kontak->id }}</td>
                    <td>{{ $kontak->nama }}</td>
                    <td>{{ $kontak->email }}</td>
                    <td>{{ $kontak->telepon }}</td>
                    <td>{{ $kontak->pesan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
