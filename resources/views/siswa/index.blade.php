<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        table { width: 80%; margin: auto; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background: #007bff; color: #fff; }
        .btn { background: #007bff; color: #fff; padding: 8px 12px; border-radius: 6px; text-decoration: none; }
        .btn:hover { background: #0056b3; }
        .success { color: green; text-align: center; }
    </style>
</head>
<body>

<h2 align="center">Data Siswa</h2>

@if(session('success'))
    <p class="success">{{ session('success') }}</p>
@endif

<div align="center" style="margin-bottom: 10px;">
    <a href="{{ route('siswa.create') }}" class="btn">+ Tambah Siswa</a>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama Lengkap</th>
            <th>Jenis Kelamin</th>
            <th>Golongan Darah</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $row->nis }}</td>
                <td>{{ $row->nama_lengkap }}</td>
                <td>{{ $row->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td>{{ $row->golongan_darah }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada data siswa.</td></tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
