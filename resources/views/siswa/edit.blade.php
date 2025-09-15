<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit Siswa</h1>
    <form action="{{ route('siswa.update',$siswa->id) }}" method="POST">
        @csrf
        @method('PUT')
            Nama: <input type="text" name="nama" value="{{ $siswa->nama }}"><br>
            NIS: <input type="text" name="nis" value="{{ $siswa->nis }}"><br>
            Kelas: <input type="text" name="kelas" value="{{ $siswa->kelas }}"><br>
        <button type="submit">Update</button>
    </form>

</body>
</html>