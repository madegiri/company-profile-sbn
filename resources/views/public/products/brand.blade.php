@extends('layouts.public')

@php
    $pageName = $brand->brand_name . ($activeCategory ? ' - ' . $activeCategory->category_name : '');
@endphp

@section('title', $pageName)
@section('meta_description', 'Daftar produk ' . $pageName . '.')

@section('content')


    <x-page-hero
        :title="$brand->brand_name"
        subtitle="Jelajahi pilihan produk {{ $brand->brand_name }}{{ $activeCategory ? ' pada kategori ' . $activeCategory->category_name : '' }}. Temukan produk yang sesuai dengan kebutuhan Anda."
        :logo="$brand->brand_logo ? asset('storage/' . $brand->brand_logo) : null"
        :items="array_filter([
            ['Beranda', url('/')],
            ['Produk', route('products.index')],
            [$brand->brand_name, $activeCategory ? route('products.brand', ['brand' => $brand->slug]) : null],
            $activeCategory ? [$activeCategory->category_name, null] : null,
        ])">

        @if ($categories->isNotEmpty())
            <nav class="chips-slider" aria-label="Kategori {{ $brand->brand_name }}">
                <x-slider track-class="chips-track">
                    <a class="chip {{ $activeCategory ? '' : 'active' }}"
                    href="{{ route('products.brand', ['brand' => $brand->slug]) }}">Semua</a>
                    @foreach ($categories as $category)
                        <a class="chip {{ $activeCategory?->id === $category->id ? 'active' : '' }}"
                        href="{{ route('products.category', ['brand' => $brand->slug, 'category' => $category->slug]) }}">{{ $category->category_name }}</a>
                    @endforeach
                </x-slider>
            </nav>
        @endif

        @include('public.partials.product-search', ['action' => url()->current(), 'q' => $q])
    </x-page-hero>

    <section class="section">
        <div class="container">
            @include('public.partials.product-grid', ['products' => $products, 'q' => $q, 'resetUrl' => url()->current()])
        </div>
    </section>
@endsection
