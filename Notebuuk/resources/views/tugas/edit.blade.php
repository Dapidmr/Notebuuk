<form action="{{ route('tugas.update', $tugas->id_tugas) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Judul Tugas</label>
    <input type="text" name="judul_tugas" value="{{ old('judul_tugas', $tugas->judul_tugas) }}">

    <label>Mata Kuliah</label>
    <select name="id_mk">
        @foreach($matkul as $mk)
            <option value="{{ $mk->id_mk }}" @selected(old('id_mk', $tugas->id_mk) == $mk->id_mk)>{{ $mk->nama_matkul }}</option>
        @endforeach
    </select>

    <label>Deskripsi</label>
    <textarea name="deskripsi">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>

    <label>Deadline</label>
    <input type="datetime-local" name="deadline" value="{{ old('deadline', $tugas->deadline) }}">

    <button type="submit">Kirim</button>
</form>