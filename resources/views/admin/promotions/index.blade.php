@extends('layouts.admin')
@section('title', 'Акции')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Акции и скидки</h5>
  <a href="{{ route('admin.promotions.create') }}" class="btn btn-gold btn-sm"><i class="bi bi-plus-lg me-1"></i>Добавить</a>
</div>

<div class="admin-table-card">
  <div class="card-header"><i class="bi bi-megaphone me-1"></i>Список акций</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light"><tr>
        <th>Название</th><th>Скидка</th><th>Период</th><th>Статус</th><th>Действия</th>
      </tr></thead>
      <tbody>
        @foreach($promotions as $promo)
          <tr>
            <td class="fw-semibold">{{ $promo->title }}</td>
            <td>{{ $promo->discount_percent ? $promo->discount_percent . '%' : '—' }}</td>
            <td class="small text-muted">{{ $promo->starts_at->format('d.m.Y') }} — {{ $promo->ends_at->format('d.m.Y') }}</td>
            <td>
              <span class="badge {{ $promo->is_active ? 'bg-success' : 'bg-secondary' }}">
                {{ $promo->is_active ? 'Активна' : 'Неактивна' }}
              </span>
            </td>
            <td>
              <a href="{{ route('admin.promotions.edit', $promo) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
              <form method="POST" action="{{ route('admin.promotions.destroy', $promo) }}" class="d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Удалить акцию?"><i class="bi bi-trash3"></i></button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="p-3">{{ $promotions->links() }}</div>
</div>

@endsection
