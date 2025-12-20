@extends('layouts.app')

@section('title', 'تعديل التسهيل الحكومي')
@section('page-title', 'تعديل التسهيل الحكومي')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square me-2"></i>
                    تعديل التسهيل الحكومي
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('government-facilities.update', $governmentFacility) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <h6 class="mb-3 text-primary"><i class="bi bi-info-circle me-1"></i>المعلومات الأساسية</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="title" class="form-label">اسم التسهيل (عربي) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $governmentFacility->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="title_en" class="form-label">اسم التسهيل (إنجليزي)</label>
                            <input type="text" class="form-control @error('title_en') is-invalid @enderror" 
                                   id="title_en" name="title_en" value="{{ old('title_en', $governmentFacility->title_en) }}">
                            @error('title_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="short_description" class="form-label">الوصف القصير (عربي)</label>
                            <textarea class="form-control @error('short_description') is-invalid @enderror" 
                                      id="short_description" name="short_description" rows="3">{{ old('short_description', $governmentFacility->short_description) }}</textarea>
                            @error('short_description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="short_description_en" class="form-label">الوصف القصير (إنجليزي)</label>
                            <textarea class="form-control @error('short_description_en') is-invalid @enderror" 
                                      id="short_description_en" name="short_description_en" rows="3">{{ old('short_description_en', $governmentFacility->short_description_en) }}</textarea>
                            @error('short_description_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="full_description" class="form-label">الوصف الكامل (عربي)</label>
                            <textarea class="form-control @error('full_description') is-invalid @enderror" 
                                      id="full_description" name="full_description" rows="6">{{ old('full_description', $governmentFacility->full_description) }}</textarea>
                            @error('full_description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="full_description_en" class="form-label">الوصف الكامل (إنجليزي)</label>
                            <textarea class="form-control @error('full_description_en') is-invalid @enderror" 
                                      id="full_description_en" name="full_description_en" rows="6">{{ old('full_description_en', $governmentFacility->full_description_en) }}</textarea>
                            @error('full_description_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3 text-primary"><i class="bi bi-building me-1"></i>معلومات الجهة المقدمة</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="providing_authority" class="form-label">الجهة المقدمة (عربي)</label>
                            <input type="text" class="form-control @error('providing_authority') is-invalid @enderror" 
                                   id="providing_authority" name="providing_authority" value="{{ old('providing_authority', $governmentFacility->providing_authority) }}">
                            @error('providing_authority')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="providing_authority_en" class="form-label">الجهة المقدمة (إنجليزي)</label>
                            <input type="text" class="form-control @error('providing_authority_en') is-invalid @enderror" 
                                   id="providing_authority_en" name="providing_authority_en" value="{{ old('providing_authority_en', $governmentFacility->providing_authority_en) }}">
                            @error('providing_authority_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="facility_type" class="form-label">نوع التسهيل (عربي)</label>
                            <input type="text" class="form-control @error('facility_type') is-invalid @enderror" 
                                   id="facility_type" name="facility_type" value="{{ old('facility_type', $governmentFacility->facility_type) }}">
                            @error('facility_type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="facility_type_en" class="form-label">نوع التسهيل (إنجليزي)</label>
                            <input type="text" class="form-control @error('facility_type_en') is-invalid @enderror" 
                                   id="facility_type_en" name="facility_type_en" value="{{ old('facility_type_en', $governmentFacility->facility_type_en) }}">
                            @error('facility_type_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3 text-primary"><i class="bi bi-file-text me-1"></i>الشروط والمزايا</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="requirements" class="form-label">الشروط والمتطلبات (عربي)</label>
                            <textarea class="form-control @error('requirements') is-invalid @enderror" 
                                      id="requirements" name="requirements" rows="5">{{ old('requirements', $governmentFacility->requirements) }}</textarea>
                            @error('requirements')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="requirements_en" class="form-label">الشروط والمتطلبات (إنجليزي)</label>
                            <textarea class="form-control @error('requirements_en') is-invalid @enderror" 
                                      id="requirements_en" name="requirements_en" rows="5">{{ old('requirements_en', $governmentFacility->requirements_en) }}</textarea>
                            @error('requirements_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="benefits" class="form-label">المزايا (عربي)</label>
                            <textarea class="form-control @error('benefits') is-invalid @enderror" 
                                      id="benefits" name="benefits" rows="5">{{ old('benefits', $governmentFacility->benefits) }}</textarea>
                            @error('benefits')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="benefits_en" class="form-label">المزايا (إنجليزي)</label>
                            <textarea class="form-control @error('benefits_en') is-invalid @enderror" 
                                      id="benefits_en" name="benefits_en" rows="5">{{ old('benefits_en', $governmentFacility->benefits_en) }}</textarea>
                            @error('benefits_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3 text-primary"><i class="bi bi-link-45deg me-1"></i>معلومات التواصل والملفات</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="application_link" class="form-label">رابط التقديم أو الموقع الرسمي</label>
                            <input type="url" class="form-control @error('application_link') is-invalid @enderror" 
                                   id="application_link" name="application_link" value="{{ old('application_link', $governmentFacility->application_link) }}">
                            @error('application_link')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="contact_info" class="form-label">معلومات التواصل</label>
                            <input type="text" class="form-control @error('contact_info') is-invalid @enderror" 
                                   id="contact_info" name="contact_info" value="{{ old('contact_info', $governmentFacility->contact_info) }}">
                            @error('contact_info')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="image" class="form-label">صورة التسهيل</label>
                            @if($governmentFacility->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $governmentFacility->image) }}" alt="صورة التسهيل" style="max-width: 200px; max-height: 200px;" class="img-thumbnail">
                                    <br><small class="text-muted">الصورة الحالية</small>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="document_file" class="form-label">ملف PDF أو وثيقة</label>
                            @if($governmentFacility->document_file)
                                <div class="mb-2">
                                    <a href="{{ asset('storage/' . $governmentFacility->document_file) }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="bi bi-file-earmark-pdf"></i> عرض الملف الحالي
                                    </a>
                                    <br><small class="text-muted">الملف الحالي</small>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('document_file') is-invalid @enderror" 
                                   id="document_file" name="document_file" accept=".pdf,.doc,.docx">
                            @error('document_file')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3 text-primary"><i class="bi bi-gear me-1"></i>إعدادات النشر</h6>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="status" class="form-label">حالة النشر <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="draft" {{ old('status', $governmentFacility->status) == 'draft' ? 'selected' : '' }}>مسودة</option>
                                <option value="published" {{ old('status', $governmentFacility->status) == 'published' ? 'selected' : '' }}>منشور</option>
                                <option value="archived" {{ old('status', $governmentFacility->status) == 'archived' ? 'selected' : '' }}>مؤرشف</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="published_at" class="form-label">تاريخ النشر</label>
                            <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror" 
                                   id="published_at" name="published_at" value="{{ old('published_at', $governmentFacility->published_at ? $governmentFacility->published_at->format('Y-m-d\TH:i') : '') }}">
                            @error('published_at')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="display_order" class="form-label">ترتيب العرض</label>
                            <input type="number" class="form-control @error('display_order') is-invalid @enderror" 
                                   id="display_order" name="display_order" value="{{ old('display_order', $governmentFacility->display_order) }}" min="0">
                            @error('display_order')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="slug" class="form-label">رابط SEO (عربي)</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                   id="slug" name="slug" value="{{ old('slug', $governmentFacility->slug) }}">
                            @error('slug')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="slug_en" class="form-label">رابط SEO (إنجليزي)</label>
                            <input type="text" class="form-control @error('slug_en') is-invalid @enderror" 
                                   id="slug_en" name="slug_en" value="{{ old('slug_en', $governmentFacility->slug_en) }}">
                            @error('slug_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="meta_keywords" class="form-label">الكلمات المفتاحية (SEO)</label>
                            <input type="text" class="form-control @error('meta_keywords') is-invalid @enderror" 
                                   id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $governmentFacility->meta_keywords) }}">
                            @error('meta_keywords')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="meta_description" class="form-label">وصف SEO</label>
                            <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                      id="meta_description" name="meta_description" rows="2">{{ old('meta_description', $governmentFacility->meta_description) }}</textarea>
                            @error('meta_description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $governmentFacility->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">
                                    <i class="bi bi-star me-1"></i>تسهيل مميز
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $governmentFacility->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    <i class="bi bi-check-circle me-1"></i>تفعيل التسهيل
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('government-facilities.index') }}" class="btn btn-secondary">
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

