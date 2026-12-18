<ul>
    @forelse($matkul as $matkul)
        <li>{{ $matkul->nama_matkul }}</li>
        <a href="{{ route('matkul.edit', $matkul->id_mk) }}">Edit link</a>
    @empty
        <li>Tidak ada data</li>
    @endforelse
</ul>


