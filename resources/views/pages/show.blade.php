@extends('layouts.app')

@section('title', 'عرض الصفحة')
@section('page-title', 'عرض الصفحة')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-file-text me-2"></i>
                {{ $page->page_name }}
            </h5>
            <div>
                <a href="{{ route('pages.edit', $page) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>تعديل
                </a>
                <a href="{{ route('pages.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>رجوع
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>اسم الصفحة (عربي):</strong> {{ $page->page_name }}
            </div>
            <div class="col-md-6">
                <strong>اسم الصفحة (إنجليزي):</strong> {{ $page->page_name_en ?? '-' }}
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>الحالة:</strong>
                <span class="badge bg-{{ $page->stats ? 'success' : 'secondary' }}">
                    {{ $page->stats ? 'نشط' : 'غير نشط' }}
                </span>
            </div>
            <div class="col-md-6">
                <strong>تاريخ الإنشاء:</strong> {{ $page->created_at->format('Y-m-d H:i') }}
            </div>
        </div>
    </div>
</div>

@if($page->contents->count() > 0)
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>
            المحتويات المرتبطة ({{ $page->contents->count() }})
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Slug (عربي)</th>
                        <th>Slug (إنجليزي)</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($page->contents as $content)
                    <tr>
                        <td>{{ $content->id }}</td>
                        <td>{{ $content->slug ?? '-' }}</td>
                        <td>{{ $content->slug_en ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $content->stats ? 'success' : 'secondary' }}">
                                {{ $content->stats ? 'نشط' : 'غير نشط' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('contents.show', $content) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i> عرض
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection

