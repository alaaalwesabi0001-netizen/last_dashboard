@extends('layouts.app')

@section('title', 'تعديل مشروع')
@section('page-title', 'تعديل مشروع')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil me-2"></i>
                    تعديل مشروع
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('projects.update', $project) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">اسم المشروع <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $project->name) }}" 
                                   required
                                   placeholder="أدخل اسم المشروع">
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="owner_id" class="form-label">صاحب المشروع</label>
                            <select class="form-select @error('owner_id') is-invalid @enderror" id="owner_id" name="owner_id">
                                <option value="">اختر صاحب المشروع (اختياري)</option>
                                @foreach($owners as $owner)
                                    <option value="{{ $owner->id }}" {{ old('owner_id', $project->owner_id) == $owner->id ? 'selected' : '' }}>
                                        {{ $owner->name }} ({{ $owner->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('owner_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">وصف المشروع</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="4"
                                  placeholder="أدخل وصف المشروع">{{ old('description', $project->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="category_id" class="form-label">فئة المشروع</label>
                            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                                <option value="">اختر الفئة</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $project->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="status_id" class="form-label">حالة المشروع</label>
                            <select class="form-select @error('status_id') is-invalid @enderror" id="status_id" name="status_id">
                                <option value="">اختر الحالة</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status->id }}" {{ old('status_id', $project->status_id) == $status->id ? 'selected' : '' }}>
                                        {{ $status->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="request_id" class="form-label">ربط مع طلب</label>
                            <select class="form-select @error('request_id') is-invalid @enderror" id="request_id" name="request_id">
                                <option value="">لا يوجد (اختياري)</option>
                                @foreach($requests as $req)
                                    <option value="{{ $req->id }}" {{ old('request_id', $project->request_id) == $req->id ? 'selected' : '' }}>
                                        طلب #{{ $req->id }} - {{ $req->user->name ?? 'غير محدد' }} - {{ $req->requestType->request_name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('request_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="required_capital" class="form-label">رأس المال المطلوب (ر.س)</label>
                            <input type="number" 
                                   class="form-control @error('required_capital') is-invalid @enderror" 
                                   id="required_capital" 
                                   name="required_capital" 
                                   value="{{ old('required_capital', $project->required_capital) }}" 
                                   step="0.01"
                                   min="0"
                                   placeholder="0.00">
                            @error('required_capital')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="available_capital" class="form-label">رأس المال المتاح (ر.س)</label>
                            <input type="number" 
                                   class="form-control @error('available_capital') is-invalid @enderror" 
                                   id="available_capital" 
                                   name="available_capital" 
                                   value="{{ old('available_capital', $project->available_capital) }}" 
                                   step="0.01"
                                   min="0"
                                   placeholder="0.00">
                            @error('available_capital')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="sector" class="form-label">القطاع/المجال</label>
                            <input type="text" 
                                   class="form-control @error('sector') is-invalid @enderror" 
                                   id="sector" 
                                   name="sector" 
                                   value="{{ old('sector', $project->sector) }}" 
                                   placeholder="مثال: تقنية، تجارة، صناعة">
                            @error('sector')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="governorate_id" class="form-label">المحافظة</label>
                            <select class="form-select @error('governorate_id') is-invalid @enderror" id="governorate_id" name="governorate_id">
                                <option value="">اختر المحافظة</option>
                                @foreach($governorates as $governorate)
                                    <option value="{{ $governorate->id }}" 
                                        data-lat="{{ $governorate->latitude }}" 
                                        data-lng="{{ $governorate->longitude }}"
                                        {{ old('governorate_id', $project->governorate_id) == $governorate->id ? 'selected' : '' }}>
                                        {{ $governorate->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('governorate_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="location" class="form-label">الموقع التفصيلي</label>
                            <input type="text" 
                                   class="form-control @error('location') is-invalid @enderror" 
                                   id="location" 
                                   name="location" 
                                   value="{{ old('location', $project->location) }}" 
                                   placeholder="موقع المشروع التفصيلي">
                            @error('location')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-2 mb-3">
                            <label for="latitude" class="form-label">خط العرض</label>
                            <input type="number" 
                                   class="form-control @error('latitude') is-invalid @enderror" 
                                   id="latitude" 
                                   name="latitude" 
                                   value="{{ old('latitude', $project->latitude) }}" 
                                   step="0.00000001"
                                   placeholder="15.3694">
                            <small class="text-muted">اختياري</small>
                            @error('latitude')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-2 mb-3">
                            <label for="longitude" class="form-label">خط الطول</label>
                            <input type="number" 
                                   class="form-control @error('longitude') is-invalid @enderror" 
                                   id="longitude" 
                                   name="longitude" 
                                   value="{{ old('longitude', $project->longitude) }}" 
                                   step="0.00000001"
                                   placeholder="44.1910">
                            <small class="text-muted">اختياري</small>
                            @error('longitude')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="start_date" class="form-label">تاريخ البدء</label>
                            <input type="date" 
                                   class="form-control @error('start_date') is-invalid @enderror" 
                                   id="start_date" 
                                   name="start_date" 
                                   value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}">
                            @error('start_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="expected_end_date" class="form-label">تاريخ الانتهاء المتوقع</label>
                            <input type="date" 
                                   class="form-control @error('expected_end_date') is-invalid @enderror" 
                                   id="expected_end_date" 
                                   name="expected_end_date" 
                                   value="{{ old('expected_end_date', $project->expected_end_date?->format('Y-m-d')) }}">
                            @error('expected_end_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">ملاحظات</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" 
                                  name="notes" 
                                  rows="3"
                                  placeholder="ملاحظات إضافية">{{ old('notes', $project->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">
                                    <i class="bi bi-star me-1"></i>
                                    مشروع مميز
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $project->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    <i class="bi bi-check-circle me-1"></i>
                                    تفعيل المشروع
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('projects.index') }}" class="btn btn-secondary">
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
@push('scripts')
<script>
    // تعبئة الإحداثيات تلقائياً عند اختيار المحافظة
    document.getElementById('governorate_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value && selectedOption.dataset.lat && selectedOption.dataset.lng) {
            document.getElementById('latitude').value = selectedOption.dataset.lat;
            document.getElementById('longitude').value = selectedOption.dataset.lng;
        }
    });
</script>
@endpush
@endsection

