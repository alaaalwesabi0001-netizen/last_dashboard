@extends('layouts.app')

@section('title', 'إدارة أنواع المحتوى')
@section('page-title', 'إدارة أنواع المحتوى')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-tags me-2"></i>
                قائمة أنواع المحتوى
            </h5>
            <a href="{{ route('content-types.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة نوع محتوى جديد
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" action="{{ route('content-types.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">البحث</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="نوع المحتوى...">
            </div>
            <div class="col-md-2">
                <label class="form-label">الحالة</label>
                <select name="stats" class="form-select">
                    <option value="">الكل</option>
                    <option value="1" {{ request('stats') == '1' ? 'selected' : '' }}>نشط</option>
                    <option value="0" {{ request('stats') == '0' ? 'selected' : '' }}>غير نشط</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>تصفية
                    </button>
                    <a href="{{ route('content-types.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>إعادة تعيين
                    </a>
                </div>
            </div>
        </form>

        @if($contentTypes->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>النوع (عربي)</th>
                        <th>النوع (إنجليزي)</th>
                        <th>عدد المحتويات</th>
                        <th>الحالة</th>
                        <th>تاريخ الإنشاء</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contentTypes as $contentType)
                    <tr class="{{ !$contentType->stats ? 'table-secondary' : '' }}">
                        <td>{{ $contentType->id }}</td>
                        <td><strong>{{ $contentType->type }}</strong></td>
                        <td>{{ $contentType->type_en ?? '-' }}</td>
                        <td>
                            <span class="badge bg-info">{{ $contentType->content_infos_count }}</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $contentType->stats ? 'success' : 'secondary' }}">
                                {{ $contentType->stats ? 'نشط' : 'غير نشط' }}
                            </span>
                        </td>
                        <td>{{ $contentType->created_at->format('Y-m-d') }}</td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('content-types.show', $contentType) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> عرض
                                </a>
                                <a href="{{ route('content-types.edit', $contentType) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                                <form action="{{ route('content-types.toggle-active', $contentType) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $contentType->stats ? 'btn-secondary' : 'btn-success' }}" title="{{ $contentType->stats ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                        <i class="bi bi-toggle-{{ $contentType->stats ? 'on' : 'off' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('content-types.destroy', $contentType) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا النوع؟');">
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
            {{ $contentTypes->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-tags" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">لا توجد أنواع محتوى بعد</p>
            <a href="{{ route('content-types.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة أول نوع محتوى
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

