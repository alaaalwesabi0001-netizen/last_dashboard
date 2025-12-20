@extends('layouts.app')

@section('title', 'إدارة المحتوى')
@section('page-title', 'إدارة المحتوى')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-file-earmark-text me-2"></i>
                قائمة المحتويات
            </h5>
            <a href="{{ route('contents.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة محتوى جديد
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" action="{{ route('contents.index') }}" class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">البحث</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Slug...">
            </div>
            <div class="col-md-3">
                <label class="form-label">الصفحة</label>
                <select name="page_id" class="form-select">
                    <option value="">جميع الصفحات</option>
                    @foreach($pages as $page)
                        <option value="{{ $page->id }}" {{ request('page_id') == $page->id ? 'selected' : '' }}>
                            {{ $page->page_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">الحالة</label>
                <select name="stats" class="form-select">
                    <option value="">الكل</option>
                    <option value="1" {{ request('stats') == '1' ? 'selected' : '' }}>نشط</option>
                    <option value="0" {{ request('stats') == '0' ? 'selected' : '' }}>غير نشط</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>تصفية
                    </button>
                    <a href="{{ route('contents.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>إعادة تعيين
                    </a>
                </div>
            </div>
        </form>

        @if($contents->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الصفحة</th>
                        <th>Slug (عربي)</th>
                        <th>Slug (إنجليزي)</th>
                        <th>الحالة</th>
                        <th>تاريخ الإنشاء</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contents as $content)
                    <tr class="{{ !$content->stats ? 'table-secondary' : '' }}">
                        <td>{{ $content->id }}</td>
                        <td>
                            @if($content->page)
                                <span class="badge bg-primary">{{ $content->page->page_name }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $content->slug ?? '-' }}</td>
                        <td>{{ $content->slug_en ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $content->stats ? 'success' : 'secondary' }}">
                                {{ $content->stats ? 'نشط' : 'غير نشط' }}
                            </span>
                        </td>
                        <td>{{ $content->created_at->format('Y-m-d') }}</td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('contents.show', $content) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> عرض
                                </a>
                                <a href="{{ route('contents.edit', $content) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                                <form action="{{ route('contents.toggle-active', $content) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $content->stats ? 'btn-secondary' : 'btn-success' }}" title="{{ $content->stats ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                        <i class="bi bi-toggle-{{ $content->stats ? 'on' : 'off' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('contents.destroy', $content) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا المحتوى؟');">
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
        @if($contents->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $contents->links() }}
        </div>
        @endif
        @else
        <div class="text-center py-5">
            <i class="bi bi-file-earmark-text" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">لا يوجد محتوى بعد</p>
            <a href="{{ route('contents.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة أول محتوى
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

