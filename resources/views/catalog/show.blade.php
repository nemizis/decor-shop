@extends('layouts.app')
@section('title', $product->name)

@section('content')

<div class="section-alt py-4">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
        <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}">Каталог</a></li>
        <li class="breadcrumb-item"><a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
        <li class="breadcrumb-item active">{{ $product->name }}</li>
      </ol>
    </nav>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row g-5">
      {{-- Product Image --}}
      <div class="col-lg-5">
        <div class="product-card-img-placeholder rounded-xl" style="height:400px;font-size:6rem">
          <i class="bi bi-image"></i>
        </div>
      </div>
      {{-- Product Details --}}
      <div class="col-lg-7">
        <span class="badge mb-2" style="background:var(--beige);color:var(--brown)">{{ $product->category->name }}</span>
        <h1 class="h2 fw-bold">{{ $product->name }}</h1>
        {{-- Stars --}}
        @php $avgRating = $product->approvedReviews->avg('rating') ?? 0; $reviewCount = $product->approvedReviews->count(); @endphp
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="review-stars">
            @for($i=1;$i<=5;$i++) {{ $i <= round($avgRating) ? '★' : '☆' }} @endfor
          </span>
          <span class="text-muted small">({{ $reviewCount }} {{ $reviewCount == 1 ? 'отзыв' : ($reviewCount < 5 ? 'отзыва' : 'отзывов') }})</span>
        </div>
        {{-- Price --}}
        <div class="d-flex align-items-center gap-3 mb-4">
          <span style="font-size:2rem;font-weight:900;color:var(--gold)">{{ number_format($product->price, 0, '.', ' ') }} ₽</span>
          @if($product->old_price)
            <span class="text-muted text-decoration-line-through fs-5">{{ number_format($product->old_price, 0, '.', ' ') }} ₽</span>
            <span class="badge-discount">−{{ $product->discount_percent }}%</span>
          @endif
        </div>
        {{-- Stock --}}
        <div class="mb-3">
          @if($product->stock > 0)
            <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>В наличии ({{ $product->stock }} шт.)</span>
          @else
            <span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i>Нет в наличии</span>
          @endif
        </div>
        {{-- Description --}}
        <p class="text-muted mb-4">{{ $product->description }}</p>
        {{-- Add to cart --}}
        @if($product->stock > 0)
          @auth
            <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex gap-2 align-items-center mb-4">
              @csrf
              <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control" style="width:80px">
              <button type="submit" class="btn btn-gold btn-lg">
                <i class="bi bi-cart-plus me-1"></i> Добавить в корзину
              </button>
            </form>
          @else
            <a href="{{ route('login') }}" class="btn btn-gold btn-lg mb-4">
              <i class="bi bi-cart-plus me-1"></i> Войдите, чтобы купить
            </a>
          @endauth
        @else
          <button class="btn btn-secondary btn-lg mb-4" disabled>Нет в наличии</button>
        @endif
        {{-- Advantages --}}
        <div class="d-flex flex-wrap gap-3">
          <span class="small text-muted"><i class="bi bi-truck me-1 text-gold"></i>Быстрая доставка</span>
          <span class="small text-muted"><i class="bi bi-arrow-counterclockwise me-1 text-gold"></i>Возврат 14 дней</span>
          <span class="small text-muted"><i class="bi bi-shield-check me-1 text-gold"></i>Оригинальный товар</span>
        </div>
      </div>
    </div>

    {{-- Reviews --}}
    <div class="mt-5">
      <h3 class="section-title">Отзывы ({{ $reviewCount }})</h3>
      @if($product->approvedReviews->isEmpty())
        <p class="text-muted">Отзывов пока нет. Будьте первым!</p>
      @else
        <div class="row g-3 mb-4">
          @foreach($product->approvedReviews as $review)
            <div class="col-md-6">
              <div class="review-card">
                <div class="review-author">
                  <div class="review-avatar">{{ mb_strtoupper(mb_substr($review->user->name, 0, 1)) }}</div>
                  <div>
                    <div class="fw-semibold">{{ $review->user->name }}</div>
                    <div class="small text-muted">{{ $review->created_at->format('d.m.Y') }}</div>
                  </div>
                </div>
                <div class="review-stars mb-2">
                  @for($i=1;$i<=5;$i++) {{ $i <= $review->rating ? '★' : '☆' }} @endfor
                </div>
                <p class="small text-muted mb-0">{{ $review->text }}</p>
              </div>
            </div>
          @endforeach
        </div>
      @endif

      {{-- Leave review form --}}
      @if($canReview)
        <div class="bg-white rounded-xl shadow-soft p-4">
          <h5 class="fw-bold mb-3">Оставить отзыв</h5>
          <form method="POST" action="{{ route('reviews.store') }}">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <div class="mb-3">
              <label class="form-label">Оценка</label>
              <div class="star-rating">
                @for($i=5;$i>=1;$i--)
                  <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }}>
                  <label for="star{{ $i }}">★</label>
                @endfor
              </div>
              @error('rating')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label">Ваш отзыв</label>
              <textarea name="text" class="form-control" rows="4" placeholder="Расскажите о товаре...">{{ old('text') }}</textarea>
              @error('text')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-gold">Отправить отзыв</button>
          </form>
        </div>
      @elseif(auth()->check())
        <div class="alert alert-info small">
          <i class="bi bi-info-circle me-1"></i>
          Отзыв можно оставить только после получения заказа с этим товаром.
        </div>
      @endif
    </div>

    {{-- Related products --}}
    @if($related->count())
      <div class="mt-5">
        <h3 class="section-title">Похожие товары</h3>
        <div class="row g-4">
          @foreach($related as $product)
            <div class="col-sm-6 col-lg-3">
              <div class="product-card">
                <a href="{{ route('catalog.show', $product) }}">
                  <div class="product-card-img-placeholder"><i class="bi bi-image"></i></div>
                </a>
                <div class="product-card-body">
                  <div class="product-card-title">{{ $product->name }}</div>
                  <span class="product-card-price">{{ number_format($product->price, 0, '.', ' ') }} ₽</span>
                </div>
                <div class="product-card-footer">
                  <a href="{{ route('catalog.show', $product) }}" class="btn btn-outline-gold btn-sm d-block">Подробнее</a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</section>

@endsection
