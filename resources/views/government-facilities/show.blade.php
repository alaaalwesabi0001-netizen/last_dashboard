@extends('layouts.app')

@section('title', 'عرض التسهيل الحكومي')
@section('page-title', 'عرض التسهيل الحكومي')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-building me-2"></i>
                {{ $governmentFacility->title }}
            </h5>
            <div>
                <a href="{{ route('government-facilities.edit', $governmentFacility) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>تعديل
                </a>
                <a href="{{ route('government-facilities.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>رجوع
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if($governmentFacility->image)
            <div class="text-center mb-4">
                <img src="{{ asset('storage/' . $governmentFacility->image) }}" alt="{{ $governmentFacility->title }}" class="img-fluid" style="max-height: 400px;">
            </div>
        @endif

        <div class="row mb-4">
            <div class="col-md-6">
                <strong>اسم التسهيل (عربي):</strong> {{ $governmentFacility->title }}
            </div>
            @if($governmentFacility->title_en)
                <div class="col-md-6">
                    <strong>اسم التسهيل (إنجليزي):</strong> {{ $governmentFacility->title_en }}
                </div>
            @endif
        </div>

        @if($governmentFacility->short_description)
            <div class="mb-4">
                <strong>الوصف القصير:</strong>
                <p class="mt-2">{{ $governmentFacility->short_description }}</p>
            </div>
        @endif

        @if($governmentFacility->full_description)
            <div class="mb-4">
                <strong>الوصف الكامل:</strong>
                <div class="mt-2 p-3 bg-light rounded">
                    {!! nl2br(e($governmentFacility->full_description)) !!}
                </div>
            </div>
        @endif

        <div class="row mb-4">
            @if($governmentFacility->providing_authority)
                <div class="col-md-6 mb-3">
                    <strong>الجهة المقدمة:</strong> {{ $governmentFacility->providing_authority }}
                </div>
            @endif
            @if($governmentFacility->facility_type)
                <div class="col-md-6 mb-3">
                    <strong>نوع التسهيل:</strong>
                    <span class="badge bg-info">{{ $governmentFacility->facility_type }}</span>
                </div>
            @endif
        </div>

        @if($governmentFacility->requirements)
            <div class="mb-4">
                <strong>الشروط والمتطلبات:</strong>
                <div class="mt-2 p-3 bg-light rounded">
                    {!! nl2br(e($governmentFacility->requirements)) !!}
                </div>
            </div>
        @endif

        @if($governmentFacility->benefits)
            <div class="mb-4">
                <strong>المزايا:</strong>
                <div class="mt-2 p-3 bg-light rounded">
                    {!! nl2br(e($governmentFacility->benefits)) !!}
                </div>
            </div>
        @endif

        <div class="row mb-4">
            @if($governmentFacility->application_link)
                <div class="col-md-6 mb-3">
                    <strong>رابط التقديم:</strong>
                    <a href="{{ $governmentFacility->application_link }}" target="_blank" class="ms-2">
                        {{ $governmentFacility->application_link }}
                        <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                </div>
            @endif
            @if($governmentFacility->contact_info)
                <div class="col-md-6 mb-3">
                    <strong>معلومات التواصل:</strong> {{ $governmentFacility->contact_info }}
                </div>
            @endif
        </div>

        @if($governmentFacility->document_file)
            <div class="mb-4">
                <strong>الملف المرفق:</strong>
                <a href="{{ asset('storage/' . $governmentFacility->document_file) }}" target="_blank" class="btn btn-info btn-sm ms-2">
                    <i class="bi bi-file-earmark-pdf me-1"></i>تحميل الملف
                </a>
            </div>
        @endif

        <hr class="my-4">

        <div class="row">
            <div class="col-md-6">
                <strong>الحالة:</strong>
                @php
                    $statusColors = [
                        'draft' => 'secondary',
                        'published' => 'success',
                        'archived' => 'dark',
                    ];
                    $color = $statusColors[$governmentFacility->status] ?? 'secondary';
                    $statusNames = [
                        'draft' => 'مسودة',
                        'published' => 'منشور',
                        'archived' => 'مؤرشف',
                    ];
                @endphp
                <span class="badge bg-{{ $color }}">{{ $statusNames[$governmentFacility->status] ?? $governmentFacility->status }}</span>
            </div>
            <div class="col-md-6">
                <strong>عدد المشاهدات:</strong> {{ $governmentFacility->views_count }}
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <strong>تاريخ الإنشاء:</strong> {{ $governmentFacility->created_at->format('Y-m-d H:i') }}
            </div>
            <div class="col-md-6">
                <strong>آخر تحديث:</strong> {{ $governmentFacility->updated_at->format('Y-m-d H:i') }}
            </div>
        </div>
    </div>
</div>
@endsection

