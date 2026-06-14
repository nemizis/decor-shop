@extends('layouts.app')
@section('title', 'Оформление заказа')

@section('content')

<div class="section-alt py-4">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
      <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
      <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Корзина</a></li>
      <li class="breadcrumb-item active">Оформление заказа</li>
    </ol></nav>
    <h1 class="section-title mb-0">Оформление заказа</h1>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="bg-white rounded-xl shadow-soft p-4">
          <h5 class="fw-bold mb-3">Данные доставки</h5>
          <form method="POST" action="{{ route('cart.order') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label">Получатель</label>
              <input type="text" class="form-control" value="{{ auth()->user()->name }}" disabled>
            </div>
            <div class="mb-3">
              <label class="form-label">Адрес доставки *</label>
              <textarea name="delivery_address" class="form-control @error('delivery_address') is-invalid @enderror" rows="3"
                placeholder="г. Москва, ул. Примерная, д. 1, кв. 5">{{ old('delivery_address', auth()->user()->address) }}</textarea>
              @error('delivery_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label">Комментарий к заказу</label>
              <textarea name="comment" class="form-control" rows="2" placeholder="Дополнительные пожелания...">{{ old('comment') }}</textarea>
            </div>
            <div class="alert alert-info small">
              <i class="bi bi-info-circle me-1"></i>
              После оформления заказа наш менеджер свяжется с вами для подтверждения доставки.
            </div>
            <button type="submit" class="btn btn-gold btn-lg w-100">
              <i class="bi bi-check-circle me-1"></i> Подтвердить заказ
            </button>
          </form>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="cart-summary">
          <h5 class="fw-bold mb-3">Ваш заказ</h5>
          @foreach($items as $item)
            <div class="d-flex justify-content-between align-items-start mb-2">
              <div class="small">
                <div class="fw-semibold">{{ $item->product->name }}</div>
                <div class="text-muted">{{ $item->quantity }} шт. × {{ number_format($item->product->price, 0, '.', ' ') }} ₽</div>
              </div>
              <span class="small fw-bold text-nowrap ms-2">{{ number_format($item->product->price * $item->quantity, 0, '.', ' ') }} ₽</span>
            </div>
          @endforeach
          <hr class="divider">
          <div class="d-flex justify-content-between fw-bold fs-5">
            <span>Итого:</span>
            <span class="text-gold">{{ number_format($total, 0, '.', ' ') }} ₽</span>
          </div>
          <div class="mt-3 small text-muted">
            <i class="bi bi-truck me-1"></i>Доставка рассчитывается после подтверждения заказа
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
