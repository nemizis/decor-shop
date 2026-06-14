@extends('layouts.admin')
@section('title', 'Добавить товар')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Добавить товар</h5>
  <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Назад
  </a>
</div>

<div class="admin-form-card">
  <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
      <div class="col-md-8">
        <label class="form-label">Название товара *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label">Категория *</label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
          <option value="">— Выбрать —</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-12">
        <label class="form-label">Описание</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
      </div>
      <div class="col-md-4">
        <label class="form-label">Цена (₽) *</label>
        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" step="0.01" min="0" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label">Старая цена (₽)</label>
        <input type="number" name="old_price" class="form-control" value="{{ old('old_price') }}" step="0.01" min="0">
      </div>
      <div class="col-md-4">
        <label class="form-label">Количество на складе *</label>
        <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', 0) }}" min="0" required>
        @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label">Изображение</label>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>
      <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
          <label class="form-check-label fw-semibold" for="is_featured">Рекомендуемый товар (⭐ на главной)</label>
        </div>
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-gold">
          <i class="bi bi-check-circle me-1"></i>Добавить товар
        </button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary ms-2">Отмена</a>
      </div>
    </div>
  </form>
</div>

@endsection
