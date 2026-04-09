<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Kelas</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .card-hover {
            transition: all 0.4s ease;
        }
        .card-hover:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .input-effect:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
            border-color: #6366f1;
        }

        .gradient-btn {
            background-size: 200% 200%;
            transition: all 0.4s ease;
        }
        .gradient-btn:hover {
            background-position: right center;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(79,70,229,0.4);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-200 via-blue-200 to-purple-200 flex items-center justify-center p-6">

<div class="w-full max-w-md bg-white/80 backdrop-blur-md rounded-2xl p-8 card-hover">

    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
         Edit Data Kelas
    </h2>

    <form action="{{ url('kelas/' . $kelas->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Nama Kelas -->
        <div>
            <label class="block text-sm font-semibold text-gray-700">
                Nama Kelas
            </label>
            <input type="text" name="nama_kelas"
                value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                class="w-full mt-2 px-4 py-2 border rounded-lg transition duration-300 input-effect">
        </div>

        <!-- Jurusan -->
        <div>
            <label class="block text-sm font-semibold text-gray-700">
                Jurusan
            </label>
            <select name="jurusan"
                class="w-full mt-2 px-4 py-2 border rounded-lg transition duration-300 input-effect">
                <option value="Rekayasa Perangkat Lunak" {{ old('jurusan', $kelas->jurusan) == 'RPL' ? 'selected' : '' }}>RPL</option>
                <option value="Teknik Komputer Jaringan" {{ old('jurusan', $kelas->jurusan) == 'TKJ' ? 'selected' : '' }}>TKJ</option>
                <option value="Design Komunikasi Visual" {{ old('jurusan', $kelas->jurusan) == 'DKV' ? 'selected' : '' }}>DKV</option>
                <option value="Teknik Audio Video" {{ old('jurusan', $kelas->jurusan) == 'TAV' ? 'selected' : '' }}>TAV</option>
                <option value="Teknik Otomasi Industri" {{ old('jurusan', $kelas->jurusan) == 'TOI' ? 'selected' : '' }}>TOI</option>
                <option value="Teknik Instalsi Tenaga Listrik" {{ old('jurusan', $kelas->jurusan) == 'TITL' ? 'selected' : '' }}>TITL</option>
            </select>
        </div>

        <!-- Lokasi -->
        <div>
            <label class="block text-sm font-semibold text-gray-700">
                Lokasi Ruangan
            </label>
            <input type="text" name="lokasi_ruangan"
                value="{{ old('lokasi_ruangan', $kelas->lokasi_ruangan) }}"
                class="w-full mt-2 px-4 py-2 border rounded-lg transition duration-300 input-effect">
        </div>

        <!-- Wali -->
        <div>
            <label class="block text-sm font-semibold text-gray-700">
                Nama Wali Kelas
            </label>
            <input type="text" name="nama_wali_kelas"
                value="{{ old('nama_wali_kelas', $kelas->nama_wali_kelas) }}"
                class="w-full mt-2 px-4 py-2 border rounded-lg transition duration-300 input-effect">
        </div>

        <!-- Button -->
        <div class="pt-4 space-y-3">
            <button type="submit"
                class="w-full text-white py-2 rounded-lg gradient-btn
                bg-gradient-to-r from-indigo-600 via-blue-600 to-purple-600">
                 Update Data
            </button>

            <a href="{{ url('/kelas') }}"
               class="block text-center w-full bg-gray-200 hover:bg-gray-300 text-gray-700 py-2 rounded-lg transition hover:-translate-y-1">
                 Kembali
            </a>
        </div>

    </form>

</div>

</body>
</html>
