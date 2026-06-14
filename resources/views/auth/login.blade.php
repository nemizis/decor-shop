@extends('layouts.app')
@section('title', 'Вход')

@section('content')
<section class="section">
  <div class="container" style="max-width:500px">
    <div class="auth-card">
      <div class="text-center mb-4">
        <div style="font-size:2.5rem">🏡</div>
        <h2 class="auth-title mb-1">Добро пожаловать!</h2>
        <p class="text-muted small">Войдите в свой аккаунт</p>
      </div>
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
            placeholder="your@email.com" value="{{ old('email') }}" autofocus>
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label">Пароль</label>
          <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
            placeholder="••••••••">
          @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3 d-flex justify-content-between align-items-center">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Запомнить меня</label>
          </div>
        </div>
        <button type="submit" class="btn btn-gold w-100 btn-lg">Войти</button>
        <div class="text-center mt-3 small text-muted">
          Нет аккаунта? <a href="{{ route('register') }}" class="fw-semibold">Зарегистрируйтесь</a>
        </div>
      </form>
    </div>
  </div>
</section>
@endsection
