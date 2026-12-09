<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Guru</title>
<style>
* { box-sizing: border-box; font-family: Arial, sans-serif; }
body { background: #f8faf9; color: #263b32; padding: 30px; }
.container {
    max-width: 600px; margin: auto; background: white;
    padding: 30px; border-radius: 12px;
    box-shadow: 0 3px 15px #00000012;
}
h2 { color: #08734e; margin-bottom: 20px; }
label { display: block; margin: 15px 0 7px; font-weight: bold; }
input, select {
    width: 100%; padding: 12px; border: 1px solid #ccc;
    border-radius: 7px; font-size: 14px;
}
button, .back {
    display: inline-block; padding: 12px 18px;
    border: none; border-radius: 7px;
    background: #15966b; color: white;
    text-decoration: none; cursor: pointer;
    margin-top: 20px; font-weight: bold;
}
.back { background: #68776f; margin-left: 5px; }
.error { color: #dc3545; font-size: 13px; margin-top: 5px; }
</style>
</head>
<body>

<div class="container">
    <h2>Tambah Data Guru</h2>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.store') }}" method="POST">
        @csrf

        <label>NIP</label>
        <input type="text" name="nip" maxlength="20"
               value="{{ old('nip') }}" required>

        <label>Nama Guru</label>
        <input type="text" name="nama_guru" maxlength="100"
               value="{{ old('nama_guru') }}" required>

        <label>Mata Pelajaran</label>
        <select name="id_mapel" required>
            <option value="">-- Pilih Mata Pelajaran --</option>
            @foreach($mapel as $m)
                <option value="{{ $m->id_mapel }}"
                    {{ old('id_mapel') == $m->id_mapel ? 'selected' : '' }}>
                    {{ $m->nama_mapel }}
                </option>
            @endforeach
        </select>

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" required>
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <label>No. HP</label>
        <input type="text" name="no_hp" maxlength="15"
               value="{{ old('no_hp') }}" required>

        <button type="submit">Simpan Data</button>
        <a href="{{ route('guru') }}" class="back">Kembali</a>
    </form>
</div>

</body>
</html>