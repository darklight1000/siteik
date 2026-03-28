@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-3">
        <!-- Форма поиска из документации -->
        <form method="GET" action="{{ route('products.index') }}" class="mb-4">
            <div class="input-group">
                <input type="text" class="form-control" name="search" placeholder="Поиск товаров..." value="{{ request('search') }}" aria-label="Поиск">
                <button class="btn btn-outline-secondary" type="submit">Поиск</button>
                @if(request('search') || request('sort') || request('category'))
                    <a href="{{ route('products.index') }}" class="btn btn-outline-danger">Сброс</a>
                @endif
            </div>
        </form>

        <!-- Список категорий из документации -->
        <div class="list-group mb-4">
            <a href="{{ route('products.index') }}" class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                Все товары
                <span class="badge bg-primary rounded-pill">{{ \App\Models\Product::where('is_active', true)->count() }}</span>
            </a>
            @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->id]) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ request('category') == $category->id ? 'active' : '' }}">
                    {{ $category->name }}
                    <span class="badge bg-primary rounded-pill">{{ $category->products_count }}</span>
                </a>
            @endforeach
        </div>

        <!-- Сортировка из документации -->
        <form method="GET" action="{{ route('products.index') }}" id="sort-form">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            @if(request('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
            @endif
            <div class="mb-3">
                <label for="sort" class="form-label">Сортировать по:</label>
                <select class="form-select" id="sort" name="sort" onchange="this.form.submit()">
                    <option value="">По умолчанию</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Цена: по возрастанию</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Цена: по убыванию</option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Название: А-Я</option>
                    <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Название: Я-А</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Сначала новые</option>
                </select>
            </div>
        </form>
    </div>

    <div class="col-md-9">
        @if($products->count() > 0)
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                @foreach($products as $product)
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text text-muted small">{{ Str::limit($product->description, 80) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 text-primary mb-0">{{ number_format($product->price, 2) }} ₽</span>
                                    @if($product->stock > 0)
                                        <span class="badge bg-success">В наличии</span>
                                    @else
                                        <span class="badge bg-danger">Нет в наличии</span>
                                    @endif
                                </div>
                                @if($product->category)
                                    <small class="text-body-secondary">Категория: {{ $product->category->name }}</small>
                                @endif
                            </div>
                            <div class="card-footer bg-white border-top-0">
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary w-100">Подробнее</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Пагинация из документации Bootstrap -->
            <div class="mt-4">
                {{ $products->withQueryString()->links() }}
            </div>
        @else
            <div class="alert alert-info" role="alert">
                <h4 class="alert-heading">Товары не найдены</h4>
                <p>Попробуйте изменить параметры поиска или выберите другую категорию.</p>
                <hr>
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Показать все товары</a>
            </div>
        @endif
    </div>
</div>
@endsection