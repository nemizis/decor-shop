@extends('layouts.app')
@section('title', 'Личный кабинет')

@section('content')

<div class="section-alt py-4">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
      <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
      <li class="breadcrumb-item active">Личный кабинет</li>
    </ol></nav>
    <h1 class="section-title mb-0">Личный кабинет</h1>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row g-4">
      {{-- Profile sidebar --}}
      <div class="col-lg-3">
        <div class="profile-card">
          <div class="profile-header">
            <div class="profile-avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
            <div>
              <div class="fw-bold">{{ $user->name }}</div>
              <div class="small opacity-75">{{ $user->role->label }}</div>
            </div>
          </div>
          <div class="p-3">
            <nav class="nav flex-column">
              <a class="nav-link px-2 fw-semibold" style="color:var(--gold)" href="{{ route('profile.index') }}">
                <i class="bi bi-person me-2"></i>Мой профиль
              </a>
              <a class="nav-link px-2" href="{{ route('profile.orders') }}">
                <i class="bi bi-bag-check me-2"></i>Мои заказы
              </a>
              <a class="nav-link px-2" href="{{ route('catalog.index') }}">
                <i class="bi bi-grid-3x3-gap me-2"></i>Каталог
              </a>
            </nav>
          </div>
        </div>
      </div>
      {{-- Profile form --}}
      <div class="col-lg-9">
        <div class="bg-white rounded-xl shadow-soft p-4">
          <h5 class="fw-bold mb-4">Редактировать профиль</h5>
          <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            <div class="row g-3">
              <div class="col-sm-6">
                <label class="form-label">Имя *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                  value="{{ old('name', $user->name) }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="col-sm-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                <div class="form-text">Email изменить нельзя</div>
              </div>
              <div class="col-sm-6">
                <label class="form-label">Телефон</label>
                <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                  value="{{ old('phone', $user->phone) }}" placeholder="+7 (___) ___-__-__">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="col-sm-6">
                <label class="form-label">Адрес доставки</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}"
                  placeholder="г. Москва, ул. Примерная, д. 1">
              </div>
              <div class="col-12"><hr></div>
              <div class="col-12">
                <h6 class="fw-bold text-muted">Изменить пароль (оставьте пустым, если не хотите менять)</h6>
              </div>
              <div class="col-sm-6">
                <label class="form-label">Новый пароль</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Минимум 6 символов">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="col-sm-6">
                <label class="form-label">Повторите пароль</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Повторите пароль">
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-gold">
                  <i class="bi bi-check-circle me-1"></i>Сохранить изменения
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
