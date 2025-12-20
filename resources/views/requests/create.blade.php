@extends('layouts.app')

@section('title', 'إضافة طلب جديد')
@section('page-title', 'إضافة طلب جديد')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-plus-circle me-2"></i>
                    إضافة طلب جديد
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('requests.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="user_id" class="form-label">المستخدم</label>
                        <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id">
                            <option value="">اختر المستخدم (اختياري)</option>
                            @foreach(\App\Models\User::where('is_active', true)->get() as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Request_type_id" class="form-label">نوع الطلب <span class="text-danger">*</span></label>
                        <select class="form-select @error('Request_type_id') is-invalid @enderror" id="Request_type_id" name="Request_type_id" required>
                            <option value="">اختر نوع الطلب</option>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}" {{ old('Request_type_id') == $type->id ? 'selected' : '' }}>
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
                        <label for="Request_Status_type_id" class="form-label">حالة الطلب</label>
                        <select class="form-select @error('Request_Status_type_id') is-invalid @enderror" id="Request_Status_type_id" name="Request_Status_type_id">
                            <option value="">قيد المراجعة (افتراضي)</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}" {{ old('Request_Status_type_id') == $status->id ? 'selected' : '' }}>
                                    {{ $status->status_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('Request_Status_type_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="stats" name="stats" value="1" {{ old('stats') ? 'checked' : '' }}>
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
                            حفظ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

