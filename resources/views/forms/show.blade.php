@extends('layouts.app')

@section('title', 'عرض النموذج')
@section('page-title', 'عرض النموذج: ' . $form->name)

@section('content')
<div class="row">
    <!-- Form Details -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        معلومات النموذج
                    </h5>
                    <div>
                        <a href="{{ route('forms.edit', $form) }}" class="btn btn-light btn-sm">
                            <i class="bi bi-pencil me-1"></i>تعديل
                        </a>
                        <a href="{{ route('forms.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-right me-1"></i>العودة
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-sm">
                    <tr>
                        <th width="40%">اسم النموذج:</th>
                        <td>{{ $form->name }}</td>
                    </tr>
                    <tr>
                        <th>الوصف:</th>
                        <td>{{ $form->description ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>اسم الجدول:</th>
                        <td><code class="small">{{ $form->table_name }}</code></td>
                    </tr>
                    <tr>
                        <th>Slug:</th>
                        <td><code class="small">{{ $form->slug }}</code></td>
                    </tr>
                    <tr>
                        <th>الحالة:</th>
                        <td>
                            <span class="badge bg-{{ $form->is_active ? 'success' : 'secondary' }}">
                                {{ $form->is_active ? 'نشط' : 'غير نشط' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>عدد الحقول:</th>
                        <td><span class="badge bg-info">{{ $form->fields->count() }}</span></td>
                    </tr>
                    <tr>
                        <th>عدد الإرسالات:</th>
                        <td><span class="badge bg-secondary">{{ $form->submissions->count() }}</span></td>
                    </tr>
                    <tr>
                        <th>تاريخ الإنشاء:</th>
                        <td>{{ $form->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Form Input -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square me-2"></i>
                    إدخال البيانات
                </h5>
            </div>
            <div class="card-body">
                @if($form->is_active)
                    @if($form->fields->count() > 0)
                        <form action="{{ route('forms.submit', $form) }}" method="POST" id="formSubmission">
                            @csrf

                            @foreach($form->fields->sortBy('sort_order') as $field)
                                <div class="mb-3">
                                    @php
                                        $fieldName = \Illuminate\Support\Str::snake($field->field_name);
                                        $fieldValue = old($fieldName, $field->default_value ?? '');
                                    @endphp

                                    <label for="field_{{ $field->id }}" class="form-label">
                                        {{ $field->label }}
                                        @if($field->is_required)
                                            <span class="text-danger">*</span>
                                        @endif
                                    </label>

                                    @if($field->help_text)
                                        <small class="text-muted d-block mb-1">
                                            <i class="bi bi-info-circle"></i> {{ $field->help_text }}
                                        </small>
                                    @endif

                                    @switch($field->field_type)
                                        @case('textarea')
                                            <textarea 
                                                class="form-control @error($fieldName) is-invalid @enderror" 
                                                id="field_{{ $field->id }}" 
                                                name="{{ $fieldName }}" 
                                                rows="4"
                                                placeholder="{{ $field->placeholder ?? '' }}"
                                                @if($field->is_required) required @endif
                                                @if($field->max_length) maxlength="{{ $field->max_length }}" @endif
                                            >{{ $fieldValue }}</textarea>
                                            @break

                                        @case('select')
                                            <select 
                                                class="form-select @error($fieldName) is-invalid @enderror" 
                                                id="field_{{ $field->id }}" 
                                                name="{{ $fieldName }}"
                                                @if($field->is_required) required @endif
                                            >
                                                <option value="">-- اختر --</option>
                                                @if($field->options && is_array($field->options))
                                                    @foreach($field->options as $option)
                                                        <option value="{{ $option }}" {{ old($fieldName) == $option ? 'selected' : '' }}>
                                                            {{ $option }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @break

                                        @case('radio')
                                            <div>
                                                @if($field->options && is_array($field->options))
                                                    @foreach($field->options as $option)
                                                        <div class="form-check">
                                                            <input 
                                                                class="form-check-input @error($fieldName) is-invalid @enderror" 
                                                                type="radio" 
                                                                id="field_{{ $field->id }}_{{ $loop->index }}" 
                                                                name="{{ $fieldName }}" 
                                                                value="{{ $option }}"
                                                                {{ old($fieldName) == $option ? 'checked' : '' }}
                                                                @if($field->is_required) required @endif
                                                            >
                                                            <label class="form-check-label" for="field_{{ $field->id }}_{{ $loop->index }}">
                                                                {{ $option }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                            @break

                                        @case('checkbox')
                                            <div class="form-check">
                                                <input 
                                                    class="form-check-input @error($fieldName) is-invalid @enderror" 
                                                    type="checkbox" 
                                                    id="field_{{ $field->id }}" 
                                                    name="{{ $fieldName }}" 
                                                    value="1"
                                                    {{ old($fieldName) ? 'checked' : '' }}
                                                >
                                                <label class="form-check-label" for="field_{{ $field->id }}">
                                                    {{ $field->placeholder ?? 'نعم' }}
                                                </label>
                                            </div>
                                            @break

                                        @case('file')
                                        @case('image')
                                            <input 
                                                type="file" 
                                                class="form-control @error($fieldName) is-invalid @enderror" 
                                                id="field_{{ $field->id }}" 
                                                name="{{ $fieldName }}"
                                                accept="{{ $field->field_type == 'image' ? 'image/*' : '' }}"
                                                @if($field->is_required) required @endif
                                            >
                                            @break

                                        @case('date')
                                            <input 
                                                type="date" 
                                                class="form-control @error($fieldName) is-invalid @enderror" 
                                                id="field_{{ $field->id }}" 
                                                name="{{ $fieldName }}" 
                                                value="{{ $fieldValue }}"
                                                placeholder="{{ $field->placeholder ?? '' }}"
                                                @if($field->is_required) required @endif
                                            >
                                            @break

                                        @case('datetime')
                                            <input 
                                                type="datetime-local" 
                                                class="form-control @error($fieldName) is-invalid @enderror" 
                                                id="field_{{ $field->id }}" 
                                                name="{{ $fieldName }}" 
                                                value="{{ $fieldValue }}"
                                                placeholder="{{ $field->placeholder ?? '' }}"
                                                @if($field->is_required) required @endif
                                            >
                                            @break

                                        @case('hidden')
                                            <input 
                                                type="hidden" 
                                                id="field_{{ $field->id }}" 
                                                name="{{ $fieldName }}" 
                                                value="{{ $fieldValue }}"
                                            >
                                            @break

                                        @default
                                            <input 
                                                type="{{ $field->field_type == 'number' ? 'number' : ($field->field_type == 'email' ? 'email' : ($field->field_type == 'tel' ? 'tel' : ($field->field_type == 'url' ? 'url' : ($field->field_type == 'password' ? 'password' : 'text')))) }}" 
                                                class="form-control @error($fieldName) is-invalid @enderror" 
                                                id="field_{{ $field->id }}" 
                                                name="{{ $fieldName }}" 
                                                value="{{ $fieldValue }}"
                                                placeholder="{{ $field->placeholder ?? '' }}"
                                                @if($field->is_required) required @endif
                                                @if($field->max_length) maxlength="{{ $field->max_length }}" @endif
                                            >
                                    @endswitch

                                    @error($fieldName)
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-1"></i>حفظ البيانات
                                </button>
                                <button type="reset" class="btn btn-secondary">
                                    <i class="bi bi-arrow-clockwise me-1"></i>إعادة تعيين
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            لا توجد حقول في هذا النموذج. يرجى إضافة حقول أولاً.
                        </div>
                    @endif
                @else
                    <div class="alert alert-secondary">
                        <i class="bi bi-info-circle me-2"></i>
                        هذا النموذج غير مفعّل حالياً.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
