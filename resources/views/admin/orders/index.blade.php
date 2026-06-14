@extends('layouts.admin')
@section('title', 'Заказы')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Заказы ({{ $orders->total() }})</h5>
</div>

<div class="admin-table-card">
  <div class="card-header"><i class="bi bi-bag-check me-1"></i>Все заказы</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light"><tr>
        <th>№</th><th>Клиент</th><th>Сумма</th><th>Адрес</th><th>Статус</th><th>Дата</th><th>Действия</th>
      </tr></thead>
      <tbody>
        @foreach($orders as $order)
          <tr>
            <td class="fw-bold">#{{ $order->id }}</td>
            <td>
              <div class="fw-semibold small">{{ $order->user->name }}</div>
              <div class="text-muted" style="font-size:.75rem">{{ $order->user->email }}</div>
            </td>
            <td class="fw-bold text-gold">{{ number_format($order->total, 0, '.', ' ') }} ₽</td>
            <td class="small text-muted" style="max-width:180px">{{ Str::limit($order->delivery_address, 40) }}</td>
            <td><span class="badge badge-status-{{ $order->status }}">{{ $order->status_label }}</span></td>
            <td class="small text-muted">{{ $order->created_at->format('d.m.Y H:i') }}</td>
            <td>
              <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-eye"></i>
              </a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="p-3">{{ $orders->links() }}</div>
</div>

@endsection
