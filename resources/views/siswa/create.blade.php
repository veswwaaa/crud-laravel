<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tambah Siswa</h1>
<form action="{{ route('siswa.store') }}" method="POST">
    @csrf
    Nama: <input type="text" name="nama"><br>
    NIS: <input type="text" name="nis"><br>
    Kelas: <input type="text" name="kelas"><br>
    <button type="submit">Simpan</button>
</form>

</body>
</html>