@extends('layouts.admin')
@section('title', 'Пользователи')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Пользователи ({{ $users->total() }})</h5>
</div>

<div class="admin-table-card">
  <div class="card-header"><i class="bi bi-people me-1"></i>Список пользователей</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light"><tr>
        <th>ID</th><th>Имя</th><th>Email</th><th>Телефон</th><th>Роль</th><th>Зарегистрирован</th><th>Действия</th>
      </tr></thead>
      <tbody>
        @foreach($users as $user)
          <tr>
            <td class="text-muted small">#{{ $user->id }}</td>
            <td class="fw-semibold">{{ $user->name }}</td>
            <td class="small">{{ $user->email }}</td>
            <td class="small text-muted">{{ $user->phone ?? '—' }}</td>
            <td>
              @php $roleColors = ['admin'=>'danger','moderator'=>'warning','user'=>'secondary']; @endphp
              <span class="badge bg-{{ $roleColors[$user->role->name] ?? 'secondary' }} {{ $user->role->name=='moderator'?'text-dark':'' }}">
                {{ $user->role->label }}
              </span>
            </td>
            <td class="small text-muted">{{ $user->created_at->format('d.m.Y') }}</td>
            <td>
              <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
              @if($user->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Удалить пользователя «{{ $user->name }}»?">
                    <i class="bi bi-trash3"></i>
                  </button>
                </form>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="p-3">{{ $users->links() }}</div>
</div>

@endsection
