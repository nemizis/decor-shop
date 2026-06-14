@extends('layouts.admin')
@section('title', 'Отзывы')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Модерация отзывов</h5>
  <div class="d-flex gap-2">
    <span class="badge bg-warning text-dark">На модерации: {{ $reviews->where('status','pending')->count() }}</span>
  </div>
</div>

<div class="admin-table-card">
  <div class="card-header"><i class="bi bi-chat-square-text me-1"></i>Все отзывы ({{ $reviews->total() }})</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light"><tr>
        <th>Автор</th><th>Товар</th><th>Оценка</th><th>Текст</th><th>Статус</th><th>Дата</th><th>Действия</th>
      </tr></thead>
      <tbody>
        @foreach($reviews as $review)
          <tr>
            <td class="fw-semibold small">{{ $review->user->name }}</td>
            <td class="small">{{ Str::limit($review->product->name, 30) }}</td>
            <td>
              <span class="review-stars" style="font-size:.85rem">
                @for($i=1;$i<=5;$i++) {{ $i <= $review->rating ? '★' : '☆' }} @endfor
              </span>
            </td>
            <td class="small text-muted" style="max-width:200px">{{ Str::limit($review->text, 80) }}</td>
            <td>
              @php $colors = ['pending'=>'warning','approved'=>'success','rejected'=>'danger']; @endphp
              <span class="badge bg-{{ $colors[$review->status] ?? 'secondary' }} text-{{ $review->status=='pending'?'dark':'' }}">
                {{ ['pending'=>'На модерации','approved'=>'Одобрен','rejected'=>'Отклонён'][$review->status] }}
              </span>
            </td>
            <td class="small text-muted">{{ $review->created_at->format('d.m.Y') }}</td>
            <td>
              @if($review->status === 'pending')
                <form method="POST" action="{{ route('admin.reviews.approve', $review) }}" class="d-inline">
                  @csrf <button class="btn btn-sm btn-success" title="Одобрить"><i class="bi bi-check-lg"></i></button>
                </form>
                <form method="POST" action="{{ route('admin.reviews.reject', $review) }}" class="d-inline">
                  @csrf <button class="btn btn-sm btn-warning" title="Отклонить"><i class="bi bi-x-lg"></i></button>
                </form>
              @elseif($review->status === 'approved')
                <form method="POST" action="{{ route('admin.reviews.reject', $review) }}" class="d-inline">
                  @csrf <button class="btn btn-sm btn-warning btn-xs" title="Отклонить"><i class="bi bi-x-lg"></i></button>
                </form>
              @elseif($review->status === 'rejected')
                <form method="POST" action="{{ route('admin.reviews.approve', $review) }}" class="d-inline">
                  @csrf <button class="btn btn-sm btn-success btn-xs" title="Одобрить"><i class="bi bi-check-lg"></i></button>
                </form>
              @endif
              @if(auth()->user()->isAdmin())
                <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="d-inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Удалить отзыв?">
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
  <div class="p-3">{{ $reviews->links() }}</div>
</div>

@endsection
