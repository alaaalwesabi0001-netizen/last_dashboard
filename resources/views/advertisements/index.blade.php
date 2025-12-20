@extends('layouts.app')

@section('title', 'إدارة الإعلانات')
@section('page-title', 'إدارة الإعلانات')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-megaphone me-2"></i>
                قائمة الإعلانات
            </h5>
            <a href="{{ route('advertisements.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة إعلان جديد
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" action="{{ route('advertisements.index') }}" class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">البحث</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="عنوان، وصف...">
            </div>
            <div class="col-md-2">
                <label class="form-label">الحالة</label>
                <select name="status" class="form-select">
                    <option value="">جميع الحالات</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>مسودة</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>منتهي</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">الموقع</label>
                <select name="position" class="form-select">
                    <option value="">جميع المواقع</option>
                    <option value="header" {{ request('position') == 'header' ? 'selected' : '' }}>رأس الصفحة</option>
                    <option value="sidebar" {{ request('position') == 'sidebar' ? 'selected' : '' }}>الشريط الجانبي</option>
                    <option value="footer" {{ request('position') == 'footer' ? 'selected' : '' }}>تذييل الصفحة</option>
                    <option value="content" {{ request('position') == 'content' ? 'selected' : '' }}>المحتوى</option>
                    <option value="popup" {{ request('position') == 'popup' ? 'selected' : '' }}>نافذة منبثقة</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>تصفية
                    </button>
                    <a href="{{ route('advertisements.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>إعادة تعيين
                    </a>
                </div>
            </div>
        </form>

        @if($advertisements->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>العنوان</th>
                        <th>الموقع</th>
                        <th>الحالة</th>
                        <th>تاريخ البدء</th>
                        <th>تاريخ الانتهاء</th>
                        <th>النقرات</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($advertisements as $ad)
                    <tr>
                        <td>{{ $ad->id }}</td>
                        <td>
                            <strong>{{ $ad->title }}</strong>
                            @if($ad->image)
                                <br><small class="text-muted">يحتوي على صورة</small>
                            @endif
                        </td>
                        <td>
                            @php
                                $positions = [
                                    'header' => 'رأس الصفحة',
                                    'sidebar' => 'الشريط الجانبي',
                                    'footer' => 'تذييل الصفحة',
                                    'content' => 'المحتوى',
                                    'popup' => 'نافذة منبثقة',
                                ];
                            @endphp
                            <span class="badge bg-info">{{ $positions[$ad->position] ?? $ad->position }}</span>
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'draft' => 'secondary',
                                    'active' => 'success',
                                    'expired' => 'danger',
                                    'inactive' => 'dark',
                                ];
                                $statusNames = [
                                    'draft' => 'مسودة',
                                    'active' => 'نشط',
                                    'expired' => 'منتهي',
                                    'inactive' => 'غير نشط',
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$ad->status] ?? 'secondary' }}">
                                {{ $statusNames[$ad->status] ?? $ad->status }}
                            </span>
                        </td>
                        <td>{{ $ad->start_date ? $ad->start_date->format('Y-m-d') : '-' }}</td>
                        <td>{{ $ad->end_date ? $ad->end_date->format('Y-m-d') : '-' }}</td>
                        <td>{{ $ad->clicks_count }}</td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('advertisements.show', $ad) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> عرض
                                </a>
                                <a href="{{ route('advertisements.edit', $ad) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                                <form action="{{ route('advertisements.toggle-active', $ad) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $ad->is_active ? 'btn-secondary' : 'btn-success' }}">
                                        <i class="bi bi-{{ $ad->is_active ? 'toggle-on' : 'toggle-off' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('advertisements.destroy', $ad) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الإعلان؟');">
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

        <div class="mt-3">
            {{ $advertisements->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-megaphone" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">لا يوجد إعلانات بعد</p>
            <a href="{{ route('advertisements.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة أول إعلان
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

