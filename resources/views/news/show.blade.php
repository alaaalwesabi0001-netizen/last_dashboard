@extends('layouts.app')

@section('title', 'تفاصيل الخبر')
@section('page-title', 'تفاصيل الخبر')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    تفاصيل الخبر #{{ $news->id }}
                </h5>
                <div>
                    <a href="{{ route('news.edit', $news) }}" class="btn btn-sm btn-warning">تعديل</a>
                    <a href="{{ route('news.index') }}" class="btn btn-sm btn-secondary">رجوع</a>
                </div>
            </div>
            <div class="card-body">
                <h3>{{ $news->title }}</h3>
                @if($news->image)
                    <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="img-fluid mb-3" style="max-height: 400px;">
                @endif
                @if($news->excerpt)
                    <p class="lead">{{ $news->excerpt }}</p>
                @endif
                <div class="mb-3">
                    {!! nl2br(e($news->content)) !!}
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <strong>الفئة:</strong> {{ $news->category->name ?? 'غير محدد' }}<br>
                        <strong>الكاتب:</strong> {{ $news->author->name ?? 'غير محدد' }}<br>
                        <strong>الحالة:</strong> 
                        @php
                            $statusNames = ['draft' => 'مسودة', 'published' => 'منشور', 'archived' => 'مؤرشف'];
                        @endphp
                        <span class="badge bg-{{ $news->status == 'published' ? 'success' : ($news->status == 'archived' ? 'dark' : 'secondary') }}">
                            {{ $statusNames[$news->status] ?? $news->status }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <strong>تاريخ النشر:</strong> {{ $news->published_at ? $news->published_at->format('Y-m-d H:i') : 'غير محدد' }}<br>
                        <strong>المشاهدات:</strong> {{ $news->views_count }}<br>
                        <strong>مميز:</strong> {{ $news->is_featured ? 'نعم' : 'لا' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

