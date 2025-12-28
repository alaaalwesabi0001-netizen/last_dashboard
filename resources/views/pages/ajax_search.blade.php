@if (@isset($data) && !@empty($data) && count($data)>0)
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم الصفحة (عربي)</th>
                <th>اسم الصفحة (إنجليزي)</th>
                <th>عدد المحتويات</th>
                <th>الحالة</th>
                <th>تاريخ الإنشاء</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $page)
            <tr class="{{ !$page->stats ? 'table-secondary' : '' }}">
                <td>{{ $page->id }}</td>
                <td><strong>{{ $page->page_name }}</strong></td>
                <td>{{ $page->page_name_en ?? '-' }}</td>
                <td>
                    <span class="badge bg-info">{{ $page->contents_count }}</span>
                </td>
                <td>
                    <span class="badge bg-{{ $page->stats ? 'success' : 'secondary' }}">
                        {{ $page->stats ? 'نشط' : 'غير نشط' }}
                    </span>
                </td>
                <td>{{ $page->created_at->format('Y-m-d') }}</td>
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        <a href="{{ route('pages.show', $page) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> عرض
                        </a>
                        <a href="{{ route('pages.edit', $page) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> تعديل
                        </a>
                        <form action="{{ route('pages.toggle-active', $page) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $page->stats ? 'btn-secondary' : 'btn-success' }}" title="{{ $page->stats ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                <i class="bi bi-toggle-{{ $page->stats ? 'on' : 'off' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('pages.destroy', $page) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذه الصفحة؟');">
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

