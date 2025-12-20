@extends('layouts.app')

@section('title', 'تعديل طلب')
@section('page-title', 'تعديل طلب')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil me-2"></i>
                    تعديل طلب
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('requests.update', $request) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">المستخدم</label>
                        <input type="text" class="form-control" value="{{ $request->user->name ?? 'غير محدد' }} ({{ $request->user->email ?? 'N/A' }})" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="Request_type_id" class="form-label">نوع الطلب <span class="text-danger">*</span></label>
                        <select class="form-select @error('Request_type_id') is-invalid @enderror" id="Request_type_id" name="Request_type_id" required>
                            <option value="">اختر نوع الطلب</option>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}" {{ old('Request_type_id', $request->Request_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->request_name }} 
                                    @if($type->category)
                                        - {{ $type->category->Request_type }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('Request_type_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Request_Status_type_id" class="form-label">حالة الطلب <span class="text-danger">*</span></label>
                        <select class="form-select @error('Request_Status_type_id') is-invalid @enderror" id="Request_Status_type_id" name="Request_Status_type_id" required>
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}" {{ old('Request_Status_type_id', $request->Request_Status_type_id) == $status->id ? 'selected' : '' }}>
                                    {{ $status->status_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('Request_Status_type_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="stats" name="stats" value="1" {{ old('stats', $request->stats) ? 'checked' : '' }}>
                        <label class="form-check-label" for="stats">
                            تفعيل الطلب
                        </label>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('requests.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-right me-1"></i>
                            إلغاء
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            تحديث
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

