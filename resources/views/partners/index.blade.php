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
        <div class="row g-3 mb-4">
            <input type="hidden" id="token_search" value="{{ csrf_token() }}">
            <input type="hidden" id="ajax_search_url" value="{{ route('partners.ajax-search') }}">
            <div class="col-md-3">
                <label class="form-label">البحث</label>
                <input type="text" id="search_by_text" class="form-control" placeholder="اسم الشريك، النوع...">
            </div>
            <div class="col-md-2">
                <label class="form-label">نوع الشريك</label>
                <select id="partner_type_search" class="form-select">
                    <option value="all">جميع الأنواع</option>
                    @foreach($partnerTypes as $type)
                        <option value="{{ $type }}">
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">مميز</label>
                <select id="featured_search" class="form-select">
                    <option value="all">الكل</option>
                    <option value="1">مميز</option>
                    <option value="0">غير مميز</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">الحالة</label>
                <select id="active_search" class="form-select">
                    <option value="all">الكل</option>
                    <option value="1">نشط</option>
                    <option value="0">غير نشط</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <a href="{{ route('partners.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>إعادة تعيين
                    </a>
                </div>
            </div>
        </div>

        <div id="ajax_responce_serarchDiv">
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
</div>
@push('scripts')
<script src="{{ asset('js/partners.js') }}"></script>
@endpush
@endsection

