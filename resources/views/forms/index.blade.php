@extends('layouts.app')

@section('title', 'إدارة النماذج')
@section('page-title', 'إدارة النماذج')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-file-earmark-text me-2"></i>
                قائمة النماذج
            </h5>
            <a href="{{ route('forms.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة نموذج جديد
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <div class="row g-3 mb-4">
            <input type="hidden" id="token_search" value="{{ csrf_token() }}">
            <input type="hidden" id="ajax_search_url" value="{{ route('forms.ajax-search') }}">
            <div class="col-md-4">
                <label class="form-label">البحث</label>
                <input type="text" id="search_by_text" class="form-control" placeholder="اسم النموذج أو الوصف...">
            </div>
            <div class="col-md-2">
                <label class="form-label">الحالة</label>
                <select id="status_search" class="form-select">
                    <option value="all">الكل</option>
                    <option value="1">نشط</option>
                    <option value="0">غير نشط</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <a href="{{ route('forms.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>إعادة تعيين
                    </a>
                </div>
            </div>
        </div>

        <div id="ajax_responce_serarchDiv">
            @if($forms->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم النموذج</th>
                            <th>الوصف</th>
                            <th>عدد الحقول</th>
                            <th>عدد الإرسالات</th>
                            <th>اسم الجدول</th>
                            <th>الحالة</th>
                            <th>تاريخ الإنشاء</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($forms as $form)
                        <tr class="{{ !$form->is_active ? 'table-secondary' : '' }}">
                            <td>{{ $form->id }}</td>
                            <td><strong>{{ $form->name }}</strong></td>
                            <td>{{ Str::limit($form->description ?? '-', 50) }}</td>
                            <td>
                                <span class="badge bg-info">{{ $form->fields_count }}</span>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $form->submissions_count }}</span>
                            </td>
                            <td>
                                <code class="small">{{ $form->table_name }}</code>
                            </td>
                            <td>
                                <span class="badge bg-{{ $form->is_active ? 'success' : 'secondary' }}">
                                    {{ $form->is_active ? 'نشط' : 'غير نشط' }}
                                </span>
                            </td>
                            <td>{{ $form->created_at->format('Y-m-d') }}</td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('forms.show', $form) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> عرض
                                    </a>
                                    <a href="{{ route('forms.edit', $form) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i> تعديل
                                    </a>
                                    <form action="{{ route('forms.toggle-active', $form) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $form->is_active ? 'btn-secondary' : 'btn-success' }}" title="{{ $form->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                            <i class="bi bi-toggle-{{ $form->is_active ? 'on' : 'off' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('forms.destroy', $form) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا النموذج؟ سيتم حذف الجدول المرتبط به أيضاً.');">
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
                {{ $forms->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-file-earmark-text" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">لا توجد نماذج بعد</p>
                <a href="{{ route('forms.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    إضافة أول نموذج
                </a>
            </div>
            @endif
        </div>
    </div>
@push('scripts')
<script src="{{ asset('js/forms.js') }}"></script>
@endpush
</div>
@endsection

