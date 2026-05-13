<x-app-admin>

<div class="container mt-5">

    <h1>Data Products</h1>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th>Harga</th>
            </tr>
        </thead>

        <tbody>

            @foreach($products as $product)

            <tr>
                <td>{{ $product->kode_barang }}</td>
                <td>{{ $product->nama_barang }}</td>
                <td>{{ $product->satuan }}</td>
                <td>{{ $product->harga }}</td>
            </tr>

            @endforeach

        </tbody>

    </table>

</div>

</x-app-admin>