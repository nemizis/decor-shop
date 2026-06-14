@extends('layouts.app')
@section('title', 'Регистрация')

@section('content')
<section class="section">
  <div class="container" style="max-width:520px">
    <div class="auth-card">
      <div class="text-center mb-4">
        <div style="font-size:2.5rem">✨</div>
        <h2 class="auth-title mb-1">Создать аккаунт</h2>
        <p class="text-muted small">Зарегистрируйтесь, чтобы делать покупки</p>
      </div>
      <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Имя *</label>
          <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
            placeholder="Иван Иванов" value="{{ old('name') }}" autofocus>
          @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
            placeholder="your@email.com" value="{{ old('email') }}">
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label">Телефон</label>
          <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
            placeholder="+7 (___) ___-__-__" value="{{ old('phone') }}">
          @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label">Пароль *</label>
          <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
            placeholder="Минимум 6 символов">
          @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label">Повторите пароль *</label>
          <input type="password" name="password_confirmation" class="form-control" placeholder="Повторите пароль">
        </div>
        <button type="submit" class="btn btn-gold w-100 btn-lg">Зарегистрироваться</button>
        <div class="text-center mt-3 small text-muted">
          Уже есть аккаунт? <a href="{{ route('login') }}" class="fw-semibold">Войдите</a>
        </div>
      </form>
    </div>
  </div>
</section>
@endsection
