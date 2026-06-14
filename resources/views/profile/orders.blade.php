@extends('layouts.app')
@section('title', 'Мои заказы')

@section('content')

<div class="section-alt py-4">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
      <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
      <li class="breadcrumb-item"><a href="{{ route('profile.index') }}">Личный кабинет</a></li>
      <li class="breadcrumb-item active">Мои заказы</li>
    </ol></nav>
    <h1 class="section-title mb-0">Мои заказы</h1>
  </div>
</div>

<section class="section">
  <div class="container">
    @if($orders->isEmpty())
      <div class="text-center py-5">
        <div style="font-size:4rem">📦</div>
        <h4>Заказов пока нет</h4>
        <p class="text-muted">Перейдите в каталог и сделайте первую покупку</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-gold">В каталог</a>
      </div>
    @else
      <div class="admin-table-card">
        <div class="card-header">
          <span>История заказов</span>
        </div>
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>№ заказа</th>
                <th>Дата</th>
                <th>Товаров</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @foreach($orders as $order)
                <tr class="order-row">
                  <td class="fw-bold">#{{ $order->id }}</td>
                  <td class="text-muted small">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                  <td>{{ $order->items->count() }} шт.</td>
                  <td class="fw-bold text-gold">{{ number_format($order->total, 0, '.', ' ') }} ₽</td>
                  <td>
                    <span class="badge badge-status-{{ $order->status }}">{{ $order->status_label }}</span>
                  </td>
                  <td>
                    <a href="{{ route('profile.order.show', $order) }}" class="btn btn-sm btn-outline-gold">
                      <i class="bi bi-eye"></i>
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      <div class="mt-3">{{ $orders->links() }}</div>
    @endif
  </div>
</section>

@endsection
