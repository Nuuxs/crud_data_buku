@include('layout.header')


    <h3>Judul Buku</h3>
    <form action="{{ route('buku.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="">Judul buku</label>
            <input type="text" name="judul" id="" placeholder="Masukan Judul Buku">
        </div>
        <div class="form-group">
            <label for="">Pengarang</label>
            <input type="text" name="pengarang" id="" placeholder="Masukan Nama Pengarang ">
        </div>
        <div class="form-group">
            <label for="">Tahun Terbit</label>
            <input type="text" name="tahun_terbit" id="" placeholder="Masukan Tahun Terbit">
        </div>
        <div class="form-group">
            <label for="">Penerbit</label>
            <select name="penerbit_id" id="">
                @foreach ($penerbit as $p)
                <option value="{{ $p->id }}">{{ $p->nama_penerbit }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="">Kategori</label>
            <select name="kategori_id" id="">
                @foreach ($kategori as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="">Link Baca</label>
            <input type="text" name="linkbaca" id="" placeholder="Masukan link baca buku">
        </div>

        <div class="form-group">
            <label for="">gambar sampul:</label>
            <input type="file" name="file_cover" id="" placeholder="masukan gambar cover buku">
        </div>

        <button type="submit" class="tombol">Submit</button>

    </form>
    @include('layout.footer')
