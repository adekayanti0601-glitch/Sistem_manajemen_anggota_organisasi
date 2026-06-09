<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h3>Tambah Anggota</h3>
    <form action="{{ route('members.store') }}" method="POST">
        @csrf
        <input type="text" name="nim" class="form-control mb-2" placeholder="NIM" required>
        <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Lengkap" required>
        <select name="jabatan" class="form-control mb-2">
            <option value="Ketua">Ketua</option>
            <option value="Sekretaris">Sekretaris</option>
            <option value="Anggota">Anggota</option>
        </select>
        <input type="text" name="divisi" class="form-control mb-2" placeholder="Divisi" required>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>