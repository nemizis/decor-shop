@extends('layouts.app')
@section('title', 'Заказ #' . $order->id)

@section('content')

<div class="section-alt py-4">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
      <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
      <li class="breadcrumb-item"><a href="{{ route('profile.orders') }}">Мои заказы</a></li>
      <li class="breadcrumb-item active">Заказ #{{ $order->id }}</li>
    </ol></nav>
    <h1 class="section-title mb-0">Заказ #{{ $order->id }}</h1>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="bg-white rounded-xl shadow-soft p-4 mb-4">
          <h5 class="fw-bold mb-3">Состав заказа</h5>
          @foreach($order->items as $item)
            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
              <div class="cart-item-img d-flex align-items-center justify-content-center" style="background:var(--beige-pale)">
                <i class="bi bi-image" style="font-size:1.2rem;color:var(--gold-light)"></i>
              </div>
              <div class="flex-grow-1">
                <div class="fw-semibold">{{ $item->product->name }}</div>
                <div class="small text-muted">{{ $item->quantity }} шт. × {{ number_format($item->price, 0, '.', ' ') }} ₽</div>
              </div>
              <div class="fw-bold">{{ number_format($item->price * $item->quantity, 0, '.', ' ') }} ₽</div>
            </div>
          @endforeach
          <div class="d-flex justify-content-between fw-bold fs-5 pt-2">
            <span>Итого:</span>
            <span class="text-gold">{{ number_format($order->total, 0, '.', ' ') }} ₽</span>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="cart-summary">
          <h5 class="fw-bold mb-3">Информация о заказе</h5>
          <div class="mb-2">
            <span class="small text-muted">Статус:</span>
            <span class="badge badge-status-{{ $order->status }} ms-1">{{ $order->status_label }}</span>
          </div>
          <div class="mb-2">
            <span class="small text-muted">Дата заказа:</span><br>
            <span class="small">{{ $order->created_at->format('d.m.Y H:i') }}</span>
          </div>
          <div class="mb-2">
            <span class="small text-muted">Адрес доставки:</span><br>
            <span class="small">{{ $order->delivery_address }}</span>
          </div>
          @if($order->comment)
            <div class="mb-2">
              <span class="small text-muted">Комментарий:</span><br>
              <span class="small">{{ $order->comment }}</span>
            </div>
          @endif
          <a href="{{ route('profile.orders') }}" class="btn btn-outline-gold w-100 mt-3">
            <i class="bi bi-arrow-left me-1"></i>Назад к заказам
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
