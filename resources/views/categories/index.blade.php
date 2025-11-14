@extends('layouts.app')

@section('content')

<h2>Daftar Kategori</h2>

<a href="{{ route('categories.create') }}"><button>+ Tambah Kategori</button></a>

<table>
    <tr>
        <th>Nama Kategori</th>
        <th>Jumlah Produk</th>
    </tr>

    @foreach($categories as $c)
    <tr>
        <td>{{ $c->name }}</td>
        <td>{{ $c->products->count() }}</td>
    </tr>
    @endforeach

</table>

@endsection
