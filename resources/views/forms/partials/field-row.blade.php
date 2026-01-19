<div class="field-row card mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0">حقل #{{ $index + 1 }}</h6>
            <button type="button" class="btn btn-sm btn-danger removeFieldBtn">
                <i class="bi bi-trash"></i> حذف
            </button>
        </div>
        @if(isset($isEdit) && $isEdit && $field->id)
            <input type="hidden" name="fields[{{ $index }}][id]" value="{{ $field->id }}">
        @endif
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">اسم الحقل (field_name) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="fields[{{ $index }}][field_name]" 
                       value="{{ old("fields.$index.field_name", $field->field_name ?? '') }}" required>
                <small class="text-muted">اسم الحقل في قاعدة البيانات</small>
            </div>
            <div class="col-md-3">
                <label class="form-label">التسمية (Label) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="fields[{{ $index }}][label]" 
                       value="{{ old("fields.$index.label", $field->label ?? '') }}" required>
                <small class="text-muted">النص المعروض للمستخدم</small>
            </div>
            <div class="col-md-2">
                <label class="form-label">نوع الحقل <span class="text-danger">*</span></label>
                <select class="form-select field-type-select" name="fields[{{ $index }}][field_type]" required>
                    @foreach($fieldTypes as $value => $label)
                        <option value="{{ $value }}" 
                            {{ old("fields.$index.field_type", $field->field_type ?? 'text') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">ترتيب</label>
                <input type="number" class="form-control" name="fields[{{ $index }}][sort_order]" 
                       value="{{ old("fields.$index.sort_order", $field->sort_order ?? $index) }}" min="0">
            </div>
            <div class="col-md-2">
                <label class="form-label">إلزامي</label>
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="fields[{{ $index }}][is_required]" value="1"
                           {{ old("fields.$index.is_required", $field->is_required ?? false) ? 'checked' : '' }}>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Placeholder</label>
                <input type="text" class="form-control" name="fields[{{ $index }}][placeholder]" 
                       value="{{ old("fields.$index.placeholder", $field->placeholder ?? '') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">القيمة الافتراضية</label>
                <input type="text" class="form-control" name="fields[{{ $index }}][default_value]" 
                       value="{{ old("fields.$index.default_value", $field->default_value ?? '') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">الحد الأقصى للطول</label>
                <input type="number" class="form-control" name="fields[{{ $index }}][max_length]" 
                       value="{{ old("fields.$index.max_length", $field->max_length ?? '') }}" min="1">
            </div>
            <div class="col-md-2">
                <label class="form-label">نص مساعد</label>
                <input type="text" class="form-control" name="fields[{{ $index }}][help_text]" 
                       value="{{ old("fields.$index.help_text", $field->help_text ?? '') }}">
            </div>
            <div class="col-md-12 options-field" style="display: {{ in_array(old("fields.$index.field_type", $field->field_type ?? 'text'), ['select', 'radio', 'checkbox']) ? 'block' : 'none' }};">
                <label class="form-label">الخيارات (سطر واحد لكل خيار)</label>
                <textarea class="form-control" name="fields[{{ $index }}][options]" rows="3" 
                          placeholder="خيار 1&#10;خيار 2&#10;خيار 3">{{ old("fields.$index.options", $field && $field->options ? (is_array($field->options) ? implode("\n", $field->options) : $field->options) : '') }}</textarea>
                <small class="text-muted">لحقول select, radio, checkbox</small>
            </div>
        </div>
    </div>
</div>

