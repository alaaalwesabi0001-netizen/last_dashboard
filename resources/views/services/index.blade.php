@extends('layouts.app')

@section('title', 'إدارة الخدمات')
@section('page-title', 'إدارة الخدمات')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-gear me-2"></i>
                قائمة الخدمات
            </h5>
            <a href="{{ route('services.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة خدمة جديدة
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" action="{{ route('services.index') }}" class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">البحث</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="اسم الخدمة، الوصف...">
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
                <label class="form-label">نوع الخدمة</label>
                <select name="service_type" class="form-select">
                    <option value="">جميع الأنواع</option>
                    <option value="free" {{ request('service_type') == 'free' ? 'selected' : '' }}>مجانية</option>
                    <option value="paid" {{ request('service_type') == 'paid' ? 'selected' : '' }}>مدفوعة</option>
                    <option value="subscription" {{ request('service_type') == 'subscription' ? 'selected' : '' }}>اشتراك</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">الحالة</label>
                <select name="status" class="form-select">
                    <option value="">جميع الحالات</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشطة</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غير نشطة</option>
                    <option value="coming_soon" {{ request('status') == 'coming_soon' ? 'selected' : '' }}>قريباً</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>تصفية
                    </button>
                    <a href="{{ route('services.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>إعادة تعيين
                    </a>
                </div>
            </div>
        </form>

        @if($services->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم الخدمة</th>
                        <th>الفئة</th>
                        <th>النوع</th>
                        <th>السعر</th>
                        <th>الحالة</th>
                        <th>الطلبات</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $service)
                    <tr class="{{ !$service->is_active ? 'table-secondary' : '' }}">
                        <td>
                            @if($service->is_featured)
                                <i class="bi bi-star-fill text-warning" title="خدمة مميزة"></i>
                            @endif
                            {{ $service->id }}
                        </td>
                        <td>
                            <strong>{{ $service->name }}</strong>
                            @if($service->description)
                                <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($service->description, 50) }}</small>
                            @endif
                        </td>
                        <td>
                            @if($service->category)
                                <span class="badge bg-info">
                                    @if($service->category->icon)
                                        <i class="bi {{ $service->category->icon }} me-1"></i>
                                    @endif
                                    {{ $service->category->name }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $typeNames = [
                                    'free' => 'مجانية',
                                    'paid' => 'مدفوعة',
                                    'subscription' => 'اشتراك',
                                ];
                                $typeColors = [
                                    'free' => 'success',
                                    'paid' => 'warning',
                                    'subscription' => 'info',
                                ];
                            @endphp
                            <span class="badge bg-{{ $typeColors[$service->service_type] ?? 'secondary' }}">
                                {{ $typeNames[$service->service_type] ?? $service->service_type }}
                            </span>
                        </td>
                        <td>
                            @if($service->price)
                                <strong>{{ number_format($service->price, 2) }} ر.س</strong>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $statusNames = [
                                    'active' => 'نشطة',
                                    'inactive' => 'غير نشطة',
                                    'coming_soon' => 'قريباً',
                                ];
                                $statusColors = [
                                    'active' => 'success',
                                    'inactive' => 'secondary',
                                    'coming_soon' => 'info',
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$service->status] ?? 'secondary' }}">
                                {{ $statusNames[$service->status] ?? $service->status }}
                            </span>
                        </td>
                        <td>{{ $service->requests_count }}</td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('services.show', $service) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> عرض
                                </a>
                                <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                                <form action="{{ route('services.toggle-featured', $service) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $service->is_featured ? 'btn-warning' : 'btn-outline-warning' }}" title="{{ $service->is_featured ? 'إلغاء التمييز' : 'تمييز' }}">
                                        <i class="bi bi-star{{ $service->is_featured ? '-fill' : '' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذه الخدمة؟');">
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
            {{ $services->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-gear" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">لا يوجد خدمات بعد</p>
            <a href="{{ route('services.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة أول خدمة
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

