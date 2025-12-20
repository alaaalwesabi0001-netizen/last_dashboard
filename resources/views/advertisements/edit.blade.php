@extends('layouts.app')

@section('title', 'تعديل إعلان')
@section('page-title', 'تعديل إعلان')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil me-2"></i>
                    تعديل إعلان
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('advertisements.update', $advertisement) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">العنوان <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $advertisement->title) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">الوصف</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $advertisement->description) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="position" class="form-label">الموقع <span class="text-danger">*</span></label>
                            <select class="form-select" id="position" name="position" required>
                                <option value="header" {{ old('position', $advertisement->position) == 'header' ? 'selected' : '' }}>رأس الصفحة</option>
                                <option value="sidebar" {{ old('position', $advertisement->position) == 'sidebar' ? 'selected' : '' }}>الشريط الجانبي</option>
                                <option value="footer" {{ old('position', $advertisement->position) == 'footer' ? 'selected' : '' }}>تذييل الصفحة</option>
                                <option value="content" {{ old('position', $advertisement->position) == 'content' ? 'selected' : '' }}>المحتوى</option>
                                <option value="popup" {{ old('position', $advertisement->position) == 'popup' ? 'selected' : '' }}>نافذة منبثقة</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">الحالة <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="draft" {{ old('status', $advertisement->status) == 'draft' ? 'selected' : '' }}>مسودة</option>
                                <option value="active" {{ old('status', $advertisement->status) == 'active' ? 'selected' : '' }}>نشط</option>
                                <option value="expired" {{ old('status', $advertisement->status) == 'expired' ? 'selected' : '' }}>منتهي</option>
                                <option value="inactive" {{ old('status', $advertisement->status) == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">تاريخ البدء</label>
                            <input type="datetime-local" class="form-control" id="start_date" name="start_date" 
                                   value="{{ old('start_date', $advertisement->start_date ? $advertisement->start_date->format('Y-m-d\TH:i') : '') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">تاريخ الانتهاء</label>
                            <input type="datetime-local" class="form-control" id="end_date" name="end_date" 
                                   value="{{ old('end_date', $advertisement->end_date ? $advertisement->end_date->format('Y-m-d\TH:i') : '') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="link_url" class="form-label">رابط الإعلان</label>
                            <input type="url" class="form-control" id="link_url" name="link_url" value="{{ old('link_url', $advertisement->link_url) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="display_order" class="form-label">ترتيب العرض</label>
                            <input type="number" class="form-control" id="display_order" name="display_order" value="{{ old('display_order', $advertisement->display_order) }}" min="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">صورة الإعلان</label>
                        @if($advertisement->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $advertisement->image) }}" alt="{{ $advertisement->title }}" style="max-width: 200px; max-height: 150px;" class="img-thumbnail">
                            </div>
                        @endif
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">ملاحظات</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2">{{ old('notes', $advertisement->notes) }}</textarea>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $advertisement->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">تفعيل الإعلان</label>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('advertisements.index') }}" class="btn btn-secondary">إلغاء</a>
                        <button type="submit" class="btn btn-primary">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

