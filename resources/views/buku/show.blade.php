@include('layout.header')

<h3>Detail buku</h3>
@if ($buku->cover)
<div style="text-align: center;">
    <img src="{{ asset('cover/' . $buku->cover) }}" alt="Cover Buku" width="300px">
</div>

@endif


<table>

    <tbody>
            <tr>
                <td width="150px">Judul Buku</td>
                <td width="2px">:</td>
                <td>{{ $buku->judul }}</td>
            </tr>
            <tr>
                <td>Pengarang</td>
                <td>:</td>
                <td>{{ $buku->pengarang }}</td>
            </tr>
            <tr>
                <td>Tahun Terbit</td>
                <td>:</td>
                <td>{{ $buku->tahun_terbit }}</td>
            </tr>
            <tr>
                <td>Penerbit</td>
                <td>:</td>
                <td>{{ $buku->penerbit->nama_penerbit }}</td>
            </tr>
            <tr>
                <td>Kategori</td>
                <td>:</td>
                <td>{{ $buku->kategori->nama_kategori ?? '-' }}</td>
            </tr>

    </tbody>
</table>

@include('layout.footer')
