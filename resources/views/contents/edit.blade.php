@extends('layouts.app')

@section('title', 'تعديل المحتوى')
@section('page-title', 'تعديل المحتوى')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square me-2"></i>
                    تعديل المحتوى
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('contents.update', $content) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @php
                        $contentInfo = $content->contentInfos->first();
                        $contentDetail = $contentInfo ? $contentInfo->contentDetails->first() : null;
                    @endphp

                    <h6 class="mb-3 text-primary"><i class="bi bi-info-circle me-1"></i>معلومات المحتوى الأساسية</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="page_id" class="form-label">الصفحة <span class="text-danger">*</span></label>
                            <select class="form-select @error('page_id') is-invalid @enderror" id="page_id" name="page_id" required>
                                <option value="">اختر الصفحة</option>
                                @foreach($pages as $page)
                                    <option value="{{ $page->id }}" {{ old('page_id', $content->page_id) == $page->id ? 'selected' : '' }}>
                                        {{ $page->page_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('page_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label for="slug" class="form-label">Slug (عربي)</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                   id="slug" name="slug" value="{{ old('slug', $content->slug) }}">
                            @error('slug')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label for="slug_en" class="form-label">Slug (إنجليزي)</label>
                            <input type="text" class="form-control @error('slug_en') is-invalid @enderror" 
                                   id="slug_en" name="slug_en" value="{{ old('slug_en', $content->slug_en) }}">
                            @error('slug_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="stats" name="stats" value="1" {{ old('stats', $content->stats) ? 'checked' : '' }}>
                            <label class="form-check-label" for="stats">
                                تفعيل المحتوى
                            </label>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3 text-primary"><i class="bi bi-file-text me-1"></i>معلومات المحتوى التفصيلية</h6>
                    @if($contentInfo)
                        <input type="hidden" name="content_info_id" value="{{ $contentInfo->id }}">
                    @endif
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="content_type_id" class="form-label">نوع المحتوى</label>
                            <select class="form-select @error('content_type_id') is-invalid @enderror" id="content_type_id" name="content_type_id">
                                <option value="">اختر نوع المحتوى</option>
                                @foreach($contentTypes as $contentType)
                                    <option value="{{ $contentType->id }}" {{ old('content_type_id', $contentInfo?->content_type_id) == $contentType->id ? 'selected' : '' }}>
                                        {{ $contentType->type }}
                                    </option>
                                @endforeach
                            </select>
                            @error('content_type_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">&nbsp;</label>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="content_info_stats" name="content_info_stats" value="1" {{ old('content_info_stats', $contentInfo?->stats ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="content_info_stats">
                                    تفعيل معلومات المحتوى
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="content" class="form-label">المحتوى (عربي)</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" name="content" rows="6">{{ old('content', $contentInfo?->content) }}</textarea>
                            @error('content')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="content_en" class="form-label">المحتوى (إنجليزي)</label>
                            <textarea class="form-control @error('content_en') is-invalid @enderror" 
                                      id="content_en" name="content_en" rows="6">{{ old('content_en', $contentInfo?->content_en) }}</textarea>
                            @error('content_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3 text-primary"><i class="bi bi-link-45deg me-1"></i>تفاصيل إضافية</h6>
                    @if($contentDetail)
                        <input type="hidden" name="content_detail_id" value="{{ $contentDetail->id }}">
                    @endif
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="URL" class="form-label">رابط URL</label>
                            <input type="text" class="form-control @error('URL') is-invalid @enderror" 
                                   id="URL" name="URL" value="{{ old('URL', $contentDetail?->URL) }}" placeholder="https://example.com">
                            @error('URL')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">&nbsp;</label>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="content_detail_stats" name="content_detail_stats" value="1" {{ old('content_detail_stats', $contentDetail?->stats ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="content_detail_stats">
                                    تفعيل التفاصيل
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="additional_info" class="form-label">معلومات إضافية (عربي)</label>
                            <textarea class="form-control @error('additional_info') is-invalid @enderror" 
                                      id="additional_info" name="additional_info" rows="4">{{ old('additional_info', $contentDetail?->additional_info) }}</textarea>
                            @error('additional_info')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="additional_info_en" class="form-label">معلومات إضافية (إنجليزي)</label>
                            <textarea class="form-control @error('additional_info_en') is-invalid @enderror" 
                                      id="additional_info_en" name="additional_info_en" rows="4">{{ old('additional_info_en', $contentDetail?->additional_info_en) }}</textarea>
                            @error('additional_info_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('contents.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-right me-1"></i>إلغاء
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>تحديث
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

