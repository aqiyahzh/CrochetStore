@extends('layouts.app')

@section('content')

<div class="container">

    <!-- HERO SECTION -->
    <div class="p-5 mb-4 rounded-3" style="background-color: #ffe0e9;">
        <div class="container-fluid py-5">
            <h1 class="fw-bold">Crochet Handmade Store 🧶</h1>
            <p class="fs-5">
                Koleksi rajutan cantik dan handmade.  
                Produk dibuat dengan penuh cinta dan kualitas terbaik!
            </p>
            <a href="/products" class="btn btn-danger btn-lg">
                Lihat Produk
            </a>
        </div>
    </div>

    <!-- PRODUK TERBARU -->
    <h3 class="fw-bold mb-3">Produk Terbaru</h3>

    <div class="row">

        @forelse ($products as $p)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm" style="border-radius: 15px;">

                    @if ($p->image)
                        <img src="{{ asset('products/' . $p->image) }}" 
                             class="card-img-top"
                             style="height: 250px; object-fit: cover; border-radius:15px 15px 0 0;">
                    @else
                        <img src="https://via.placeholder.com/300x250?text=No+Image" 
                             class="card-img-top">
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $p->name }}</h5>
                        <p class="text-muted mb-2">Rp {{ number_format($p->price) }}</p>
                        <a href="/products" class="btn btn-outline-danger w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>

        @empty
            <p class="text-muted">Belum ada produk</p>

        @endforelse

    </div>

</div>

@endsection
