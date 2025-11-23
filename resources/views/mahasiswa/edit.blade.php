<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <style>
        body { font-family: Arial; background:#f4f7f8; margin:0; padding:0; }
        .container { max-width:500px; margin:40px auto; padding:20px; background:#fff; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.1);}
        h1 { text-align:center; margin-bottom:20px;}
        label { display:block; margin-bottom:6px; font-weight:bold; }
        input { width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:8px;}
        button { padding:12px 20px; border:none; border-radius:8px; background:#28a745; color:#fff; cursor:pointer; }
        button:hover { background:#218838; }
        .error { color:red; font-size:13px; margin-bottom:10px; }
        .back { margin-bottom:15px; display:inline-block; text-decoration:none; color:#007bff;}
        .back:hover { text-decoration:underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Mahasiswa</h1>
        <a href="{{ route('dashboard') }}" class="back">&laquo; Kembali ke Dashboard</a>

        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>NIM</label>
            <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}">
            @error('nim') <span class="error">{{ $message }}</span> @enderror

            <label>Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}">
            @error('nama') <span class="error">{{ $message }}</span> @enderror

            <label>Jurusan</label>
            <input type="text" name="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan) }}">
            @error('jurusan') <span class="error">{{ $message }}</span> @enderror

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $mahasiswa->email) }}">
            @error('email') <span class="error">{{ $message }}</span> @enderror

            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>
