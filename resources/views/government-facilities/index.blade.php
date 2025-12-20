@extends('layouts.app')

@section('title', 'إدارة التسهيلات الحكومية')
@section('page-title', 'إدارة التسهيلات الحكومية')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-building me-2"></i>
                قائمة التسهيلات الحكومية
            </h5>
            <a href="{{ route('government-facilities.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة تسهيل حكومي جديد
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" action="{{ route('government-facilities.index') }}" class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">البحث</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="اسم التسهيل، الجهة...">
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
                <label class="form-label">نوع التسهيل</label>
                <select name="facility_type" class="form-select">
                    <option value="">جميع الأنواع</option>
                    @foreach($facilityTypes as $type)
                        <option value="{{ $type }}" {{ request('facility_type') == $type ? 'selected' : '' }}>
                            {{ $type }}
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
                    <a href="{{ route('government-facilities.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>إعادة تعيين
                    </a>
                </div>
            </div>
        </form>

        @if($facilities->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم التسهيل</th>
                        <th>الجهة المقدمة</th>
                        <th>نوع التسهيل</th>
                        <th>الحالة</th>
                        <th>المشاهدات</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($facilities as $facility)
                    <tr class="{{ !$facility->is_active ? 'table-secondary' : '' }}">
                        <td>
                            @if($facility->is_featured)
                                <i class="bi bi-star-fill text-warning" title="مميز"></i>
                            @endif
                            {{ $facility->id }}
                        </td>
                        <td>
                            <strong>{{ $facility->title }}</strong>
                            @if($facility->short_description)
                                <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($facility->short_description, 50) }}</small>
                            @endif
                        </td>
                        <td>
                            {{ $facility->providing_authority ?? '-' }}
                        </td>
                        <td>
                            @if($facility->facility_type)
                                <span class="badge bg-info">{{ $facility->facility_type }}</span>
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
                                $color = $statusColors[$facility->status] ?? 'secondary';
                                $statusNames = [
                                    'draft' => 'مسودة',
                                    'published' => 'منشور',
                                    'archived' => 'مؤرشف',
                                ];
                            @endphp
                            <span class="badge bg-{{ $color }}">{{ $statusNames[$facility->status] ?? $facility->status }}</span>
                        </td>
                        <td>{{ $facility->views_count }}</td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('government-facilities.show', $facility) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> عرض
                                </a>
                                <a href="{{ route('government-facilities.edit', $facility) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                                <form action="{{ route('government-facilities.toggle-featured', $facility) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $facility->is_featured ? 'btn-warning' : 'btn-outline-warning' }}" title="{{ $facility->is_featured ? 'إلغاء التمييز' : 'تمييز' }}">
                                        <i class="bi bi-star{{ $facility->is_featured ? '-fill' : '' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('government-facilities.toggle-active', $facility) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $facility->is_active ? 'btn-secondary' : 'btn-success' }}" title="{{ $facility->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                        <i class="bi bi-toggle-{{ $facility->is_active ? 'on' : 'off' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('government-facilities.destroy', $facility) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا التسهيل؟');">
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
            {{ $facilities->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-building" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">لا توجد تسهيلات حكومية بعد</p>
            <a href="{{ route('government-facilities.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة أول تسهيل حكومي
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

