<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <style>
        body { font-family: Arial; background:#f4f7f8; margin:0; padding:0; }
        .container { max-width:500px; margin:40px auto; padding:20px; background:#fff; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.1);}
        h1 { text-align:center; margin-bottom:20px;}
        label { display:block; margin-bottom:6px; font-weight:bold; }
        input { width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:8px;}
        button { padding:12px 20px; border:none; border-radius:8px; background:#007bff; color:#fff; cursor:pointer; }
        button:hover { background:#0056b3; }
        .error { color:red; font-size:13px; margin-bottom:10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tambah Mahasiswa</h1>
        <form action="{{ route('mahasiswa.store') }}" method="POST">
            @csrf
            <label>NIM</label>
            <input type="text" name="nim" value="{{ old('nim') }}">
            @error('nim') <span class="error">{{ $message }}</span> @enderror

            <label>Nama</label>
            <input type="text" name="nama" value="{{ old('nama') }}">
            @error('nama') <span class="error">{{ $message }}</span> @enderror

            <label>Jurusan</label>
            <input type="text" name="jurusan" value="{{ old('jurusan') }}">
            @error('jurusan') <span class="error">{{ $message }}</span> @enderror

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email') <span class="error">{{ $message }}</span> @enderror

            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>
