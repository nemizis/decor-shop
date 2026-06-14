@extends('layouts.app')
@section('title', 'Отзывы')

@section('content')

<div class="section-alt py-4">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-1">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
        <li class="breadcrumb-item active">Отзывы</li>
      </ol>
    </nav>
    <h1 class="section-title mb-0">Отзывы покупателей</h1>
    <p class="text-muted mt-2">Реальные отзывы реальных покупателей</p>
  </div>
</div>

<section class="section">
  <div class="container">
    @if($reviews->isEmpty())
      <div class="text-center py-5">
        <div style="font-size:4rem">💬</div>
        <h4>Отзывов пока нет</h4>
        <p class="text-muted">Сделайте покупку и поделитесь впечатлением!</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-gold">В каталог</a>
      </div>
    @else
      <div class="row g-4">
        @foreach($reviews as $review)
          <div class="col-md-6 col-lg-4">
            <div class="review-card h-100">
              <div class="review-author">
                <div class="review-avatar">{{ mb_strtoupper(mb_substr($review->user->name, 0, 1)) }}</div>
                <div>
                  <div class="fw-semibold">{{ $review->user->name }}</div>
                  <div class="small text-muted">{{ $review->created_at->format('d.m.Y') }}</div>
                </div>
              </div>
              <div class="review-stars mb-2">
                @for($i=1;$i<=5;$i++) {{ $i <= $review->rating ? '★' : '☆' }} @endfor
              </div>
              <div class="review-product mb-2">
                <i class="bi bi-box-seam me-1"></i>
                <a href="{{ route('catalog.show', $review->product) }}" class="text-muted small">{{ $review->product->name }}</a>
              </div>
              <p class="small text-muted mb-0">{{ $review->text }}</p>
            </div>
          </div>
        @endforeach
      </div>
      <div class="mt-4">{{ $reviews->links() }}</div>
    @endif
  </div>
</section>

@endsection
