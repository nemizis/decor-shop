@extends('layouts.app')
@section('title', 'Корзина')

@section('content')

<div class="section-alt py-4">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
      <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
      <li class="breadcrumb-item active">Корзина</li>
    </ol></nav>
    <h1 class="section-title mb-0">Корзина</h1>
  </div>
</div>

<section class="section">
  <div class="container">
    @if($items->isEmpty())
      <div class="text-center py-5">
        <div style="font-size:5rem">🛒</div>
        <h4 class="mt-2">Корзина пуста</h4>
        <p class="text-muted">Добавьте товары из каталога</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-gold btn-lg">
          <i class="bi bi-grid-3x3-gap me-1"></i> Перейти в каталог
        </a>
      </div>
    @else
      <div class="row g-4">
        <div class="col-lg-8">
          @foreach($items as $item)
            <div class="cart-item">
              <div class="cart-item-img d-flex align-items-center justify-content-center" style="background:var(--beige-pale)">
                <i class="bi bi-image" style="font-size:1.5rem;color:var(--gold-light)"></i>
              </div>
              <div class="flex-grow-1">
                <a href="{{ route('catalog.show', $item->product) }}" class="fw-semibold text-decoration-none" style="color:var(--brown)">
                  {{ $item->product->name }}
                </a>
                <div class="small text-muted">{{ $item->product->category->name }}</div>
                <div class="text-gold fw-bold">{{ number_format($item->product->price, 0, '.', ' ') }} ₽</div>
              </div>
              {{-- Quantity control --}}
              <form method="POST" action="{{ route('cart.update', $item) }}" class="qty-control" style="gap:.4rem">
                @csrf @method('POST')
                <button type="button" class="qty-btn qty-minus">−</button>
                <input type="number" name="quantity" class="qty-input" value="{{ $item->quantity }}" min="1" max="99">
                <button type="button" class="qty-btn qty-plus">+</button>
              </form>
              <div class="fw-bold text-nowrap" style="min-width:80px;text-align:right">
                {{ number_format($item->product->price * $item->quantity, 0, '.', ' ') }} ₽
              </div>
              <form method="POST" action="{{ route('cart.remove', $item) }}">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Удалить товар из корзины?">
                  <i class="bi bi-trash3"></i>
                </button>
              </form>
            </div>
          @endforeach
        </div>
        <div class="col-lg-4">
          <div class="cart-summary">
            <h5 class="fw-bold mb-3">Итого</h5>
            @foreach($items as $item)
              <div class="d-flex justify-content-between small text-muted mb-1">
                <span>{{ Str::limit($item->product->name, 25) }} × {{ $item->quantity }}</span>
                <span>{{ number_format($item->product->price * $item->quantity, 0, '.', ' ') }} ₽</span>
              </div>
            @endforeach
            <hr class="divider">
            <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
              <span>Итого:</span>
              <span class="text-gold">{{ number_format($total, 0, '.', ' ') }} ₽</span>
            </div>
            <a href="{{ route('cart.checkout') }}" class="btn btn-gold w-100 btn-lg">
              <i class="bi bi-credit-card me-1"></i> Оформить заказ
            </a>
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary w-100 mt-2">
              <i class="bi bi-arrow-left me-1"></i> Продолжить покупки
            </a>
          </div>
        </div>
      </div>
    @endif
  </div>
</section>

@endsection
