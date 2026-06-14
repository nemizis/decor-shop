@extends('layouts.admin')
@section('title', 'Редактировать товар')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Редактировать: {{ $product->name }}</h5>
  <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Назад
  </a>
</div>

<div class="admin-form-card">
  <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-3">
      <div class="col-md-8">
        <label class="form-label">Название товара *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label">Категория *</label>
        <select name="category_id" class="form-select" required>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-12">
        <label class="form-label">Описание</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
      </div>
      <div class="col-md-4">
        <label class="form-label">Цена (₽) *</label>
        <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Старая цена (₽)</label>
        <input type="number" name="old_price" class="form-control" value="{{ old('old_price', $product->old_price) }}" step="0.01" min="0">
      </div>
      <div class="col-md-4">
        <label class="form-label">Количество на складе *</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" min="0" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Изображение (оставьте пустым для сохранения текущего)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @if($product->image)
          <div class="form-text">Текущее: {{ $product->image }}</div>
        @endif
      </div>
      <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1"
            {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
          <label class="form-check-label fw-semibold" for="is_featured">Рекомендуемый товар (⭐ на главной)</label>
        </div>
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-gold">
          <i class="bi bi-check-circle me-1"></i>Сохранить изменения
        </button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary ms-2">Отмена</a>
      </div>
    </div>
  </form>
</div>

@endsection
