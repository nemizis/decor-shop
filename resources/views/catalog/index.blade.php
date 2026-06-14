@extends('layouts.app')
@section('title', 'Каталог')

@section('content')

<div class="section-alt py-4">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-1">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
        <li class="breadcrumb-item active">Каталог</li>
      </ol>
    </nav>
    <h1 class="h3 fw-bold" style="color:var(--brown)">Каталог товаров</h1>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row g-4">
      {{-- Sidebar --}}
      <div class="col-lg-3">
        <div class="filter-sidebar">
          <h5><i class="bi bi-funnel me-2"></i>Фильтры</h5>
          <form method="GET" action="{{ route('catalog.index') }}">
            {{-- Search --}}
            <div class="mb-3">
              <label class="form-label small fw-semibold">Поиск</label>
              <input type="text" name="search" class="form-control form-control-sm" placeholder="Название товара..." value="{{ request('search') }}">
            </div>
            {{-- Categories --}}
            <div class="mb-3">
              <label class="form-label small fw-semibold">Категория</label>
              <a href="{{ route('catalog.index', array_merge(request()->except('category'), [])) }}"
                 class="filter-cat-link {{ !request('category') ? 'active' : '' }}">
                Все категории <span class="badge bg-secondary">{{ $categories->sum('products_count') }}</span>
              </a>
              @foreach($categories as $cat)
                <a href="{{ route('catalog.index', array_merge(request()->except('category'), ['category' => $cat->slug])) }}"
                   class="filter-cat-link {{ request('category') == $cat->slug ? 'active' : '' }}">
                  {{ $cat->name }} <span class="badge bg-secondary">{{ $cat->products_count }}</span>
                </a>
              @endforeach
            </div>
            {{-- Price --}}
            <div class="mb-3">
              <label class="form-label small fw-semibold">Цена, ₽</label>
              <div class="d-flex gap-2">
                <input type="number" name="min_price" class="form-control form-control-sm" placeholder="От" value="{{ request('min_price') }}" min="0">
                <input type="number" name="max_price" class="form-control form-control-sm" placeholder="До" value="{{ request('max_price') }}" min="0">
              </div>
            </div>
            {{-- Sort --}}
            <div class="mb-3">
              <label class="form-label small fw-semibold">Сортировка</label>
              <select name="sort" class="form-select form-select-sm">
                <option value="default" {{ request('sort','default')=='default'?'selected':'' }}>По умолчанию</option>
                <option value="price_asc"  {{ request('sort')=='price_asc'?'selected':'' }}>Цена: возрастание</option>
                <option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>Цена: убывание</option>
                <option value="name"       {{ request('sort')=='name'?'selected':'' }}>По названию</option>
              </select>
            </div>
            <button type="submit" class="btn btn-gold btn-sm w-100 mb-2">Применить</button>
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary btn-sm w-100">Сбросить</a>
          </form>
        </div>
      </div>

      {{-- Products Grid --}}
      <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <span class="text-muted small">Найдено товаров: <strong>{{ $products->total() }}</strong></span>
        </div>
        @if($products->isEmpty())
          <div class="text-center py-5">
            <div style="font-size:4rem">🔍</div>
            <h5 class="mt-2">Товары не найдены</h5>
            <p class="text-muted">Попробуйте изменить параметры фильтрации</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-gold">Сбросить фильтры</a>
          </div>
        @else
          <div class="row g-4">
            @foreach($products as $product)
              <div class="col-sm-6 col-xl-4">
                <div class="product-card">
                  <a href="{{ route('catalog.show', $product) }}">
                    <div class="product-card-img-placeholder"><i class="bi bi-image"></i></div>
                  </a>
                  <div class="product-card-body">
                    <div class="product-card-category">{{ $product->category->name }}</div>
                    <a href="{{ route('catalog.show', $product) }}" class="text-decoration-none">
                      <div class="product-card-title">{{ $product->name }}</div>
                    </a>
                    <p class="small text-muted">{{ Str::limit($product->description, 60) }}</p>
                    <div class="d-flex align-items-baseline">
                      <span class="product-card-price">{{ number_format($product->price, 0, '.', ' ') }} ₽</span>
                      @if($product->old_price)
                        <span class="product-card-old-price">{{ number_format($product->old_price, 0, '.', ' ') }} ₽</span>
                        <span class="badge-discount ms-2">−{{ $product->discount_percent }}%</span>
                      @endif
                    </div>
                  </div>
                  <div class="product-card-footer">
                    @if($product->stock > 0)
                      @auth
                        <form method="POST" action="{{ route('cart.add', $product) }}" class="d-grid">
                          @csrf
                          <button type="submit" class="btn btn-gold btn-sm">
                            <i class="bi bi-cart-plus me-1"></i> В корзину
                          </button>
                        </form>
                      @else
                        <a href="{{ route('login') }}" class="btn btn-outline-gold btn-sm d-block text-center">
                          <i class="bi bi-cart-plus me-1"></i> В корзину
                        </a>
                      @endauth
                    @else
                      <button class="btn btn-secondary btn-sm w-100" disabled>Нет в наличии</button>
                    @endif
                  </div>
                </div>
              </div>
            @endforeach
          </div>
          <div class="mt-4">{{ $products->links() }}</div>
        @endif
      </div>
    </div>
  </div>
</section>

@endsection
