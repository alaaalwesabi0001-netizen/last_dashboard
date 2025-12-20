@extends('layouts.app')

@section('title', 'عرض الشريك')
@section('page-title', 'عرض الشريك')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-people me-2"></i>
                {{ $partner->name }}
            </h5>
            <div>
                <a href="{{ route('partners.edit', $partner) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>تعديل
                </a>
                <a href="{{ route('partners.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>رجوع
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            @if($partner->logo)
                <div class="col-md-3 text-center mb-3">
                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" 
                         class="img-fluid" style="max-height: 200px; object-fit: contain;">
                </div>
            @endif
            <div class="{{ $partner->logo ? 'col-md-9' : 'col-md-12' }}">
                <div class="row">
                    <div class="col-md-6">
                        <strong>اسم الشريك (عربي):</strong> {{ $partner->name }}
                    </div>
                    @if($partner->name_en)
                        <div class="col-md-6">
                            <strong>اسم الشريك (إنجليزي):</strong> {{ $partner->name_en }}
                        </div>
                    @endif
                </div>
                @if($partner->partner_type)
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <strong>نوع الشريك:</strong>
                            <span class="badge bg-info">{{ $partner->partner_type }}</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if($partner->description)
            <div class="mb-4">
                <strong>الوصف:</strong>
                <p class="mt-2">{{ $partner->description }}</p>
            </div>
        @endif

        @if($partner->partnership_details)
            <div class="mb-4">
                <strong>تفاصيل الشراكة:</strong>
                <div class="mt-2 p-3 bg-light rounded">
                    {!! nl2br(e($partner->partnership_details)) !!}
                </div>
            </div>
        @endif

        <hr class="my-4">

        <h6 class="text-primary mb-3"><i class="bi bi-link-45deg me-1"></i>معلومات التواصل</h6>
        <div class="row mb-4">
            @if($partner->website)
                <div class="col-md-6 mb-3">
                    <strong>الموقع الإلكتروني:</strong>
                    <a href="{{ $partner->website }}" target="_blank" class="ms-2">
                        {{ $partner->website }}
                        <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                </div>
            @endif
            @if($partner->email)
                <div class="col-md-6 mb-3">
                    <strong>البريد الإلكتروني:</strong>
                    <a href="mailto:{{ $partner->email }}" class="ms-2">{{ $partner->email }}</a>
                </div>
            @endif
            @if($partner->phone)
                <div class="col-md-6 mb-3">
                    <strong>رقم الهاتف:</strong> {{ $partner->phone }}
                </div>
            @endif
            @if($partner->address)
                <div class="col-md-6 mb-3">
                    <strong>العنوان:</strong> {{ $partner->address }}
                </div>
            @endif
            @if($partner->contact_person)
                <div class="col-md-6 mb-3">
                    <strong>الشخص المسؤول:</strong> {{ $partner->contact_person }}
                </div>
            @endif
            @if($partner->partnership_start_date)
                <div class="col-md-6 mb-3">
                    <strong>تاريخ بداية الشراكة:</strong> {{ $partner->partnership_start_date->format('Y-m-d') }}
                </div>
            @endif
        </div>

        <hr class="my-4">

        <div class="row">
            <div class="col-md-6">
                <strong>الحالة:</strong>
                <span class="badge bg-{{ $partner->is_active ? 'success' : 'secondary' }}">
                    {{ $partner->is_active ? 'نشط' : 'غير نشط' }}
                </span>
                @if($partner->is_featured)
                    <span class="badge bg-warning ms-2">مميز</span>
                @endif
            </div>
            <div class="col-md-6">
                <strong>عدد المشاهدات:</strong> {{ $partner->views_count }}
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <strong>تاريخ الإنشاء:</strong> {{ $partner->created_at->format('Y-m-d H:i') }}
            </div>
            <div class="col-md-6">
                <strong>آخر تحديث:</strong> {{ $partner->updated_at->format('Y-m-d H:i') }}
            </div>
        </div>
    </div>
</div>
@endsection

