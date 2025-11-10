@include('layout.header')


    <h3>buat Kategori</h3>
    <form action="{{ route('kategori.store') }}" method="post">
        @csrf
        <div class="form-group">
            <label for="">Nama kategori</label>
            <input type="text" name="nama_kategori" id="" placeholder="Masukan Nama Kategori">
        </div>
        <button type="submit" class="tombol">Submit</button>


    @include('layout.footer')
