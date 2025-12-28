@extends('layouts.app')

@section('title', 'إدارة الصفحات')
@section('page-title', 'إدارة الصفحات')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-file-text me-2"></i>
                قائمة الصفحات
            </h5>
            <a href="{{ route('pages.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة صفحة جديدة
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <div class="row g-3 mb-4">
            <input type="hidden" id="token_search" value="{{ csrf_token() }}">
            <input type="hidden" id="ajax_search_url" value="{{ route('pages.ajax-search') }}">
            <div class="col-md-4">
                <label class="form-label">البحث</label>
                <input type="text" id="search_by_text" class="form-control" placeholder="اسم الصفحة...">
            </div>
            <div class="col-md-2">
                <label class="form-label">الحالة</label>
                <select id="stats_search" class="form-select">
                    <option value="all">الكل</option>
                    <option value="1">نشط</option>
                    <option value="0">غير نشط</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <a href="{{ route('pages.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>إعادة تعيين
                    </a>
                </div>
            </div>
        </div>

        <div id="ajax_responce_serarchDiv">
            @if($pages->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم الصفحة (عربي)</th>
                            <th>اسم الصفحة (إنجليزي)</th>
                            <th>عدد المحتويات</th>
                            <th>الحالة</th>
                            <th>تاريخ الإنشاء</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pages as $page)
                        <tr class="{{ !$page->stats ? 'table-secondary' : '' }}">
                            <td>{{ $page->id }}</td>
                            <td><strong>{{ $page->page_name }}</strong></td>
                            <td>{{ $page->page_name_en ?? '-' }}</td>
                            <td>
                                <span class="badge bg-info">{{ $page->contents_count }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $page->stats ? 'success' : 'secondary' }}">
                                    {{ $page->stats ? 'نشط' : 'غير نشط' }}
                                </span>
                            </td>
                            <td>{{ $page->created_at->format('Y-m-d') }}</td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('pages.show', $page) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> عرض
                                    </a>
                                    <a href="{{ route('pages.edit', $page) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i> تعديل
                                    </a>
                                    <form action="{{ route('pages.toggle-active', $page) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $page->stats ? 'btn-secondary' : 'btn-success' }}" title="{{ $page->stats ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                            <i class="bi bi-toggle-{{ $page->stats ? 'on' : 'off' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('pages.destroy', $page) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذه الصفحة؟');">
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
                {{ $pages->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-file-text" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">لا توجد صفحات بعد</p>
                <a href="{{ route('pages.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    إضافة أول صفحة
                </a>
            </div>
            @endif
        </div>
    </div>
@push('scripts')
<script src="{{ asset('js/pages.js') }}"></script>
@endpush
</div>
@endsection

