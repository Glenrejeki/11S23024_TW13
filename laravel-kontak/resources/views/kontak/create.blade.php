<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Kontak</title>
</head>
<body>
    <h1>Form Kontak</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li> {{-- otomatis di-escape, aman dari XSS --}}
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kontak.store') }}" method="POST">
        @csrf {{-- proteksi CSRF --}}

        <label>Nama</label><br>
        <input type="text" name="nama" value="{{ old('nama') }}" required maxlength="100"><br><br>

        <label>Email</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required maxlength="100"><br><br>

        <label>Telepon</label><br>
        <input type="text" name="telepon" value="{{ old('telepon') }}" pattern="[0-9+ ]*" maxlength="20"><br><br>

        <label>Pesan</label><br>
        <textarea name="pesan" required>{{ old('pesan') }}</textarea><br><br>

        <button type="submit">Kirim</button>
    </form>

    <br>
    <a href="{{ route('kontak.index') }}">Lihat daftar kontak</a>
</body>
</html>
