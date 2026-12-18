@forelse($tugas as $tugas)
    <p>{{ $tugas->judul_tugas }}</p>
    <p>Mata Kuliah : {{ $tugas->id_mk }}</p>
    <p>Deskripsi : {{ $tugas->deskripsi }}</p>
    <p>Deadline : {{ $tugas->deadline }}</p>
    <p>Status : {{ $tugas->status }}</p>
    <form>
        @csrf
        @method('PUT')
        <button type="submit">Selesai</button>
    </form>
@empty
    <p>Tugas kosong</p>
@endforelse

<a href="{{ route('tugas.create') }}">Tambah Tugas</a>
