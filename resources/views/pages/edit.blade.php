@extends('layouts.app')

@section('title', 'تعديل الصفحة')
@section('page-title', 'تعديل الصفحة')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-pencil-square me-2"></i>
            تعديل الصفحة
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('pages.update', $page) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="page_name" class="form-label">اسم الصفحة (عربي) <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('page_name') is-invalid @enderror" 
                           id="page_name" name="page_name" value="{{ old('page_name', $page->page_name) }}" required>
                    @error('page_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="page_name_en" class="form-label">اسم الصفحة (إنجليزي)</label>
                    <input type="text" class="form-control @error('page_name_en') is-invalid @enderror" 
                           id="page_name_en" name="page_name_en" value="{{ old('page_name_en', $page->page_name_en) }}">
                    @error('page_name_en')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="stats" name="stats" value="1" {{ old('stats', $page->stats) ? 'checked' : '' }}>
                    <label class="form-check-label" for="stats">
                        تفعيل الصفحة
                    </label>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>تحديث
                </button>
                <a href="{{ route('pages.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-1"></i>إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

