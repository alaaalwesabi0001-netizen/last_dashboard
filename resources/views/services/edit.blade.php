@extends('layouts.app')

@section('title', 'تعديل خدمة')
@section('page-title', 'تعديل خدمة')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil me-2"></i>
                    تعديل خدمة
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('services.update', $service) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">اسم الخدمة <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $service->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">الوصف المختصر</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $service->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="full_description" class="form-label">الوصف التفصيلي</label>
                        <textarea class="form-control" id="full_description" name="full_description" rows="6">{{ old('full_description', $service->full_description) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">فئة الخدمة</label>
                            <select class="form-select" id="category_id" name="category_id">
                                <option value="">اختر الفئة</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $service->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="service_type" class="form-label">نوع الخدمة <span class="text-danger">*</span></label>
                            <select class="form-select" id="service_type" name="service_type" required>
                                <option value="free" {{ old('service_type', $service->service_type) == 'free' ? 'selected' : '' }}>مجانية</option>
                                <option value="paid" {{ old('service_type', $service->service_type) == 'paid' ? 'selected' : '' }}>مدفوعة</option>
                                <option value="subscription" {{ old('service_type', $service->service_type) == 'subscription' ? 'selected' : '' }}>اشتراك</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">السعر (ر.س)</label>
                            <input type="number" class="form-control" id="price" name="price" value="{{ old('price', $service->price) }}" step="0.01" min="0">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="duration" class="form-label">مدة الخدمة</label>
                            <input type="text" class="form-control" id="duration" name="duration" value="{{ old('duration', $service->duration) }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">حالة الخدمة <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active" {{ old('status', $service->status) == 'active' ? 'selected' : '' }}>نشطة</option>
                                <option value="inactive" {{ old('status', $service->status) == 'inactive' ? 'selected' : '' }}>غير نشطة</option>
                                <option value="coming_soon" {{ old('status', $service->status) == 'coming_soon' ? 'selected' : '' }}>قريباً</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="display_order" class="form-label">ترتيب العرض</label>
                            <input type="number" class="form-control" id="display_order" name="display_order" value="{{ old('display_order', $service->display_order) }}" min="0">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="image" class="form-label">صورة الخدمة</label>
                            @if($service->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" style="max-width: 200px; max-height: 150px;" class="img-thumbnail">
                                </div>
                            @endif
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="icon" class="form-label">أيقونة الخدمة</label>
                            <input type="text" class="form-control" id="icon" name="icon" value="{{ old('icon', $service->icon) }}" placeholder="bi-gear">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="requirements" class="form-label">متطلبات الخدمة</label>
                        <textarea class="form-control" id="requirements" name="requirements" rows="3">{{ old('requirements', $service->requirements) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="benefits" class="form-label">فوائد الخدمة</label>
                        <textarea class="form-control" id="benefits" name="benefits" rows="3">{{ old('benefits', $service->benefits) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="external_link" class="form-label">رابط خارجي</label>
                        <input type="url" class="form-control" id="external_link" name="external_link" value="{{ old('external_link', $service->external_link) }}">
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $service->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">خدمة مميزة</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">تفعيل الخدمة</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('services.index') }}" class="btn btn-secondary">إلغاء</a>
                        <button type="submit" class="btn btn-primary">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

