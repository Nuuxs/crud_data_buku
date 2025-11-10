@include('layout.header')


    <h3>buat Penerbit</h3>
    <form action="{{ route('penerbit.update', $penerbit->id) }}" method="post">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="">Nama penerbit</label>
            <input type="text" name="nama_penerbit" id="" value="{{ $penerbit->nama_penerbit }}">
        </div>
        <button type="submit" class="tombol">Submit</button>


    @include('layout.footer')
