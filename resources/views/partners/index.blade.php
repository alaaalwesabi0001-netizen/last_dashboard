@extends('layouts.app')

@section('title', 'إدارة الشركاء')
@section('page-title', 'إدارة الشركاء')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-people me-2"></i>
                قائمة الشركاء
            </h5>
            <a href="{{ route('partners.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة شريك جديد
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" action="{{ route('partners.index') }}" class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">البحث</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="اسم الشريك، النوع...">
            </div>
            <div class="col-md-2">
                <label class="form-label">نوع الشريك</label>
                <select name="partner_type" class="form-select">
                    <option value="">جميع الأنواع</option>
                    @foreach($partnerTypes as $type)
                        <option value="{{ $type }}" {{ request('partner_type') == $type ? 'selected' : '' }}>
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
            <div class="col-md-2">
                <label class="form-label">الحالة</label>
                <select name="active" class="form-select">
                    <option value="">الكل</option>
                    <option value="1" {{ request('active') == '1' ? 'selected' : '' }}>نشط</option>
                    <option value="0" {{ request('active') == '0' ? 'selected' : '' }}>غير نشط</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>تصفية
                    </button>
                    <a href="{{ route('partners.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>إعادة تعيين
                    </a>
                </div>
            </div>
        </form>

        @if($partners->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الشعار</th>
                        <th>اسم الشريك</th>
                        <th>نوع الشريك</th>
                        <th>الموقع الإلكتروني</th>
                        <th>الحالة</th>
                        <th>المشاهدات</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($partners as $partner)
                    <tr class="{{ !$partner->is_active ? 'table-secondary' : '' }}">
                        <td>
                            @if($partner->is_featured)
                                <i class="bi bi-star-fill text-warning" title="مميز"></i>
                            @endif
                            {{ $partner->id }}
                        </td>
                        <td>
                            @if($partner->logo)
                                <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" 
                                     style="max-width: 60px; max-height: 60px; object-fit: contain;" class="img-thumbnail">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $partner->name }}</strong>
                            @if($partner->description)
                                <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($partner->description, 50) }}</small>
                            @endif
                        </td>
                        <td>
                            @if($partner->partner_type)
                                <span class="badge bg-info">{{ $partner->partner_type }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($partner->website)
                                <a href="{{ $partner->website }}" target="_blank" class="text-decoration-none">
                                    {{ \Illuminate\Support\Str::limit($partner->website, 30) }}
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $partner->is_active ? 'success' : 'secondary' }}">
                                {{ $partner->is_active ? 'نشط' : 'غير نشط' }}
                            </span>
                        </td>
                        <td>{{ $partner->views_count }}</td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('partners.show', $partner) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> عرض
                                </a>
                                <a href="{{ route('partners.edit', $partner) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                                <form action="{{ route('partners.toggle-featured', $partner) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $partner->is_featured ? 'btn-warning' : 'btn-outline-warning' }}" title="{{ $partner->is_featured ? 'إلغاء التمييز' : 'تمييز' }}">
                                        <i class="bi bi-star{{ $partner->is_featured ? '-fill' : '' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('partners.toggle-active', $partner) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $partner->is_active ? 'btn-secondary' : 'btn-success' }}" title="{{ $partner->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                        <i class="bi bi-toggle-{{ $partner->is_active ? 'on' : 'off' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('partners.destroy', $partner) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الشريك؟');">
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
            {{ $partners->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-people" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">لا يوجد شركاء بعد</p>
            <a href="{{ route('partners.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة أول شريك
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

