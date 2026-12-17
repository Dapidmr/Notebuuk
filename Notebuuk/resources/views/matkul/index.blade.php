<ul>
    @forelse($matkul as $data)
        <li>{{ $data->nama_matkul }}</li>
    @empty
        <li>Tidak ada data</li>
    @endforelse
</ul>
