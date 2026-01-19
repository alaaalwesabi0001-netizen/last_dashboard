@if($data->count() > 0)
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم النموذج</th>
                <th>الوصف</th>
                <th>عدد الحقول</th>
                <th>عدد الإرسالات</th>
                <th>اسم الجدول</th>
                <th>الحالة</th>
                <th>تاريخ الإنشاء</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $form)
            <tr class="{{ !$form->is_active ? 'table-secondary' : '' }}">
                <td>{{ $form->id }}</td>
                <td><strong>{{ $form->name }}</strong></td>
                <td>{{ Str::limit($form->description ?? '-', 50) }}</td>
                <td>
                    <span class="badge bg-info">{{ $form->fields_count }}</span>
                </td>
                <td>
                    <span class="badge bg-secondary">{{ $form->submissions_count }}</span>
                </td>
                <td>
                    <code class="small">{{ $form->table_name }}</code>
                </td>
                <td>
                    <span class="badge bg-{{ $form->is_active ? 'success' : 'secondary' }}">
                        {{ $form->is_active ? 'نشط' : 'غير نشط' }}
                    </span>
                </td>
                <td>{{ $form->created_at->format('Y-m-d') }}</td>
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        <a href="{{ route('forms.show', $form) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> عرض
                        </a>
                        <a href="{{ route('forms.edit', $form) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> تعديل
                        </a>
                        <form action="{{ route('forms.toggle-active', $form) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $form->is_active ? 'btn-secondary' : 'btn-success' }}" title="{{ $form->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                <i class="bi bi-toggle-{{ $form->is_active ? 'on' : 'off' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('forms.destroy', $form) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا النموذج؟ سيتم حذف الجدول المرتبط به أيضاً.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i> حذف
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-3">
    {{ $data->links() }}
</div>
@else
<div class="text-center py-5">
    <i class="bi bi-file-earmark-text" style="font-size: 3rem; color: #ccc;"></i>
    <p class="text-muted mt-3">لا توجد نتائج</p>
</div>
@endif

