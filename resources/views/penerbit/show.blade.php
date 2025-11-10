@include('layout.header')


<h3>Detail penerbit</h3>
<table>

    <tbody>
            <tr>
                <td width="150px">Nama Penerbit</td>
                <td width="2px">:</td>
                <td>{{ $penerbit->nama_penerbit }}</td>

    </tbody>
</table>

@include('layout.footer')
