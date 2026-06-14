@extends('layouts.app')
@section('title', 'Акции и скидки')

@section('content')

<div class="section-alt py-4">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
      <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
      <li class="breadcrumb-item active">Акции</li>
    </ol></nav>
    <h1 class="section-title mb-0">Акции и специальные предложения</h1>
    <p class="text-muted mt-2">Актуальные скидки и специальные предложения для наших покупателей</p>
  </div>
</div>

<section class="section">
  <div class="container">
    @if($promotions->isEmpty())
      <div class="text-center py-5">
        <div style="font-size:4rem">🏷️</div>
        <h4>Нет активных акций</h4>
        <p class="text-muted">Следите за нашими обновлениями — скоро появятся новые предложения!</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-gold">В каталог</a>
      </div>
    @else
      <div class="row g-4">
        @foreach($promotions as $promo)
          <div class="col-md-6 col-lg-4">
            <div class="promo-card h-100">
              <div style="background:linear-gradient(135deg,var(--beige) 0%,var(--beige-pale) 100%);height:160px;display:flex;align-items:center;justify-content:center;font-size:5rem">
                🏷️
              </div>
              <div class="promo-card-body">
                @if($promo->discount_percent)
                  <div class="promo-discount-badge">−{{ $promo->discount_percent }}%</div>
                @endif
                <h5 class="fw-bold">{{ $promo->title }}</h5>
                <p class="text-muted small">{{ $promo->description }}</p>
                <div class="promo-dates mb-3">
                  <i class="bi bi-calendar3 me-1"></i>
                  {{ $promo->starts_at->format('d.m.Y') }} — {{ $promo->ends_at->format('d.m.Y') }}
                </div>
                @php $isActive = $promo->starts_at <= now() && $promo->ends_at >= now(); @endphp
                <span class="badge {{ $isActive ? 'bg-success' : 'bg-secondary' }}">
                  {{ $isActive ? 'Активна' : 'Скоро' }}
                </span>
              </div>
            </div>
          </div>
        @endforeach
      </div>
      <div class="mt-5 text-center p-4 bg-white rounded-xl shadow-soft">
        <h5 class="fw-bold mb-2">Хотите узнавать об акциях первыми?</h5>
        <p class="text-muted small mb-3">Зарегистрируйтесь и получайте уведомления о новых скидках</p>
        @guest
          <a href="{{ route('register') }}" class="btn btn-gold">Зарегистрироваться</a>
        @endguest
        @auth
          <a href="{{ route('catalog.index') }}" class="btn btn-gold">Перейти в каталог</a>
        @endauth
      </div>
    @endif
  </div>
</section>

@endsection
