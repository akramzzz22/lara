<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kelas XI SMK Negeri 4 Bandung</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb'
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-100 via-indigo-100 to-purple-100 p-6">

    <div class="max-w-7xl mx-auto bg-white/80 backdrop-blur rounded-xl shadow-lg p-6">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                 Data Kelas XI SMK Negeri 4 Bandung
            </h1>

            <a href="{{ url('kelas/create') }}"
               class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:scale-105 transition">
                + Tambah Data
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-700 border border-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-700 border border-red-300">
                {{ session('error') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded-lg">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                        <th class="p-3 text-left">No</th>
                        <th class="p-3 text-left">Nama Kelas</th>
                        <th class="p-3 text-left">Jurusan</th>
                        <th class="p-3 text-left">Lokasi Ruangan</th>
                        <th class="p-3 text-left">Wali Kelas</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($dataKelas as $index => $kelas)
                    <tr class="hover:bg-blue-50 transition">
                        <td class="p-3">{{ $index + 1 }}</td>

                        <td class="p-3 font-semibold text-gray-700">
                            {{ $kelas->nama_kelas }}
                        </td>

                        <td class="p-3">
                            <span class="px-2 py-1 text-sm rounded-full bg-indigo-100 text-indigo-700">
                                {{ $kelas->jurusan }}
                            </span>
                        </td>

                        <td class="p-3">{{ $kelas->lokasi_ruangan }}</td>

                        <td class="p-3">{{ $kelas->nama_wali_kelas }}</td>

                        <td class="p-3 text-center space-x-2">
                            <a href="{{ url('kelas/' . $kelas->id . '/edit') }}"
                               class="inline-block bg-yellow-400 hover:bg-yellow-500 text-black px-3 py-1 rounded-lg transition">
                                 Edit
                            </a>

                            <form action="{{ url('kelas/' . $kelas->id) }}"
                                  method="POST"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin ingin menghapus data ini?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg transition">
                                     Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


    </div>

</body>
</html>
