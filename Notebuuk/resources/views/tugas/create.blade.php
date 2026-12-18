<form action="{{ route('tugas.store') }}" method="POST">
    @csrf

    <label>Judul Tugas</label>
    <input type="text" name="judul_tugas">
    <label>Mata Kuliah</label>
    <select name="id_mk">
        @foreach($matkul as $mk)
            <option value="{{ $mk->id_mk }}">{{ $mk->nama_matkul }}</option>
        @endforeach
    </select>
    <label>Deskripsi</label>
    <textarea name="deskripsi"></textarea>
    <label>Deadline</label>
    <input type="datetime-local" name="deadline">

    <button type="submit">Kirim</button>
</form>