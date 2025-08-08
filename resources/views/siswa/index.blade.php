<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Data Siswa</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7f9;
            margin: 30px;
            color: #333;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        a.btn-tambah {
            display: inline-block;
            margin-bottom: 15px;
            padding: 10px 18px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        a.btn-tambah:hover {
            background-color: #2980b9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #3498db;
            color: white;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background-color: #f9fbfd;
        }
        tr:hover {
            background-color: #eaf2f8;
        }
        /* Style tombol Edit & Hapus */
        a.btn-edit {
            padding: 6px 12px;
            background-color: #27ae60;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            margin-right: 5px;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }
        a.btn-edit:hover {
            background-color: #1e8449;
        }
        button.btn-hapus {
            padding: 6px 12px;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }
        button.btn-hapus:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <h2>Data Siswa</h2>
    <a href="{{ route('siswa.create') }}" class="btn-tambah">+ Tambah Siswa</a>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>Kelas</th><th>Jurusan</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $siswa)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $siswa->nama }}</td>
                <td>{{ $siswa->kelas }}</td>
                <td>{{ $siswa->jurusan }}</td>
                <td>
                    <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn-edit">Edit</a>
                    <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
