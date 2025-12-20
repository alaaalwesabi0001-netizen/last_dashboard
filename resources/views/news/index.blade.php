@extends('layouts.app')

@section('title', 'إدارة الأخبار')
@section('page-title', 'إدارة الأخبار')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-newspaper me-2"></i>
                قائمة الأخبار
            </h5>
            <a href="{{ route('news.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة خبر جديد
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" action="{{ route('news.index') }}" class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">البحث</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="عنوان، محتوى...">
            </div>
            <div class="col-md-2">
                <label class="form-label">الحالة</label>
                <select name="status" class="form-select">
                    <option value="">جميع الحالات</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>مسودة</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>منشور</option>
                    <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>مؤرشف</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">الفئة</label>
                <select name="category" class="form-select">
                    <option value="">جميع الفئات</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">مميز</label>
                <select name="featured" class="form-select">
                    <option value="">الكل</option>
                    <option value="1" {{ request('featured') == '1' ? 'selected' : '' }}>مميز</option>
                    <option value="0" {{ request('featured') == '0' ? 'selected' : '' }}>غير مميز</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>تصفية
                    </button>
                    <a href="{{ route('news.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>إعادة تعيين
                    </a>
                </div>
            </div>
        </form>

        @if($news->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>العنوان</th>
                        <th>الفئة</th>
                        <th>الكاتب</th>
                        <th>الحالة</th>
                        <th>تاريخ النشر</th>
                        <th>المشاهدات</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($news as $item)
                    <tr class="{{ !$item->is_active ? 'table-secondary' : '' }}">
                        <td>
                            @if($item->is_featured)
                                <i class="bi bi-star-fill text-warning" title="خبر مميز"></i>
                            @endif
                            {{ $item->id }}
                        </td>
                        <td>
                            <strong>{{ $item->title }}</strong>
                            @if($item->excerpt)
                                <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($item->excerpt, 50) }}</small>
                            @endif
                        </td>
                        <td>
                            @if($item->category)
                                <span class="badge bg-info">{{ $item->category->name }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($item->author)
                                {{ $item->author->name }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'draft' => 'secondary',
                                    'published' => 'success',
                                    'archived' => 'dark',
                                ];
                                $color = $statusColors[$item->status] ?? 'secondary';
                                $statusNames = [
                                    'draft' => 'مسودة',
                                    'published' => 'منشور',
                                    'archived' => 'مؤرشف',
                                ];
                            @endphp
                            <span class="badge bg-{{ $color }}">{{ $statusNames[$item->status] ?? $item->status }}</span>
                        </td>
                        <td>
                            @if($item->published_at)
                                {{ $item->published_at->format('Y-m-d') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $item->views_count }}</td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('news.show', $item) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> عرض
                                </a>
                                <a href="{{ route('news.edit', $item) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                                <form action="{{ route('news.toggle-featured', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $item->is_featured ? 'btn-warning' : 'btn-outline-warning' }}" title="{{ $item->is_featured ? 'إلغاء التمييز' : 'تمييز' }}">
                                        <i class="bi bi-star{{ $item->is_featured ? '-fill' : '' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('news.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الخبر؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> حذف
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $news->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-newspaper" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">لا يوجد أخبار بعد</p>
            <a href="{{ route('news.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة أول خبر
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

