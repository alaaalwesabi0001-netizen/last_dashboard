@extends('layouts.app')

@section('title', 'إدارة المشاريع')
@section('page-title', 'إدارة المشاريع')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-briefcase me-2"></i>
                قائمة المشاريع
            </h5>
            <a href="{{ route('projects.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة مشروع جديد
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <div class="row g-3 mb-4">
            <input type="hidden" id="token_search" value="{{ csrf_token() }}">
            <input type="hidden" id="ajax_search_url" value="{{ route('projects.ajax-search') }}">
            <div class="col-md-3">
                <label class="form-label">البحث</label>
                <input type="text" id="search_by_text" class="form-control" placeholder="اسم المشروع، الوصف، القطاع...">
            </div>
            <div class="col-md-2">
                <label class="form-label">الحالة</label>
                <select id="status_search" class="form-select">
                    <option value="all">جميع الحالات</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->id }}">
                            {{ $status->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">الفئة</label>
                <select id="category_search" class="form-select">
                    <option value="all">جميع الفئات</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">صاحب المشروع</label>
                <select id="owner_search" class="form-select">
                    <option value="all">جميع الملاك</option>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}">
                            {{ $owner->name }}
                        </option>
                    @endforeach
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
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <div>
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>إعادة تعيين
                    </a>
                </div>
            </div>
        </div>

        <div id="ajax_responce_serarchDiv">
            @if($projects->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم المشروع</th>
                        <th>المحافظة</th>
                        <th>صاحب المشروع</th>
                        <th>الفئة</th>
                        <th>الحالة</th>
                        <th>رأس المال</th>
                        <th>التقدم</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projects as $project)
                    <tr class="{{ !$project->is_active ? 'table-secondary' : '' }}">
                        <td>
                            @if($project->is_featured)
                                <i class="bi bi-star-fill text-warning" title="مشروع مميز"></i>
                            @endif
                            {{ $project->id }}
                        </td>
                        <td>
                            <strong>{{ $project->name }}</strong>
                            @if($project->sector)
                                <br><small class="text-muted">{{ $project->sector }}</small>
                            @endif
                        </td>
                        <td>
                            @if($project->governorate)
                                <span class="badge bg-primary">{{ $project->governorate->name }}</span>
                                @if($project->location)
                                    <br><small class="text-muted">{{ $project->location }}</small>
                                @endif
                            @else
                                <span class="text-muted">غير محدد</span>
                            @endif
                        </td>
                        <td>
                            @if($project->owner)
                                <i class="bi bi-person-circle me-2"></i>
                                {{ $project->owner->name }}
                            @else
                                <span class="text-muted">غير محدد</span>
                            @endif
                        </td>
                        <td>
                            @if($project->category)
                                <span class="badge bg-info">{{ $project->category->name }}</span>
                            @else
                                <span class="text-muted">غير محدد</span>
                            @endif
                        </td>
                        <td>
                            @if($project->status)
                                <span class="badge bg-{{ $project->status->color ?? 'secondary' }}">
                                    {{ $project->status->name }}
                                </span>
                            @else
                                <span class="badge bg-secondary">غير محدد</span>
                            @endif
                        </td>
                        <td>
                            @if($project->required_capital)
                                <strong>{{ number_format($project->required_capital, 2) }} ر.س</strong>
                                <br>
                                <small class="text-muted">
                                    متاح: {{ number_format($project->available_capital ?? 0, 2) }} ر.س
                                </small>
                            @else
                                <span class="text-muted">غير محدد</span>
                            @endif
                        </td>
                        <td>
                            @if($project->required_capital && $project->required_capital > 0)
                                @php
                                    $percentage = round((($project->available_capital ?? 0) / $project->required_capital) * 100, 1);
                                @endphp
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar {{ $percentage >= 100 ? 'bg-success' : ($percentage >= 50 ? 'bg-info' : 'bg-warning') }}" 
                                         role="progressbar" 
                                         style="width: {{ min($percentage, 100) }}%">
                                        {{ $percentage }}%
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> عرض
                                </a>
                                <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                                <form action="{{ route('projects.toggle-active', $project) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" 
                                            class="btn btn-sm {{ $project->is_active ? 'btn-secondary' : 'btn-success' }}"
                                            title="{{ $project->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                        <i class="bi bi-{{ $project->is_active ? 'toggle-on' : 'toggle-off' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('projects.toggle-featured', $project) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" 
                                            class="btn btn-sm {{ $project->is_featured ? 'btn-warning' : 'btn-outline-warning' }}"
                                            title="{{ $project->is_featured ? 'إلغاء التمييز' : 'تمييز' }}">
                                        <i class="bi bi-star{{ $project->is_featured ? '-fill' : '' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا المشروع؟');">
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
                {{ $projects->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-briefcase" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">لا يوجد مشاريع بعد</p>
                <a href="{{ route('projects.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    إضافة أول مشروع
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@push('scripts')
<script src="{{ asset('js/projects.js') }}"></script>
@endpush
@endsection
