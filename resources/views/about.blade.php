@extends('layouts.app')
@section('title', 'О нас')

@section('content')

<section class="section-alt py-5">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
        <li class="breadcrumb-item active">О нас</li>
      </ol>
    </nav>
    <h1 class="section-title">О компании ДекорДом</h1>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div style="background:linear-gradient(135deg,var(--beige) 0%,var(--beige-pale) 100%);border-radius:var(--radius);padding:3rem;text-align:center;font-size:6rem">
          🏡
        </div>
      </div>
      <div class="col-lg-6">
        <h2 class="fw-bold" style="color:var(--brown)">Наша миссия</h2>
        <p class="text-muted">С 2020 года мы помогаем людям создавать уютные и красивые пространства для жизни. Наша миссия — сделать качественный декор доступным для каждого.</p>
        <p class="text-muted">Мы тщательно отбираем поставщиков и проверяем каждый товар, чтобы вы получили именно то, что ожидали. В нашем каталоге собраны изделия в разных стилях — от минимализма до классики.</p>
        <div class="row g-3 mt-3">
          <div class="col-6">
            <div class="p-3 bg-white rounded-xl shadow-soft text-center">
              <div style="font-size:2rem;font-weight:900;color:var(--gold)">5+</div>
              <div class="small text-muted">лет на рынке</div>
            </div>
          </div>
          <div class="col-6">
            <div class="p-3 bg-white rounded-xl shadow-soft text-center">
              <div style="font-size:2rem;font-weight:900;color:var(--gold)">3K+</div>
              <div class="small text-muted">товаров</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <h2 class="section-title centered">Наши преимущества</h2>
    <div class="row g-4">
      @php
        $advantages = [
          ['bi-award-fill','Только оригинальные товары','Мы работаем напрямую с производителями и проверенными поставщиками.'],
          ['bi-truck-front-fill','Быстрая доставка','Доставляем по всей России за 1–7 рабочих дней. Упаковка обеспечивает сохранность.'],
          ['bi-shield-check-fill','Гарантия возврата','14 дней на возврат без лишних вопросов. Ваш комфорт — наш приоритет.'],
          ['bi-headset','Поддержка 7/7','Консультируем с 9:00 до 20:00 по будням и с 10:00 до 18:00 в выходные.'],
          ['bi-percent','Программа лояльности','Накапливайте бонусы с каждой покупки и получайте скидки.'],
          ['bi-box-seam-fill','Надёжная упаковка','Каждый товар упакован так, чтобы доехать в идеальном состоянии.'],
        ];
      @endphp
      @foreach($advantages as [$icon,$title,$text])
        <div class="col-md-4">
          <div class="text-center p-4 bg-white rounded-xl shadow-soft h-100">
            <div class="about-icon mx-auto mb-3"><i class="bi {{ $icon }}"></i></div>
            <h5 class="fw-bold">{{ $title }}</h5>
            <p class="small text-muted mb-0">{{ $text }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <h2 class="section-title">Наша команда</h2>
        <p class="text-muted">Нашу команду составляют профессионалы с многолетним опытом в сфере декора и дизайна интерьеров. Мы живём этим делом и искренне любим то, что делаем.</p>
        <p class="text-muted">Каждый сотрудник прошёл обучение и готов поделиться экспертными советами по выбору декора.</p>
        <a href="{{ route('contacts.index') }}" class="btn btn-gold mt-2">
          <i class="bi bi-chat-dots me-1"></i> Связаться с нами
        </a>
      </div>
      <div class="col-lg-6">
        <div class="row g-3">
          @php
            $team = [
              ['Мария К.','Основатель и директор','👩‍💼'],
              ['Алексей В.','Главный дизайнер','👨‍🎨'],
              ['Анна Т.','Менеджер по работе с клиентами','👩‍💻'],
              ['Дмитрий Л.','Специалист по логистике','👨‍🔧'],
            ];
          @endphp
          @foreach($team as [$name,$role,$emoji])
            <div class="col-6">
              <div class="text-center p-3 bg-white rounded-xl shadow-soft">
                <div style="font-size:2.5rem">{{ $emoji }}</div>
                <div class="fw-bold small mt-1">{{ $name }}</div>
                <div class="text-muted" style="font-size:.75rem">{{ $role }}</div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
