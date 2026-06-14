@extends('layouts.admin')
@section('title', 'Добавить акцию')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Добавить акцию</h5>
  <a href="{{ route('admin.promotions.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Назад</a>
</div>

<div class="admin-form-card">
  <form method="POST" action="{{ route('admin.promotions.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
      <div class="col-md-8">
        <label class="form-label">Название *</label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label">Скидка (%)</label>
        <input type="number" name="discount_percent" class="form-control" value="{{ old('discount_percent') }}" min="1" max="100">
      </div>
      <div class="col-12">
        <label class="form-label">Описание</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
      </div>
      <div class="col-md-4">
        <label class="form-label">Дата начала *</label>
        <input type="date" name="starts_at" class="form-control @error('starts_at') is-invalid @enderror" value="{{ old('starts_at') }}" required>
        @error('starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label">Дата окончания *</label>
        <input type="date" name="ends_at" class="form-control @error('ends_at') is-invalid @enderror" value="{{ old('ends_at') }}" required>
        @error('ends_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label">Изображение</label>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>
      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
          <label class="form-check-label" for="is_active">Активна</label>
        </div>
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-gold"><i class="bi bi-check-circle me-1"></i>Добавить</button>
        <a href="{{ route('admin.promotions.index') }}" class="btn btn-outline-secondary ms-2">Отмена</a>
      </div>
    </div>
  </form>
</div>

@endsection
