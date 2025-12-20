@extends('layouts.app')

@section('title', 'تعديل الشريك')
@section('page-title', 'تعديل الشريك')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square me-2"></i>
                    تعديل الشريك
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('partners.update', $partner) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <h6 class="mb-3 text-primary"><i class="bi bi-info-circle me-1"></i>المعلومات الأساسية</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">اسم الشريك (عربي) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $partner->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="name_en" class="form-label">اسم الشريك (إنجليزي)</label>
                            <input type="text" class="form-control @error('name_en') is-invalid @enderror" 
                                   id="name_en" name="name_en" value="{{ old('name_en', $partner->name_en) }}">
                            @error('name_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="description" class="form-label">الوصف (عربي)</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4">{{ old('description', $partner->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="description_en" class="form-label">الوصف (إنجليزي)</label>
                            <textarea class="form-control @error('description_en') is-invalid @enderror" 
                                      id="description_en" name="description_en" rows="4">{{ old('description_en', $partner->description_en) }}</textarea>
                            @error('description_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="partner_type" class="form-label">نوع الشريك (عربي)</label>
                            <input type="text" class="form-control @error('partner_type') is-invalid @enderror" 
                                   id="partner_type" name="partner_type" value="{{ old('partner_type', $partner->partner_type) }}">
                            <small class="text-muted">أنواع مقترحة: شريك ممول، شريك منفذ، شريك استراتيجي، شريك تقني</small>
                            @error('partner_type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="partner_type_en" class="form-label">نوع الشريك (إنجليزي)</label>
                            <input type="text" class="form-control @error('partner_type_en') is-invalid @enderror" 
                                   id="partner_type_en" name="partner_type_en" value="{{ old('partner_type_en', $partner->partner_type_en) }}">
                            @error('partner_type_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3 text-primary"><i class="bi bi-image me-1"></i>الشعار</h6>
                    <div class="mb-3">
                        @if($partner->logo)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $partner->logo) }}" alt="شعار الشريك" 
                                     style="max-width: 200px; max-height: 200px; object-fit: contain;" class="img-thumbnail">
                                <br><small class="text-muted">الشعار الحالي</small>
                            </div>
                        @endif
                        <label for="logo" class="form-label">شعار الشريك</label>
                        <input type="file" class="form-control @error('logo') is-invalid @enderror" 
                               id="logo" name="logo" accept="image/*">
                        <small class="text-muted">الصيغ المدعومة: JPG, PNG, GIF, SVG - الحد الأقصى: 2MB</small>
                        @error('logo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3 text-primary"><i class="bi bi-link-45deg me-1"></i>معلومات التواصل</h6>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="website" class="form-label">الموقع الإلكتروني</label>
                            <input type="url" class="form-control @error('website') is-invalid @enderror" 
                                   id="website" name="website" value="{{ old('website', $partner->website) }}">
                            @error('website')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="email" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $partner->email) }}">
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="phone" class="form-label">رقم الهاتف</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone', $partner->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="address" class="form-label">العنوان (عربي)</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" name="address" rows="2">{{ old('address', $partner->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="address_en" class="form-label">العنوان (إنجليزي)</label>
                            <textarea class="form-control @error('address_en') is-invalid @enderror" 
                                      id="address_en" name="address_en" rows="2">{{ old('address_en', $partner->address_en) }}</textarea>
                            @error('address_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="contact_person" class="form-label">الشخص المسؤول عن التواصل (عربي)</label>
                            <input type="text" class="form-control @error('contact_person') is-invalid @enderror" 
                                   id="contact_person" name="contact_person" value="{{ old('contact_person', $partner->contact_person) }}">
                            @error('contact_person')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="contact_person_en" class="form-label">الشخص المسؤول عن التواصل (إنجليزي)</label>
                            <input type="text" class="form-control @error('contact_person_en') is-invalid @enderror" 
                                   id="contact_person_en" name="contact_person_en" value="{{ old('contact_person_en', $partner->contact_person_en) }}">
                            @error('contact_person_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3 text-primary"><i class="bi bi-file-text me-1"></i>تفاصيل الشراكة</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="partnership_start_date" class="form-label">تاريخ بداية الشراكة</label>
                            <input type="date" class="form-control @error('partnership_start_date') is-invalid @enderror" 
                                   id="partnership_start_date" name="partnership_start_date" value="{{ old('partnership_start_date', $partner->partnership_start_date ? $partner->partnership_start_date->format('Y-m-d') : '') }}">
                            @error('partnership_start_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="display_order" class="form-label">ترتيب العرض</label>
                            <input type="number" class="form-control @error('display_order') is-invalid @enderror" 
                                   id="display_order" name="display_order" value="{{ old('display_order', $partner->display_order) }}" min="0">
                            @error('display_order')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="partnership_details" class="form-label">تفاصيل الشراكة (عربي)</label>
                            <textarea class="form-control @error('partnership_details') is-invalid @enderror" 
                                      id="partnership_details" name="partnership_details" rows="5">{{ old('partnership_details', $partner->partnership_details) }}</textarea>
                            @error('partnership_details')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="partnership_details_en" class="form-label">تفاصيل الشراكة (إنجليزي)</label>
                            <textarea class="form-control @error('partnership_details_en') is-invalid @enderror" 
                                      id="partnership_details_en" name="partnership_details_en" rows="5">{{ old('partnership_details_en', $partner->partnership_details_en) }}</textarea>
                            @error('partnership_details_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3 text-primary"><i class="bi bi-gear me-1"></i>إعدادات SEO</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="slug" class="form-label">رابط SEO (عربي)</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                   id="slug" name="slug" value="{{ old('slug', $partner->slug) }}">
                            @error('slug')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="slug_en" class="form-label">رابط SEO (إنجليزي)</label>
                            <input type="text" class="form-control @error('slug_en') is-invalid @enderror" 
                                   id="slug_en" name="slug_en" value="{{ old('slug_en', $partner->slug_en) }}">
                            @error('slug_en')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="meta_keywords" class="form-label">الكلمات المفتاحية (SEO)</label>
                            <input type="text" class="form-control @error('meta_keywords') is-invalid @enderror" 
                                   id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $partner->meta_keywords) }}">
                            @error('meta_keywords')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="meta_description" class="form-label">وصف SEO</label>
                            <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                      id="meta_description" name="meta_description" rows="2">{{ old('meta_description', $partner->meta_description) }}</textarea>
                            @error('meta_description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $partner->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">
                                    <i class="bi bi-star me-1"></i>شريك مميز
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $partner->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    <i class="bi bi-check-circle me-1"></i>تفعيل الشريك
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('partners.index') }}" class="btn btn-secondary">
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

