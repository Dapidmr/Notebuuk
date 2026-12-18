<form action="{{ route('matkul.update', $matkul->id_mk) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Matkul</label>
    <input type="text" placeholder="Contoh : Basis Data Lanjut" name="nama_matkul" value="{{ old('nama_matkul', $matkul->nama_matkul) }}">

    <button type="submit">Submit</button>
</form>