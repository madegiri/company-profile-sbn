@extends('layouts.public')

@section('title', $q ? 'Pencarian: ' . $q : 'Semua Produk')
@section('meta_description', 'Jelajahi katalog produk ban dan kebutuhan otomotif dari PT Sinar Ban Nusantara.')

@section('content')
    <x-page-hero
        title="Produk Kami"
        subtitle="Jelajahi berbagai pilihan ban dan produk otomotif yang tersedia di PT Sinar Ban Nusantara. Temukan produk sesuai kebutuhan kendaraan dan operasional Anda."
        :items="[['Beranda', url('/')], ['Produk', null]]">
        @include('public.partials.product-search', ['action' => route('products.index'), 'q' => $q])
    </x-page-hero>

    <section class="section">
        <div class="container">
            @include('public.partials.product-grid', ['products' => $products, 'q' => $q, 'resetUrl' => route('products.index')])
        </div>
    </section>
@endsection
