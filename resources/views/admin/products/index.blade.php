@extends('layouts.admin')
@section('title', 'Товары')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Все товары ({{ $products->total() }})</h5>
  <a href="{{ route('admin.products.create') }}" class="btn btn-gold btn-sm">
    <i class="bi bi-plus-lg me-1"></i>Добавить товар
  </a>
</div>

<div class="admin-table-card">
  <div class="card-header"><i class="bi bi-box-seam me-1"></i>Список товаров</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light">
        <tr>
          <th>ID</th><th>Название</th><th>Категория</th><th>Цена</th>
          <th>Старая цена</th><th>На складе</th><th>Рекомендуемый</th><th>Действия</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $product)
          <tr>
            <td class="text-muted small">#{{ $product->id }}</td>
            <td class="fw-semibold">{{ $product->name }}</td>
            <td><span class="badge" style="background:var(--beige);color:var(--brown)">{{ $product->category->name }}</span></td>
            <td class="text-gold fw-bold">{{ number_format($product->price, 0, '.', ' ') }} ₽</td>
            <td class="text-muted text-decoration-line-through small">
              {{ $product->old_price ? number_format($product->old_price, 0, '.', ' ') . ' ₽' : '—' }}
            </td>
            <td>
              <span class="{{ $product->stock > 0 ? 'text-success' : 'text-danger' }} fw-semibold">
                {{ $product->stock }}
              </span>
            </td>
            <td>
              {{ $product->is_featured ? '⭐' : '—' }}
            </td>
            <td>
              <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary me-1">
                <i class="bi bi-pencil"></i>
              </a>
              <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Удалить товар «{{ $product->name }}»?">
                  <i class="bi bi-trash3"></i>
                </button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="p-3">{{ $products->links() }}</div>
</div>

@endsection
