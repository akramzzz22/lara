Belajar Laravel, Tulisan ini ditampilkan dari Views<br>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <td>No</td>
        <td>NIS</td>
        <td>Nama Lengkap</td>
        <td>Jenis Kelamin</td>
        <td>Golongan Darah</td>
    </tr>

    @foreach ($siswa as $row)
    <tr>
        <td>{{ isset($i) ? ++$i : $i = 1 }}</td>
        <td>{{ $row->nis }}</td>
        <td>{{ $row->nama }}</td>
        <td>{{ $row->jenis_kelamin }}</td>
        <td>{{ $row->golongan_darah }}</td>
    </tr>
    @endforeach
</table>
