<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        form { background: #fff; padding: 20px; border-radius: 8px; width: 400px; margin: auto; }
        input[type=text], select { width: 100%; padding: 8px; margin: 6px 0; }
        label { font-weight: bold; }
        .error { color: red; font-size: 13px; }
        .radio-group { display: flex; gap: 10px; margin: 6px 0; }
        button { background: #007bff; color: #fff; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>

<h2 align="center">Tambah Data Siswa</h2>

<form action="{{ route('siswa.store') }}" method="POST">
    @csrf

    <label>NIS:</label>
    <input type="text" name="nis" value="{{ old('nis') }}">
    @error('nis') <div class="error">{{ $message }}</div> @enderror

    <label>Nama Lengkap:</label>
    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}">
    @error('nama_lengkap') <div class="error">{{ $message }}</div> @enderror

    <label>Jenis Kelamin:</label>
    <div class="radio-group">
        <label><input type="radio" name="jenis_kelamin" value="L" {{ old('jenis_kelamin') == 'L' ? 'checked' : '' }}> Laki-laki</label>
        <label><input type="radio" name="jenis_kelamin" value="P" {{ old('jenis_kelamin') == 'P' ? 'checked' : '' }}> Perempuan</label>
    </div>
    @error('jenis_kelamin') <div class="error">{{ $message }}</div> @enderror

    <label>Golongan Darah:</label>
    <select name="golongan_darah">
        <option value="">-- Pilih Golongan Darah --</option>
        <option value="A" {{ old('golongan_darah') == 'A' ? 'selected' : '' }}>A</option>
        <option value="B" {{ old('golongan_darah') == 'B' ? 'selected' : '' }}>B</option>
        <option value="AB" {{ old('golongan_darah') == 'AB' ? 'selected' : '' }}>AB</option>
        <option value="O" {{ old('golongan_darah') == 'O' ? 'selected' : '' }}>O</option>
    </select>
    @error('golongan_darah') <div class="error">{{ $message }}</div> @enderror

    <button type="submit">Simpan</button>
</form>

</body>
</html>
