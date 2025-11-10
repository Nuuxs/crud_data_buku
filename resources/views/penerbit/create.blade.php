@include('layout.header')


    <h3>buat Penerbit</h3>
    <form action="{{ route('penerbit.store') }}" method="post">
        @csrf
        <div class="form-group">
            <label for="">Nama penerbit</label>
            <input type="text" name="nama_penerbit" id="" placeholder="Masukan Nama Penerbit">
        </div>
        <button type="submit" class="tombol">Submit</button>


    @include('layout.footer')
