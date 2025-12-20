@extends('layouts.app')

@section('title', 'تعديل نوع المحتوى')
@section('page-title', 'تعديل نوع المحتوى')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-pencil-square me-2"></i>
            تعديل نوع المحتوى
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('content-types.update', $contentType) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="type" class="form-label">النوع (عربي) <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('type') is-invalid @enderror" 
                           id="type" name="type" value="{{ old('type', $contentType->type) }}" required>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="type_en" class="form-label">النوع (إنجليزي)</label>
                    <input type="text" class="form-control @error('type_en') is-invalid @enderror" 
                           id="type_en" name="type_en" value="{{ old('type_en', $contentType->type_en) }}">
                    @error('type_en')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="stats" name="stats" value="1" {{ old('stats', $contentType->stats) ? 'checked' : '' }}>
                    <label class="form-check-label" for="stats">
                        تفعيل النوع
                    </label>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>تحديث
                </button>
                <a href="{{ route('content-types.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-1"></i>إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

