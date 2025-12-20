@extends('layouts.app')

@section('title', 'عرض نوع المحتوى')
@section('page-title', 'عرض نوع المحتوى')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-tag me-2"></i>
                {{ $contentType->type }}
            </h5>
            <div>
                <a href="{{ route('content-types.edit', $contentType) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>تعديل
                </a>
                <a href="{{ route('content-types.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>رجوع
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>النوع (عربي):</strong> {{ $contentType->type }}
            </div>
            <div class="col-md-6">
                <strong>النوع (إنجليزي):</strong> {{ $contentType->type_en ?? '-' }}
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>الحالة:</strong>
                <span class="badge bg-{{ $contentType->stats ? 'success' : 'secondary' }}">
                    {{ $contentType->stats ? 'نشط' : 'غير نشط' }}
                </span>
            </div>
            <div class="col-md-6">
                <strong>تاريخ الإنشاء:</strong> {{ $contentType->created_at->format('Y-m-d H:i') }}
            </div>
        </div>
    </div>
</div>
@endsection

