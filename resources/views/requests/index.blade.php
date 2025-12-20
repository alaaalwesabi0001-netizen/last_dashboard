@extends('layouts.app')

@section('title', 'إدارة الطلبات')
@section('page-title', 'إدارة الطلبات')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-inbox me-2"></i>
                قائمة الطلبات
            </h5>
            <a href="{{ route('requests.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة طلب جديد
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" action="{{ route('requests.index') }}" class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">حالة الطلب</label>
                <select name="status" class="form-select">
                    <option value="">جميع الحالات</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->id }}" {{ request('status') == $status->id ? 'selected' : '' }}>
                            {{ $status->status_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">نوع الطلب</label>
                <select name="type" class="form-select">
                    <option value="">جميع الأنواع</option>
                    @foreach($types as $type)
                        <option value="{{ $type->id }}" {{ request('type') == $type->id ? 'selected' : '' }}>
                            {{ $type->request_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>تصفية
                    </button>
                    <a href="{{ route('requests.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>إعادة تعيين
                    </a>
                </div>
            </div>
        </form>

        @if($requests->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>المستخدم</th>
                        <th>نوع الطلب</th>
                        <th>الفئة</th>
                        <th>الحالة</th>
                        <th>تاريخ الإنشاء</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $request)
                    <tr>
                        <td>{{ $request->id }}</td>
                        <td>
                            @if($request->user)
                                <i class="bi bi-person-circle me-2"></i>
                                {{ $request->user->name }}
                                <br>
                                <small class="text-muted">{{ $request->user->email }}</small>
                            @else
                                <span class="text-muted">غير محدد</span>
                            @endif
                        </td>
                        <td>
                            {{ $request->requestType->request_name ?? 'غير محدد' }}
                        </td>
                        <td>
                            @if($request->requestType && $request->requestType->category)
                                <span class="badge bg-info">
                                    {{ $request->requestType->category->Request_type }}
                                </span>
                            @endif
                        </td>
                        <td>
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
                                <span class="badge bg-{{ $color }}">
                                    {{ $request->status->status_name }}
                                </span>
                            @else
                                <span class="badge bg-secondary">غير محدد</span>
                            @endif
                        </td>
                        <td>{{ $request->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('requests.show', $request) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> عرض
                                </a>
                                <a href="{{ route('requests.edit', $request) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                                @if($request->status && in_array($request->status->status_name, ['قيد المراجعة']))
                                <form action="{{ route('requests.update-status', $request) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="Request_Status_type_id" value="4">
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('هل تريد قبول هذا الطلب؟');">
                                        <i class="bi bi-check-circle"></i> قبول
                                    </button>
                                </form>
                                <form action="{{ route('requests.update-status', $request) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="Request_Status_type_id" value="5">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل تريد رفض هذا الطلب؟');">
                                        <i class="bi bi-x-circle"></i> رفض
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('requests.destroy', $request) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الطلب؟');">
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
            {{ $requests->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">لا يوجد طلبات بعد</p>
            <a href="{{ route('requests.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                إضافة أول طلب
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

