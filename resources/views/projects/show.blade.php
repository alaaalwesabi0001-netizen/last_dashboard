@extends('layouts.app')

@section('title', 'تفاصيل المشروع')
@section('page-title', 'تفاصيل المشروع')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    تفاصيل المشروع #{{ $project->id }}
                    @if($project->is_featured)
                        <span class="badge bg-warning ms-2">
                            <i class="bi bi-star-fill"></i> مميز
                        </span>
                    @endif
                </h5>
                <div>
                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil me-1"></i> تعديل
                    </a>
                    <a href="{{ route('projects.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-right me-1"></i> رجوع
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>اسم المشروع:</strong>
                        <p class="fs-5">{{ $project->name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>صاحب المشروع:</strong>
                        <p>{{ $project->owner->name ?? 'غير محدد' }}</p>
                        @if($project->owner)
                            <small class="text-muted">{{ $project->owner->email }}</small>
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>الفئة:</strong>
                        <p>
                            @if($project->category)
                                <span class="badge bg-info">{{ $project->category->name }}</span>
                            @else
                                غير محدد
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>حالة المشروع:</strong>
                        <p>
                            @if($project->status)
                                <span class="badge bg-{{ $project->status->color ?? 'secondary' }}">
                                    {{ $project->status->name }}
                                </span>
                            @else
                                <span class="badge bg-secondary">غير محدد</span>
                            @endif
                        </p>
                    </div>
                    @if($project->description)
                    <div class="col-12 mb-3">
                        <strong>وصف المشروع:</strong>
                        <p>{{ $project->description }}</p>
                    </div>
                    @endif
                    @if($project->sector)
                    <div class="col-md-6 mb-3">
                        <strong>القطاع/المجال:</strong>
                        <p>{{ $project->sector }}</p>
                    </div>
                    @endif
                    @if($project->location)
                    <div class="col-md-6 mb-3">
                        <strong>الموقع:</strong>
                        <p>{{ $project->location }}</p>
                    </div>
                    @endif
                </div>

                @if($project->required_capital)
                <hr>
                <h6>المعلومات المالية</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <strong>رأس المال المطلوب:</strong>
                        <p class="fs-5 text-primary">{{ number_format($project->required_capital, 2) }} ر.س</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>رأس المال المتاح:</strong>
                        <p class="fs-5 text-success">{{ number_format($project->available_capital ?? 0, 2) }} ر.س</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>التمويل المطلوب:</strong>
                        <p class="fs-5 text-warning">{{ number_format($project->funding_needed ?? $project->remaining_funding, 2) }} ر.س</p>
                    </div>
                    <div class="col-12 mb-3">
                        <strong>نسبة التمويل:</strong>
                        <div class="progress" style="height: 30px;">
                            @php
                                $percentage = $project->funding_percentage;
                            @endphp
                            <div class="progress-bar {{ $percentage >= 100 ? 'bg-success' : ($percentage >= 50 ? 'bg-info' : 'bg-warning') }}" 
                                 role="progressbar" 
                                 style="width: {{ min($percentage, 100) }}%">
                                {{ $percentage }}%
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <hr>
                <div class="row">
                    @if($project->start_date)
                    <div class="col-md-4 mb-3">
                        <strong>تاريخ البدء:</strong>
                        <p>{{ $project->start_date->format('Y-m-d') }}</p>
                    </div>
                    @endif
                    @if($project->expected_end_date)
                    <div class="col-md-4 mb-3">
                        <strong>تاريخ الانتهاء المتوقع:</strong>
                        <p>{{ $project->expected_end_date->format('Y-m-d') }}</p>
                    </div>
                    @endif
                    @if($project->actual_end_date)
                    <div class="col-md-4 mb-3">
                        <strong>تاريخ الانتهاء الفعلي:</strong>
                        <p>{{ $project->actual_end_date->format('Y-m-d') }}</p>
                    </div>
                    @endif
                    <div class="col-md-4 mb-3">
                        <strong>عدد المشاهدات:</strong>
                        <p>{{ $project->views_count }}</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>الحالة:</strong>
                        <p>
                            @if($project->is_active)
                                <span class="badge bg-success">نشط</span>
                            @else
                                <span class="badge bg-secondary">غير نشط</span>
                            @endif
                        </p>
                    </div>
                    @if($project->request)
                    <div class="col-md-4 mb-3">
                        <strong>الطلب المرتبط:</strong>
                        <p>
                            <a href="{{ route('requests.show', $project->request) }}" class="btn btn-sm btn-link">
                                طلب #{{ $project->request->id }}
                            </a>
                        </p>
                    </div>
                    @endif
                </div>

                @if($project->notes)
                <hr>
                <div class="mb-3">
                    <strong>ملاحظات:</strong>
                    <p>{{ $project->notes }}</p>
                </div>
                @endif

                <div class="mb-3">
                    <strong>تاريخ الإنشاء:</strong>
                    <p>{{ $project->created_at->format('Y-m-d H:i:s') }}</p>
                </div>
                <div class="mb-3">
                    <strong>آخر تحديث:</strong>
                    <p>{{ $project->updated_at->format('Y-m-d H:i:s') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

