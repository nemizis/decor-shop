@extends('layouts.app')
@section('title', 'Главная')

@section('content')

{{-- Hero Slider --}}
<section class="hero-slider">
  <div class="hero-slide hero-slide-1 active">
    <div class="container">
      <div class="hero-content">
        <p style="font-size:.9rem;text-transform:uppercase;letter-spacing:2px;opacity:.8">Новая коллекция 2026</p>
        <h1>Создайте уют в вашем доме</h1>
        <p>Изысканный декор для каждого уголка вашего пространства. Скандинавский стиль, бохо и классика.</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-gold btn-lg me-2">
          <i class="bi bi-grid-3x3-gap me-1"></i> Смотреть каталог
        </a>
        <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg">О нас</a>
      </div>
    </div>
  </div>
  <div class="hero-slide hero-slide-2">
    <div class="container">
      <div class="hero-content">
        <p style="font-size:.9rem;text-transform:uppercase;letter-spacing:2px;opacity:.8">Горячие предложения</p>
        <h1>Акции и скидки до 30%</h1>
        <p>Только ограниченное время! Успейте обновить интерьер по выгодным ценам.</p>
        <a href="{{ route('promotions.index') }}" class="btn btn-gold btn-lg me-2">
          <i class="bi bi-tag-fill me-1"></i> Смотреть акции
        </a>
      </div>
    </div>
  </div>
  <div class="hero-slide hero-slide-3">
    <div class="container">
      <div class="hero-content">
        <p style="font-size:.9rem;text-transform:uppercase;letter-spacing:2px;opacity:.8">Отзывы клиентов</p>
        <h1>Тысячи довольных покупателей</h1>
        <p>Убедитесь сами — читайте отзывы реальных покупателей о наших товарах.</p>
        <a href="{{ route('reviews.index') }}" class="btn btn-gold btn-lg me-2">
          <i class="bi bi-star-fill me-1"></i> Читать отзывы
        </a>
      </div>
    </div>
  </div>
  <button class="hero-arrow prev"><i class="bi bi-chevron-left"></i></button>
  <button class="hero-arrow next"><i class="bi bi-chevron-right"></i></button>
  <div class="hero-nav">
    <button class="hero-dot active"></button>
    <button class="hero-dot"></button>
    <button class="hero-dot"></button>
  </div>
</section>

{{-- About mini-block --}}
<section class="section section-alt">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <h2 class="section-title">Почему выбирают нас?</h2>
        <div class="about-feature">
          <div class="about-icon"><i class="bi bi-award"></i></div>
          <div class="about-feature-text">
            <h5>Проверенное качество</h5>
            <p class="text-muted small mb-0">Мы тщательно отбираем каждый товар, чтобы вы получили только лучшее для вашего дома.</p>
          </div>
        </div>
        <div class="about-feature">
          <div class="about-icon"><i class="bi bi-truck"></i></div>
          <div class="about-feature-text">
            <h5>Быстрая доставка</h5>
            <p class="text-muted small mb-0">Доставим ваш заказ по всей России в кратчайшие сроки — от 1 до 7 рабочих дней.</p>
          </div>
        </div>
        <div class="about-feature">
          <div class="about-icon"><i class="bi bi-headset"></i></div>
          <div class="about-feature-text">
            <h5>Поддержка 7 дней в неделю</h5>
            <p class="text-muted small mb-0">Наши специалисты всегда готовы помочь с выбором и ответить на любые вопросы.</p>
          </div>
        </div>
        <a href="{{ route('about') }}" class="btn btn-outline-gold mt-2">Подробнее о нас</a>
      </div>
      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-6">
            <div class="text-center p-4 bg-white rounded-xl shadow-soft">
              <div style="font-size:3rem;font-weight:900;color:var(--gold)">5+</div>
              <div class="small text-muted">лет на рынке</div>
            </div>
          </div>
          <div class="col-6">
            <div class="text-center p-4 bg-white rounded-xl shadow-soft">
              <div style="font-size:3rem;font-weight:900;color:var(--gold)">3K+</div>
              <div class="small text-muted">товаров в каталоге</div>
            </div>
          </div>
          <div class="col-6">
            <div class="text-center p-4 bg-white rounded-xl shadow-soft">
              <div style="font-size:3rem;font-weight:900;color:var(--gold)">15K</div>
              <div class="small text-muted">довольных клиентов</div>
            </div>
          </div>
          <div class="col-6">
            <div class="text-center p-4 bg-white rounded-xl shadow-soft">
              <div style="font-size:3rem;font-weight:900;color:var(--gold)">98%</div>
              <div class="small text-muted">положительных отзывов</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- Featured Products --}}
<section class="section">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="section-title mb-0">Популярные товары</h2>
      <a href="{{ route('catalog.index') }}" class="btn btn-outline-gold">Весь каталог <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
      @foreach($featured as $product)
        <div class="col-sm-6 col-lg-3">
          <div class="product-card">
            <a href="{{ route('catalog.show', $product) }}">
              <div class="product-card-img-placeholder">
                <i class="bi bi-image"></i>
              </div>
            </a>
            <div class="product-card-body">
              <div class="product-card-category">{{ $product->category->name }}</div>
              <a href="{{ route('catalog.show', $product) }}" class="text-decoration-none">
                <div class="product-card-title">{{ $product->name }}</div>
              </a>
              <div class="d-flex align-items-baseline mt-auto">
                <span class="product-card-price">{{ number_format($product->price, 0, '.', ' ') }} ₽</span>
                @if($product->old_price)
                  <span class="product-card-old-price">{{ number_format($product->old_price, 0, '.', ' ') }} ₽</span>
                  <span class="badge-discount ms-2">−{{ $product->discount_percent }}%</span>
                @endif
              </div>
            </div>
            <div class="product-card-footer">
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
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- Promotions --}}
@if($promotions->count())
<section class="section section-alt">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="section-title mb-0">Текущие акции</h2>
      <a href="{{ route('promotions.index') }}" class="btn btn-outline-gold">Все акции <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
      @foreach($promotions as $promo)
        <div class="col-md-4">
          <div class="promo-card">
            <div class="promo-card-body">
              @if($promo->discount_percent)
                <div class="promo-discount-badge">−{{ $promo->discount_percent }}%</div>
              @endif
              <h5 class="fw-bold">{{ $promo->title }}</h5>
              <p class="text-muted small">{{ Str::limit($promo->description, 100) }}</p>
              <div class="promo-dates">
                <i class="bi bi-calendar3 me-1"></i>
                {{ $promo->starts_at->format('d.m.Y') }} — {{ $promo->ends_at->format('d.m.Y') }}
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- Reviews --}}
@if($reviews->count())
<section class="section">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="section-title mb-0">Отзывы покупателей</h2>
      <a href="{{ route('reviews.index') }}" class="btn btn-outline-gold">Все отзывы <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
      @foreach($reviews as $review)
        <div class="col-md-4">
          <div class="review-card">
            <div class="review-author">
              <div class="review-avatar">{{ mb_strtoupper(mb_substr($review->user->name, 0, 1)) }}</div>
              <div>
                <div class="fw-semibold">{{ $review->user->name }}</div>
                <div class="review-product">{{ $review->product->name }}</div>
              </div>
            </div>
            <div class="review-stars mb-2">
              @for($i=1;$i<=5;$i++) {{ $i <= $review->rating ? '★' : '☆' }} @endfor
            </div>
            <p class="small text-muted mb-0">{{ Str::limit($review->text, 150) }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- CTA --}}
<section class="section section-dark">
  <div class="container text-center">
    <h2 class="mb-3" style="color:#fff">Нужна помощь с выбором?</h2>
    <p class="mb-4 opacity-75">Наши консультанты помогут подобрать идеальный декор для вашего интерьера</p>
    <a href="{{ route('contacts.index') }}" class="btn btn-gold btn-lg me-3">
      <i class="bi bi-chat-dots me-1"></i> Написать нам
    </a>
    <a href="tel:+78001234567" class="btn btn-outline-light btn-lg">
      <i class="bi bi-telephone me-1"></i> +7 (800) 123-45-67
    </a>
  </div>
</section>

@endsection
