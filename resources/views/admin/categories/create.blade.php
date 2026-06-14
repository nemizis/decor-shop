@extends('layouts.admin')
@section('title', 'Добавить категорию')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Добавить категорию</h5>
  <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Назад</a>
</div>
<div class="admin-form-card" style="max-width:500px">
  <form method="POST" action="{{ route('admin.categories.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Название *</label>
      <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
      @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      <div class="form-text">Slug будет сгенерирован автоматически</div>
    </div>
    <button type="submit" class="btn btn-gold"><i class="bi bi-check-circle me-1"></i>Добавить</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary ms-2">Отмена</a>
  </form>
</div>

@endsection
