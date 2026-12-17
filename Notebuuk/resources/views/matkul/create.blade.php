<form action="{{ route('matkul.store') }}" method="POST">
    @csrf
    <label>Nama Matkul</label>
    <input type="text" placeholder="Contoh : Basis Data Lanjut" name="nama_matkul">

    <button type="submit">Submit</button>
</form>