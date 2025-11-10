@include('layout.header')


    <h3>buat Penerbit</h3>
    <form action="{{ route('buku.update', $buku->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="">Judul buku</label>
            <input type="text" name="judul" id="" value="{{ $buku->judul }}" >
        </div>
        <div class="form-group">
            <label for="">Pengarang</label>
            <input type="text" name="pengarang" id="" value="{{ $buku->pengarang }}">
        </div>
        <div class="form-group">
            <label for="">Tahun Terbit</label>
            <input type="text" name="tahun_terbit" id="" value="{{ $buku->tahun_terbit }}">
        </div>
        <div class="form-group">
            <label for="">Penerbit</label>
            <select name="penerbit_id" id="">
                @foreach ($penerbit as $p)
                <option value="{{ $p->id }}" {{  ($p-> id == $buku->penerbit_id) ? 'selected':'' }}>{{ $p->nama_penerbit }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="">Kategori</label>
            <select name="kategori_id" id="">
                @foreach ($kategori as $k)
                <option value="{{ $k->id }}"{{  ($k-> id == $buku->kategori_id) ? 'selected':'' }}>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="">Link Baca</label>
            <input type="text" name="linkbaca" id="" value="{{ $buku->linkbaca }}" >
        </div>


        <div class="form-group">
            <label for="">gambar sampul:</label>
            @if ($buku->cover)
                 <img src="{{ asset('cover/' . $buku->cover) }}" alt="Cover lama" width="90px">
            @endif
            <input type="file" name="file_cover" id="" placeholder="masukan gambar cover buku">
        </div>
        <input type="hidden" name="cover_lama" value="{{ $buku->cover }}">
        <button type="submit" class="tombol">Submit</button>


    @include('layout.footer')

