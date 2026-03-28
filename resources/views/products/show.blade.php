@extends('layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Каталог</a></li>
        @if($product->category)
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category_id]) }}">{{ $product->category->name }}</a></li>
        @endif
        <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
    </ol>
</nav>

<div class="row g-5">
    <div class="col-md-6">
        <img src="{{ $product->image_url }}" class="img-fluid rounded" alt="{{ $product->name }}">
    </div>

    <div class="col-md-6">
        <h1 class="display-5">{{ $product->name }}</h1>
        
        @if($product->category)
            <p class="text-body-secondary">Категория: {{ $product->category->name }}</p>
        @endif
        
        <div class="my-4">
            <span class="display-6 text-primary">{{ number_format($product->price, 2) }} ₽</span>
        </div>
        
        <div class="my-3">
            @if($product->stock > 0)
                <div class="alert alert-success" role="alert">
                    <strong>В наличии:</strong> {{ $product->stock }} шт.
                </div>
            @else
                <div class="alert alert-danger" role="alert">
                    <strong>Нет в наличии</strong>
                </div>
            @endif
        </div>
        
        <div class="my-4">
            <h5>Описание</h5>
            <p class="lead">{{ $product->description }}</p>
        </div>
        
        @if($product->stock > 0)
            <div class="d-grid gap-2">
                <button class="btn btn-success btn-lg" onclick="alert('Добавлено в корзину (демо)')">
                    Добавить в корзину
                </button>
            </div>
        @else
            <button class="btn btn-secondary btn-lg w-100" disabled>Нет в наличии</button>
        @endif
    </div>
</div>

@if($relatedProducts->count() > 0)
    <hr class="my-5">
    <div class="row">
        <div class="col-12">
            <h3>Похожие товары</h3>
        </div>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
        @foreach($relatedProducts as $related)
            <div class="col">
                <div class="card h-100">
                    <img src="{{ $related->image_url }}" class="card-img-top" alt="{{ $related->name }}" style="height: 150px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title h6">{{ $related->name }}</h5>
                        <p class="card-text text-primary">{{ number_format($related->price, 2) }} ₽</p>
                        <a href="{{ route('products.show', $related->slug) }}" class="btn btn-sm btn-outline-primary">Подробнее</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection