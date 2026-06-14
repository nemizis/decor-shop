<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Декор для дома') — Интернет-магазин</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  @stack('styles')
</head>
<body>

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">
      <i class="bi bi-house-heart-fill"></i> Декор<span>Дом</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">О нас</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}" href="{{ route('catalog.index') }}">Каталог</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('reviews.*') ? 'active' : '' }}" href="{{ route('reviews.index') }}">Отзывы</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('contacts.*') ? 'active' : '' }}" href="{{ route('contacts.index') }}">Контакты</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('promotions.*') ? 'active' : '' }}" href="{{ route('promotions.index') }}">
            <i class="bi bi-tag-fill text-danger"></i> Акции
          </a>
        </li>
      </ul>
      <ul class="navbar-nav gap-1 align-items-lg-center">
        @auth
          <li class="nav-item">
            <a class="nav-link position-relative" href="{{ route('cart.index') }}">
              <i class="bi bi-cart3"></i> Корзина
              @php $cartCount = auth()->user()->cartItems()->count(); @endphp
              @if($cartCount > 0)
                <span id="cart-badge" class="badge rounded-pill bg-danger position-absolute top-0 start-100 translate-middle" style="font-size:.6rem">{{ $cartCount }}</span>
              @else
                <span id="cart-badge" class="badge rounded-pill bg-danger position-absolute top-0 start-100 translate-middle" style="display:none">0</span>
              @endif
            </a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="bi bi-person me-2"></i>Профиль</a></li>
              <li><a class="dropdown-item" href="{{ route('profile.orders') }}"><i class="bi bi-bag me-2"></i>Мои заказы</a></li>
              @if(auth()->user()->isAdmin())
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-warning" href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-check me-2"></i>Панель управления</a></li>
              @elseif(auth()->user()->isModerator())
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-warning" href="{{ route('admin.reviews.index') }}"><i class="bi bi-shield-check me-2"></i>Модерация отзывов</a></li>
              @endif
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Выйти</button>
                </form>
              </li>
            </ul>
          </li>
        @else
          <li class="nav-item">
            <a class="nav-link" href="{{ route('cart.index') }}"><i class="bi bi-cart3"></i> Корзина</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-outline-gold ms-2" href="{{ route('login') }}">Войти</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-gold ms-1" href="{{ route('register') }}">Регистрация</a>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

{{-- Flash messages --}}
<div class="container mt-3">
  @if(session('success'))
    <div class="alert alert-success alert-auto alert-dismissible d-flex align-items-center">
      <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
      <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger alert-auto alert-dismissible d-flex align-items-center">
      <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
      <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
  @endif
</div>

<main>
  @yield('content')
</main>

<footer>
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <h5><i class="bi bi-house-heart-fill"></i> ДекорДом</h5>
        <p class="small opacity-75">Мы создаём уютные интерьеры с любовью. Широкий ассортимент товаров для декора дома с доставкой по всей России.</p>
        <div class="social-links mt-3">
          <a href="#" class="social-link"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="social-link"><i class="bi bi-telegram"></i></a>
          <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social-link"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
      <div class="col-lg-2 col-6">
        <h5>Навигация</h5>
        <ul class="list-unstyled small">
          <li class="mb-1"><a href="{{ route('home') }}">Главная</a></li>
          <li class="mb-1"><a href="{{ route('about') }}">О нас</a></li>
          <li class="mb-1"><a href="{{ route('catalog.index') }}">Каталог</a></li>
          <li class="mb-1"><a href="{{ route('promotions.index') }}">Акции</a></li>
          <li class="mb-1"><a href="{{ route('reviews.index') }}">Отзывы</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-6">
        <h5>Покупателям</h5>
        <ul class="list-unstyled small">
          <li class="mb-1"><a href="{{ route('cart.index') }}">Корзина</a></li>
          <li class="mb-1"><a href="{{ route('register') }}">Регистрация</a></li>
          <li class="mb-1"><a href="{{ route('profile.orders') }}">Мои заказы</a></li>
          <li class="mb-1"><a href="{{ route('contacts.index') }}">Доставка и оплата</a></li>
        </ul>
      </div>
      <div class="col-lg-3">
        <h5>Контакты</h5>
        <ul class="list-unstyled small">
          <li class="mb-2"><i class="bi bi-telephone me-2"></i>+7 (800) 123-45-67</li>
          <li class="mb-2"><i class="bi bi-envelope me-2"></i>info@decor-dom.ru</li>
          <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>г. Москва, ул. Декоративная, д. 1</li>
          <li class="mb-2"><i class="bi bi-clock me-2"></i>Пн–Пт 9:00–20:00, Сб–Вс 10:00–18:00</li>
        </ul>
      </div>
    </div>
    <hr class="footer-divider">
    <div class="d-flex flex-wrap justify-content-between align-items-center small opacity-75">
      <span>© {{ date('Y') }} ДекорДом</span>
      <span>Земнович Руслан Ярославович · Студент. Группа ЭдИС-242/2</span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
