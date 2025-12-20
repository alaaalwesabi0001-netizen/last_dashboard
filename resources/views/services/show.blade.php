@extends('layouts.app')

@section('title', 'تفاصيل الخدمة')
@section('page-title', 'تفاصيل الخدمة')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    تفاصيل الخدمة #{{ $service->id }}
                    @if($service->is_featured)
                        <span class="badge bg-warning ms-2">
                            <i class="bi bi-star-fill"></i> مميزة
                        </span>
                    @endif
                </h5>
                <div>
                    <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-warning">تعديل</a>
                    <a href="{{ route('services.index') }}" class="btn btn-sm btn-secondary">رجوع</a>
                </div>
            </div>
            <div class="card-body">
                <h3>{{ $service->name }}</h3>
                @if($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="img-fluid mb-3" style="max-height: 400px;">
                @endif
                @if($service->description)
                    <p class="lead">{{ $service->description }}</p>
                @endif
                @if($service->full_description)
                    <div class="mb-3">
                        {!! nl2br(e($service->full_description)) !!}
                    </div>
                @endif
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <strong>الفئة:</strong> {{ $service->category->name ?? 'غير محدد' }}<br>
                        <strong>نوع الخدمة:</strong> 
                        @php
                            $typeNames = ['free' => 'مجانية', 'paid' => 'مدفوعة', 'subscription' => 'اشتراك'];
                        @endphp
                        <span class="badge bg-{{ $service->service_type == 'free' ? 'success' : ($service->service_type == 'paid' ? 'warning' : 'info') }}">
                            {{ $typeNames[$service->service_type] ?? $service->service_type }}
                        </span><br>
                        @if($service->price)
                            <strong>السعر:</strong> {{ number_format($service->price, 2) }} ر.س<br>
                        @endif
                        @if($service->duration)
                            <strong>المدة:</strong> {{ $service->duration }}<br>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <strong>الحالة:</strong> 
                        @php
                            $statusNames = ['active' => 'نشطة', 'inactive' => 'غير نشطة', 'coming_soon' => 'قريباً'];
                        @endphp
                        <span class="badge bg-{{ $service->status == 'active' ? 'success' : ($service->status == 'coming_soon' ? 'info' : 'secondary') }}">
                            {{ $statusNames[$service->status] ?? $service->status }}
                        </span><br>
                        <strong>عدد الطلبات:</strong> {{ $service->requests_count }}<br>
                        <strong>عدد المشاهدات:</strong> {{ $service->views_count }}<br>
                        <strong>ترتيب العرض:</strong> {{ $service->display_order }}
                    </div>
                </div>
                @if($service->requirements)
                    <hr>
                    <div>
                        <strong>متطلبات الخدمة:</strong>
                        <p>{!! nl2br(e($service->requirements)) !!}</p>
                    </div>
                @endif
                @if($service->benefits)
                    <hr>
                    <div>
                        <strong>فوائد الخدمة:</strong>
                        <p>{!! nl2br(e($service->benefits)) !!}</p>
                    </div>
                @endif
                @if($service->external_link)
                    <hr>
                    <div>
                        <strong>رابط الخدمة:</strong> 
                        <a href="{{ $service->external_link }}" target="_blank" class="btn btn-sm btn-primary">
                            <i class="bi bi-box-arrow-up-right me-1"></i>فتح الرابط
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

