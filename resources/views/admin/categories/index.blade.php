@extends('layouts.admin')
@section('title', 'Категории')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Категории</h5>
  <a href="{{ route('admin.categories.create') }}" class="btn btn-gold btn-sm">
    <i class="bi bi-plus-lg me-1"></i>Добавить
  </a>
</div>

<div class="admin-table-card">
  <div class="card-header"><i class="bi bi-tags me-1"></i>Список категорий</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light"><tr><th>ID</th><th>Название</th><th>Slug</th><th>Товаров</th><th>Действия</th></tr></thead>
      <tbody>
        @foreach($categories as $cat)
          <tr>
            <td class="text-muted small">#{{ $cat->id }}</td>
            <td class="fw-semibold">{{ $cat->name }}</td>
            <td class="text-muted small">{{ $cat->slug }}</td>
            <td><span class="badge bg-secondary">{{ $cat->products_count }}</span></td>
            <td>
              <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
              <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Удалить категорию «{{ $cat->name }}»? Все товары также будут удалены.">
                  <i class="bi bi-trash3"></i>
                </button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@endsection
