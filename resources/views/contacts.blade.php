@extends('layouts.app')
@section('title', 'Контакты')

@section('content')

<div class="section-alt py-4">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
      <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
      <li class="breadcrumb-item active">Контакты</li>
    </ol></nav>
    <h1 class="section-title mb-0">Контакты</h1>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row g-5">
      {{-- Contact info --}}
      <div class="col-lg-5">
        <h3 class="fw-bold mb-4" style="color:var(--brown)">Свяжитесь с нами</h3>
        <div class="d-flex gap-3 mb-4">
          <div class="about-icon flex-shrink-0"><i class="bi bi-telephone-fill"></i></div>
          <div>
            <div class="fw-semibold">Телефон</div>
            <a href="tel:+78001234567" class="text-muted">+7 (800) 123-45-67 (бесплатно)</a><br>
            <a href="tel:+74951234567" class="text-muted">+7 (495) 123-45-67</a>
          </div>
        </div>
        <div class="d-flex gap-3 mb-4">
          <div class="about-icon flex-shrink-0"><i class="bi bi-envelope-fill"></i></div>
          <div>
            <div class="fw-semibold">Email</div>
            <a href="mailto:info@decor-dom.ru" class="text-muted">info@decor-dom.ru</a><br>
            <a href="mailto:support@decor-dom.ru" class="text-muted">support@decor-dom.ru</a>
          </div>
        </div>
        <div class="d-flex gap-3 mb-4">
          <div class="about-icon flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></div>
          <div>
            <div class="fw-semibold">Адрес</div>
            <span class="text-muted">г. Москва, ул. Декоративная, д. 1, офис 201</span><br>
            <span class="text-muted small">м. Пушкинская, 5 мин пешком</span>
          </div>
        </div>
        <div class="d-flex gap-3 mb-4">
          <div class="about-icon flex-shrink-0"><i class="bi bi-clock-fill"></i></div>
          <div>
            <div class="fw-semibold">Режим работы</div>
            <span class="text-muted">Пн–Пт: 9:00 — 20:00</span><br>
            <span class="text-muted">Сб–Вс: 10:00 — 18:00</span>
          </div>
        </div>
        <div class="mt-4">
          <h6 class="fw-bold mb-2">Мы в соцсетях</h6>
          <div class="social-links">
            <a href="#" class="social-link" style="background:var(--beige);color:var(--brown)"><i class="bi bi-vk"></i></a>
            <a href="#" class="social-link" style="background:var(--beige);color:var(--brown)"><i class="bi bi-telegram"></i></a>
            <a href="#" class="social-link" style="background:var(--beige);color:var(--brown)"><i class="bi bi-instagram"></i></a>
          </div>
        </div>
      </div>
      {{-- Contact form --}}
      <div class="col-lg-7">
        <div class="bg-white rounded-xl shadow-soft p-4 p-lg-5">
          <h3 class="fw-bold mb-4" style="color:var(--brown)">Напишите нам</h3>
          <form method="POST" action="{{ route('contacts.send') }}">
            @csrf
            <div class="row g-3">
              <div class="col-sm-6">
                <label class="form-label">Ваше имя *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                  placeholder="Иван Иванов" value="{{ old('name', auth()->user()?->name) }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="col-sm-6">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                  placeholder="ivan@example.com" value="{{ old('email', auth()->user()?->email) }}">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="col-12">
                <label class="form-label">Тема</label>
                <select name="subject" class="form-select">
                  <option>Вопрос о товаре</option>
                  <option>Статус заказа</option>
                  <option>Возврат и обмен</option>
                  <option>Доставка</option>
                  <option>Другое</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Сообщение *</label>
                <textarea name="message" rows="5" class="form-control @error('message') is-invalid @enderror"
                  placeholder="Расскажите, чем мы можем вам помочь...">{{ old('message') }}</textarea>
                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-gold btn-lg">
                  <i class="bi bi-send me-1"></i> Отправить сообщение
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    {{-- Map placeholder --}}
    <div class="mt-5">
      <div class="rounded-xl overflow-hidden shadow-soft" style="height:350px;background:linear-gradient(135deg,var(--beige) 0%,var(--beige-pale) 100%);display:flex;align-items:center;justify-content:center;flex-direction:column;gap:1rem">
        <i class="bi bi-map" style="font-size:4rem;color:var(--gold-light)"></i>
        <p class="text-muted mb-0">г. Москва, ул. Декоративная, д. 1</p>
      </div>
    </div>
  </div>
</section>

@endsection
