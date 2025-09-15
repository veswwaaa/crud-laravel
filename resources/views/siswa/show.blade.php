<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Detail Siswa</h1>
    <p>Nama: {{ $siswa->nama }}</p>
    <p>NIS: {{ $siswa->nis }}</p>
    <p>Kelas: {{ $siswa->kelas }}</p>
    <a href="{{ route('siswa.index') }}">Kembali</a>

</body>
</html>