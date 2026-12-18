@forelse($tugas as $tgs)
    <p>{{ $tgs->judul_tugas }}</p>
    <p>Mata Kuliah : {{ $tgs->id_mk }}</p>
    <p>Deskripsi : {{ $tgs->deskripsi }}</p>
    <p>Deadline : {{ $tgs->deadline }}</p>
    <p>Status : {{ $tgs->status }}</p>
    <form>
        @csrf
        @method('PUT')
        <button type="submit">Selesai</button>
    </form>
    <a href="{{ route('tugas.edit', $tgs->id_tugas) }}">Edit</a>
@empty
    <p>Tugas kosong</p>
@endforelse

<a href="{{ route('tugas.create') }}">Tambah Tugas</a>
