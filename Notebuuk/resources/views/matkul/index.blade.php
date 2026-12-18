@if(session('error'))
    <p>{{ session('error') }}</p>
@endif

<ul>
    @forelse($matkul as $mk)
        <li>{{ $mk->nama_matkul }}</li>
        <a href="{{ route('matkul.edit', $mk->id_mk) }}">Edit link</a>
        <form action="{{ route('matkul.destroy', $mk->id_mk) }}" method="POST" onsubmit="return confirm('Yakin untuk menghapus mata kuliah ini?')">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    @empty
        <li>Tidak ada data</li>
    @endforelse
</ul>


