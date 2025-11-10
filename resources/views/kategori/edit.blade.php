@include('layout.header')


    <h3>buat Kategori</h3>
    <form action="{{ route('kategori.update', $kategori->id) }}" method="post">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="">Nama kategori</label>
            <input type="text" name="nama_kategori" id="" value="{{ $kategori->nama_kategori }}">
        </div>
        <button type="submit" class="tombol">Submit</button>


    @include('layout.footer')
