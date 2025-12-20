@extends('layouts.app')

@section('title', 'تفاصيل الطلب')
@section('page-title', 'تفاصيل الطلب')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    تفاصيل الطلب #{{ $request->id }}
                </h5>
                <div>
                    <a href="{{ route('requests.edit', $request) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil me-1"></i> تعديل
                    </a>
                    <a href="{{ route('requests.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-right me-1"></i> رجوع
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>المستخدم:</strong>
                        <p>{{ $request->user->name ?? 'غير محدد' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>البريد الإلكتروني:</strong>
                        <p>{{ $request->user->email ?? 'غير محدد' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>نوع الطلب:</strong>
                        <p>{{ $request->requestType->request_name ?? 'غير محدد' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>الفئة:</strong>
                        <p>
                            @if($request->requestType && $request->requestType->category)
                                <span class="badge bg-info">{{ $request->requestType->category->Request_type }}</span>
                            @else
                                غير محدد
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>حالة الطلب:</strong>
                        <p>
                            @if($request->status)
                                @php
                                    $statusColors = [
                                        'قيد المراجعة' => 'warning',
                                        'قيد التنفيذ' => 'info',
                                        'مكتمل' => 'success',
                                        'موافق عليه' => 'success',
                                        'تعذر اعتماد الطلب' => 'danger',
                                        'مُعاد للمستخدم' => 'secondary',
                                        'ملغي' => 'dark',
                                    ];
                                    $color = $statusColors[$request->status->status_name] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $color }}">{{ $request->status->status_name }}</span>
                            @else
                                <span class="badge bg-secondary">غير محدد</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>الحالة:</strong>
                        <p>
                            @if($request->stats)
                                <span class="badge bg-success">مفعل</span>
                            @else
                                <span class="badge bg-secondary">غير مفعل</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>تاريخ الإنشاء:</strong>
                        <p>{{ $request->created_at->format('Y-m-d H:i:s') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>آخر تحديث:</strong>
                        <p>{{ $request->updated_at->format('Y-m-d H:i:s') }}</p>
                    </div>
                </div>

                @if($request->status && in_array($request->status->status_name, ['قيد المراجعة']))
                <hr>
                <div class="d-flex gap-2">
                    <form action="{{ route('requests.update-status', $request) }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="Request_Status_type_id" value="4">
                        <button type="submit" class="btn btn-success" onclick="return confirm('هل تريد قبول هذا الطلب؟');">
                            <i class="bi bi-check-circle me-1"></i> قبول الطلب
                        </button>
                    </form>
                    <form action="{{ route('requests.update-status', $request) }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="Request_Status_type_id" value="5">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('هل تريد رفض هذا الطلب؟');">
                            <i class="bi bi-x-circle me-1"></i> رفض الطلب
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

