<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Панель управления') — ДекорДом Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body style="background:#F5F5F5">

{{-- Admin Sidebar --}}
<div class="admin-sidebar">
  <div class="admin-sidebar-brand">
    <i class="bi bi-house-heart-fill"></i> ДекорДом
    <div style="font-size:.7rem;color:rgba(255,255,255,.4);font-weight:400">Панель управления</div>
  </div>
  <nav class="mt-2">
    @if(auth()->user()->isAdmin())
      <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Дашборд
      </a>
      <div style="padding:.5rem 1.5rem;font-size:.7rem;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:1px;margin-top:.5rem">Каталог</div>
      <a href="{{ route('admin.products.index') }}" class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
        <i class="bi bi-box-seam"></i> Товары
      </a>
      <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
        <i class="bi bi-tags"></i> Категории
      </a>
    @endif
    <div style="padding:.5rem 1.5rem;font-size:.7rem;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:1px;margin-top:.5rem">Модерация</div>
    <a href="{{ route('admin.reviews.index') }}" class="admin-nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
      <i class="bi bi-chat-square-text"></i> Отзывы
    </a>
    <a href="{{ route('admin.orders.index') }}" class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
      <i class="bi bi-bag-check"></i> Заказы@if(auth()->user()->isModerator()) <span style="font-size:.7rem;opacity:.6">(просмотр)</span>@endif
    </a>
    @if(auth()->user()->isAdmin())
      <div style="padding:.5rem 1.5rem;font-size:.7rem;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:1px;margin-top:.5rem">Магазин</div>
      <a href="{{ route('admin.promotions.index') }}" class="admin-nav-link {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}">
        <i class="bi bi-megaphone"></i> Акции
      </a>
      <div style="padding:.5rem 1.5rem;font-size:.7rem;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:1px;margin-top:.5rem">Система</div>
      <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Пользователи
      </a>
    @endif
    <hr style="border-color:rgba(255,255,255,.1);margin:1rem 0">
    <a href="{{ route('home') }}" class="admin-nav-link">
      <i class="bi bi-globe"></i> На сайт
    </a>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="admin-nav-link w-100 text-start border-0" style="background:none;cursor:pointer">
        <i class="bi bi-box-arrow-right"></i> Выйти
      </button>
    </form>
  </nav>
</div>

{{-- Admin Content --}}
<div class="admin-content">
  <div class="admin-topbar">
    <h6 class="mb-0 fw-bold">@yield('title', 'Панель управления')</h6>
    <div class="d-flex align-items-center gap-2">
      <span class="small text-muted">{{ auth()->user()->name }}</span>
      <span class="badge" style="background:var(--gold)">{{ auth()->user()->role->label }}</span>
    </div>
  </div>

  <div class="admin-main">
    @if(session('success'))
      <div class="alert alert-success alert-auto alert-dismissible d-flex align-items-center mb-3">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
      </div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger alert-auto alert-dismissible d-flex align-items-center mb-3">
        <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @yield('content')
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
