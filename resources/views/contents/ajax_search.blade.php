@if (@isset($data) && !@empty($data) && count($data)>0)
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>الصفحة</th>
                <th>Slug (عربي)</th>
                <th>Slug (إنجليزي)</th>
                <th>الحالة</th>
                <th>تاريخ الإنشاء</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $content)
            <tr class="{{ !$content->stats ? 'table-secondary' : '' }}">
                <td>{{ $content->id }}</td>
                <td>
                    @if($content->page)
                        <span class="badge bg-primary">{{ $content->page->page_name }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>{{ $content->slug ?? '-' }}</td>
                <td>{{ $content->slug_en ?? '-' }}</td>
                <td>
                    <span class="badge bg-{{ $content->stats ? 'success' : 'secondary' }}">
                        {{ $content->stats ? 'نشط' : 'غير نشط' }}
                    </span>
                </td>
                <td>{{ $content->created_at->format('Y-m-d') }}</td>
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        <a href="{{ route('contents.show', $content) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> عرض
                        </a>
                        <a href="{{ route('contents.edit', $content) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> تعديل
                        </a>
                        <form action="{{ route('contents.toggle-active', $content) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $content->stats ? 'btn-secondary' : 'btn-success' }}" title="{{ $content->stats ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                <i class="bi bi-toggle-{{ $content->stats ? 'on' : 'off' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('contents.destroy', $content) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا المحتوى؟');">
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
<br>
<div class="col-md-12" id="ajax_pagination_in_search">
    {{ $data->links() }}
</div>
@else
<div class="alert alert-danger">
    عفوا لاتوجد بيانات لعرضها !!
</div>
@endif

