@extends('layouts.admin')
@section('title', 'Заказ #' . $order->id)

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Заказ #{{ $order->id }}</h5>
  <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Назад</a>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="admin-form-card mb-4">
      <h6 class="fw-bold mb-3">Состав заказа</h6>
      <table class="table mb-0">
        <thead class="table-light"><tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Сумма</th></tr></thead>
        <tbody>
          @foreach($order->items as $item)
            <tr>
              <td>{{ $item->product->name }}</td>
              <td>{{ number_format($item->price, 0, '.', ' ') }} ₽</td>
              <td>{{ $item->quantity }}</td>
              <td class="fw-bold">{{ number_format($item->price * $item->quantity, 0, '.', ' ') }} ₽</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3" class="fw-bold text-end">Итого:</td>
            <td class="fw-bold text-gold fs-5">{{ number_format($order->total, 0, '.', ' ') }} ₽</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="admin-form-card mb-3">
      <h6 class="fw-bold mb-3">Информация о заказе</h6>
      <div class="mb-2"><span class="text-muted small">Клиент:</span><br><strong>{{ $order->user->name }}</strong></div>
      <div class="mb-2"><span class="text-muted small">Email:</span><br>{{ $order->user->email }}</div>
      <div class="mb-2"><span class="text-muted small">Адрес:</span><br>{{ $order->delivery_address }}</div>
      @if($order->comment)
        <div class="mb-2"><span class="text-muted small">Комментарий:</span><br>{{ $order->comment }}</div>
      @endif
      <div class="mb-3"><span class="text-muted small">Дата:</span><br>{{ $order->created_at->format('d.m.Y H:i') }}</div>
      <hr>
      <div class="mb-2"><span class="text-muted small">Текущий статус:</span><br>
        <span class="badge badge-status-{{ $order->status }}">{{ $order->status_label }}</span>
      </div>
    </div>
    @if(auth()->user()->isAdmin())
      <div class="admin-form-card">
        <h6 class="fw-bold mb-3">Изменить статус</h6>
        <form method="POST" action="{{ route('admin.orders.status', $order) }}">
          @csrf
          <select name="status" class="form-select form-select-sm mb-2">
            @foreach(['pending'=>'Ожидает','processing'=>'В обработке','shipped'=>'Отправлен','completed'=>'Выполнен','cancelled'=>'Отменён'] as $val=>$label)
              <option value="{{ $val }}" {{ $order->status == $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
          <button type="submit" class="btn btn-gold btn-sm w-100">Обновить статус</button>
        </form>
      </div>
    @endif
  </div>
</div>

@endsection
