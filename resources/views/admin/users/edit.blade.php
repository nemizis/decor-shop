@extends('layouts.admin')
@section('title', 'Редактировать пользователя')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Редактировать: {{ $user->name }}</h5>
  <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Назад</a>
</div>

<div class="admin-form-card" style="max-width:600px">
  <form method="POST" action="{{ route('admin.users.update', $user) }}">
    @csrf @method('PUT')
    <div class="row g-3">
      <div class="col-sm-6">
        <label class="form-label">Имя *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-sm-6">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-sm-6">
        <label class="form-label">Телефон</label>
        <input type="tel" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
      </div>
      <div class="col-sm-6">
        <label class="form-label">Роль *</label>
        <select name="role_id" class="form-select @error('role_id') is-invalid @enderror">
          @foreach($roles as $role)
            <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
              {{ $role->label }}
            </option>
          @endforeach
        </select>
        @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-12">
        <label class="form-label">Адрес</label>
        <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}">
      </div>
      <div class="col-12"><hr><h6 class="text-muted">Изменить пароль (оставьте пустым)</h6></div>
      <div class="col-sm-6">
        <label class="form-label">Новый пароль</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-sm-6">
        <label class="form-label">Повторите пароль</label>
        <input type="password" name="password_confirmation" class="form-control">
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-gold"><i class="bi bi-check-circle me-1"></i>Сохранить</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary ms-2">Отмена</a>
      </div>
    </div>
  </form>
</div>

@endsection
