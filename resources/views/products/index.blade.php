@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Daftar Produk</h3>
        <a href="{{ route('products.create') }}" class="btn btn-danger">+ Tambah Produk</a>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-danger">
            <tr>
                <th width="50">No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Kategori</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->name }}</td>
                <td>Rp {{ number_format($p->price) }}</td>
                <td>{{ $p->category ? $p->category->name : '-' }}</td>

                <td>
                    <a href="{{ route('products.edit', $p->id) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('products.destroy', $p->id) }}" 
                          method="POST" 
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                            Hapus
                        </button>

                    </form>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted">
                    Belum ada produk
                </td>
            </tr>
            @endforelse
        </tbody>

    </table>

</div>

@endsection
