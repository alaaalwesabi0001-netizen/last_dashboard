@if (@isset($data) && !@empty($data) && count($data)>0)
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>العنوان</th>
                <th>الفئة</th>
                <th>الكاتب</th>
                <th>الحالة</th>
                <th>تاريخ النشر</th>
                <th>المشاهدات</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr class="{{ !$item->is_active ? 'table-secondary' : '' }}">
                <td>
                    @if($item->is_featured)
                        <i class="bi bi-star-fill text-warning" title="خبر مميز"></i>
                    @endif
                    {{ $item->id }}
                </td>
                <td>
                    <strong>{{ $item->title }}</strong>
                    @if($item->excerpt)
                        <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($item->excerpt, 50) }}</small>
                    @endif
                </td>
                <td>
                    @if($item->category)
                        <span class="badge bg-info">{{ $item->category->name }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    @if($item->author)
                        {{ $item->author->name }}
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    @php
                        $statusColors = [
                            'draft' => 'secondary',
                            'published' => 'success',
                            'archived' => 'dark',
                        ];
                        $color = $statusColors[$item->status] ?? 'secondary';
                        $statusNames = [
                            'draft' => 'مسودة',
                            'published' => 'منشور',
                            'archived' => 'مؤرشف',
                        ];
                    @endphp
                    <span class="badge bg-{{ $color }}">{{ $statusNames[$item->status] ?? $item->status }}</span>
                </td>
                <td>
                    @if($item->published_at)
                        {{ $item->published_at->format('Y-m-d') }}
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>{{ $item->views_count }}</td>
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        <a href="{{ route('news.show', $item) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> عرض
                        </a>
                        <a href="{{ route('news.edit', $item) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> تعديل
                        </a>
                        <form action="{{ route('news.toggle-featured', $item) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $item->is_featured ? 'btn-warning' : 'btn-outline-warning' }}" title="{{ $item->is_featured ? 'إلغاء التمييز' : 'تمييز' }}">
                                <i class="bi bi-star{{ $item->is_featured ? '-fill' : '' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('news.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الخبر؟');">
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

