@include('layout.header')


<h3>Buku</h3>
<a href="{{ route('buku.create') }}" class="tombol">tambah buku</a>
<table>
    <thead>
    <tr>
        <th>No.</th>
        <th>Cover</th>
        <th>Judul Buku</th>
        <th>pengarang</th>
        <th>tahun</th>
        <th>Penerbit</th>
        <th>Kategori</th>
        <th>Link Baca</th>
        <th width="170">Aksi</th>
    </tr>
    </thead>
    <tbody>
        @foreach ($allBuku as $key => $r)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>
                    @if ($r->cover)
                        <img src="{{ asset('cover/' . $r->cover) }}" alt="Cover" width="80px">

                    @endif
                </td>
                <td>{{ $r->judul }}</td>
                <td>{{ $r->pengarang }}</td>
                <td>{{ $r->tahun_terbit }}</td>
                <td>{{ $r->penerbit->nama_penerbit ?? '-'}}</td>
                <td>{{ $r->kategori->nama_kategori ?? '-' }}</td>
                <td>
                    @if ($r->linkbaca)
                        <a href="{{ $r->linkbaca }}">Baca</a>
                    @endif
                </td>
                <td>
                    <form action="{{ route('buku.destroy', $r->id) }}" method="POST">
                        <a href="{{ route('buku.show', $r->id) }}" class="tombol">Detail</a>
                        <a href="{{ route('buku.edit', $r->id) }}" class="tombol">Edit</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="tombol">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@include('layout.footer')
