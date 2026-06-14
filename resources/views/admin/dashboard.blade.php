@extends('layouts.admin')
@section('title', 'Дашборд')

@section('content')

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-2">
    <div class="stat-card">
      <div class="stat-value">{{ $stats['users'] }}</div>
      <div class="stat-label"><i class="bi bi-people me-1"></i>Пользователи</div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card blue">
      <div class="stat-value">{{ $stats['products'] }}</div>
      <div class="stat-label"><i class="bi bi-box-seam me-1"></i>Товары</div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card orange">
      <div class="stat-value">{{ $stats['orders'] }}</div>
      <div class="stat-label"><i class="bi bi-bag-check me-1"></i>Заказы</div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card red">
      <div class="stat-value">{{ $stats['pending_reviews'] }}</div>
      <div class="stat-label"><i class="bi bi-chat-square me-1"></i>На модерации</div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card green">
      <div class="stat-value">{{ number_format($stats['revenue'], 0, '.', ' ') }}</div>
      <div class="stat-label"><i class="bi bi-currency-dollar me-1"></i>Выручка (₽)</div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card purple">
      <div class="stat-value">{{ $stats['pending_orders'] }}</div>
      <div class="stat-label"><i class="bi bi-hourglass-split me-1"></i>Новые заказы</div>
    </div>
  </div>
</div>

<div class="row g-4">
  {{-- Recent Orders --}}
  <div class="col-lg-6">
    <div class="admin-table-card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-bag-check me-1"></i>Последние заказы</span>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-light">Все</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0 small">
          <thead class="table-light"><tr>
            <th>№</th><th>Клиент</th><th>Сумма</th><th>Статус</th>
          </tr></thead>
          <tbody>
            @foreach($recentOrders as $order)
              <tr>
                <td><a href="{{ route('admin.orders.show', $order) }}">#{{ $order->id }}</a></td>
                <td>{{ $order->user->name }}</td>
                <td class="fw-bold">{{ number_format($order->total, 0, '.', ' ') }} ₽</td>
                <td><span class="badge badge-status-{{ $order->status }}">{{ $order->status_label }}</span></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- Pending Reviews --}}
  <div class="col-lg-6">
    <div class="admin-table-card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-chat-square-text me-1"></i>Отзывы на модерации</span>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-outline-light">Все</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0 small">
          <thead class="table-light"><tr>
            <th>Автор</th><th>Товар</th><th>Оценка</th><th>Действия</th>
          </tr></thead>
          <tbody>
            @forelse($pendingReviews as $review)
              <tr>
                <td>{{ $review->user->name }}</td>
                <td>{{ Str::limit($review->product->name, 25) }}</td>
                <td>
                  <span class="review-stars" style="font-size:.9rem">
                    @for($i=1;$i<=5;$i++) {{ $i <= $review->rating ? '★' : '☆' }} @endfor
                  </span>
                </td>
                <td>
                  <form method="POST" action="{{ route('admin.reviews.approve', $review) }}" class="d-inline">
                    @csrf <button class="btn btn-xs btn-success" style="font-size:.7rem;padding:.2rem .5rem">✓</button>
                  </form>
                  <form method="POST" action="{{ route('admin.reviews.reject', $review) }}" class="d-inline">
                    @csrf <button class="btn btn-xs btn-danger" style="font-size:.7rem;padding:.2rem .5rem">✗</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-3">Нет отзывов на модерации</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

@endsection
