@extends('layouts.app')

@section('title', 'تفاصيل النشاط')
@section('page-title', 'تفاصيل النشاط')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-info-circle me-2"></i>
                تفاصيل النشاط #{{ $processHistory->id }}
            </h5>
            <a href="{{ route('process-history.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-right me-1"></i>العودة
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6 class="mb-3">معلومات النشاط</h6>
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">المعرف:</th>
                        <td>{{ $processHistory->id }}</td>
                    </tr>
                    <tr>
                        <th>المستخدم:</th>
                        <td>
                            @if($processHistory->user)
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-person-circle me-2"></i>
                                    <div>
                                        <strong>{{ $processHistory->user->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $processHistory->user->email }}</small>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">مستخدم محذوف</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>نوع العملية:</th>
                        <td>
                            <span class="badge bg-{{ $processHistory->process_type_badge }}">
                                {{ $processHistory->process_type_arabic }}
                            </span>
                            <small class="text-muted ms-2">({{ $processHistory->process_type }})</small>
                        </td>
                    </tr>
                    <tr>
                        <th>الوصف:</th>
                        <td>
                            <div class="p-2 bg-light rounded">
                                {{ $processHistory->process }}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th>الحالة:</th>
                        <td>
                            <span class="badge bg-{{ $processHistory->stats ? 'success' : 'secondary' }}">
                                {{ $processHistory->stats ? 'نشط' : 'غير نشط' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>تاريخ الإنشاء:</th>
                        <td>
                            <div>
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $processHistory->created_at->format('Y-m-d') }}
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                {{ $processHistory->created_at->format('H:i:s') }}
                            </small>
                        </td>
                    </tr>
                    <tr>
                        <th>آخر تحديث:</th>
                        <td>
                            @if($processHistory->updated_at && $processHistory->updated_at != $processHistory->created_at)
                                <div>
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $processHistory->updated_at->format('Y-m-d') }}
                                </div>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $processHistory->updated_at->format('H:i:s') }}
                                </small>
                            @else
                                <span class="text-muted">لم يتم التحديث</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

