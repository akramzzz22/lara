<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Kelas</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Glow hover effect */
        .hover-glow:hover {
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.4);
            transform: translateY(-4px);
        }

        /* Gradient animate */
        .gradient-btn {
            background-size: 200% 200%;
            transition: all 0.4s ease;
        }

        .gradient-btn:hover {
            background-position: right center;
            transform: translateY(-3px);
        }

        /* Input focus glow */
        .input-effect:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
            border-color: #6366f1;
        }

        /* Card hover */
        .card-hover {
            transition: all 0.4s ease;
        }

        .card-hover:hover {
            transform: translateY(-6px) scale(1.01);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-200 via-indigo-200 to-purple-200 flex items-center justify-center p-6">

<div class="w-full max-w-md bg-white/80 backdrop-blur-md rounded-2xl p-8 card-hover">

    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
         Tambah Data Kelas
    </h2>

    <form method="POST" action="{{ url('/kelas') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700">
                Nama Kelas
            </label>
            <input type="text" name="nama_kelas"
                   class="w-full mt-2 px-4 py-2 border rounded-lg transition duration-300 input-effect">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700">
                Jurusan
            </label>
            <select name="jurusan"
                    class="w-full mt-2 px-4 py-2 border rounded-lg transition duration-300 input-effect">
                <option value="">-- Pilih Jurusan --</option>
                <option value="Rekayasa Perangkat Lunak">RPL</option>
                <option value="Teknik Komputer Jaringan">TKJ</option>
                <option value="Design Komunikasi Visual">DKV</option>
                <option value="Teknik Audio Video">TAV</option>
                <option value="Teknik Otomasi Industri">TOI</option>
                <option value="Teknik Instalsi Tenaga Listrik">TITL</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700">
                Lokasi Ruangan
            </label>
            <input type="text" name="lokasi_ruangan"
                   class="w-full mt-2 px-4 py-2 border rounded-lg transition duration-300 input-effect">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700">
                Nama Wali Kelas
            </label>
            <input type="text" name="nama_wali_kelas"
                   class="w-full mt-2 px-4 py-2 border rounded-lg transition duration-300 input-effect">
        </div>

        <div class="pt-4 space-y-3">

            <!-- Tombol Simpan -->
            <button type="submit"
                class="w-full text-white py-2 rounded-lg shadow gradient-btn
                       bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600
                       hover-glow">
                 Simpan
            </button>

            <!-- Tombol Kembali -->
            <a href="{{ url('/kelas') }}"
               class="block text-center w-full bg-gray-200 text-gray-700 py-2 rounded-lg transition duration-300 hover:shadow-lg hover:-translate-y-1">
                 Kembali ke Daftar
            </a>

        </div>

    </form>

</div>

</body>
</html>
