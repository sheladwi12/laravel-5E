<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f8;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 28px;
        }
        .logout-btn {
            background: #dc3545;
            color: #fff;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            float: right;
        }
        .logout-btn:hover {
            background: #c82333;
        }
        .success {
            color: green;
            margin-bottom: 15px;
            clear: both;
        }
        .add-btn {
            background: #007bff;
            color: #fff;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: 15px;
        }
        .add-btn:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: #fff;
        }
        tr:hover {
            background: #f1f1f1;
        }
        .actions button {
            padding: 6px 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            color: #fff;
            margin-right: 5px;
        }
        .edit-btn {
            background: #28a745;
        }
        .edit-btn:hover {
            background: #218838;
        }
        .delete-btn {
            background: #dc3545;
        }
        .delete-btn:hover {
            background: #c82333;
        }

        /* Responsive untuk mobile */
        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }
            table, thead, tbody, th, td, tr {
                display: block;
            }
            th {
                text-align: right;
            }
            td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }
            td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                padding-left: 0;
                font-weight: bold;
                text-align: left;
            }
            .actions button {
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Selamat datang, {{ Auth::user()->username }}!</h1>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('mahasiswa.create') }}">
            <button class="add-btn">Tambah Mahasiswa</button>
        </a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswas as $mhs)
                <tr>
                    <td data-label="No">{{ $loop->iteration }}</td>
                    <td data-label="NIM">{{ $mhs->nim }}</td>
                    <td data-label="Nama">{{ $mhs->nama }}</td>
                    <td data-label="Jurusan">{{ $mhs->jurusan }}</td>
                    <td data-label="Email">{{ $mhs->email }}</td>
                    <td data-label="Aksi" class="actions">
                        <a href="{{ route('mahasiswa.edit', $mhs->id) }}">
                            <button type="button" class="edit-btn">Edit</button>
                        </a>
                        <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn" onclick="return confirm('Yakin ingin dihapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Belum ada data mahasiswa</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
