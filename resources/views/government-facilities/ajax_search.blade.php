@if (@isset($data) && !@empty($data) && count($data)>0)
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم التسهيل</th>
                <th>الجهة المقدمة</th>
                <th>نوع التسهيل</th>
                <th>الحالة</th>
                <th>المشاهدات</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $facility)
            <tr class="{{ !$facility->is_active ? 'table-secondary' : '' }}">
                <td>
                    @if($facility->is_featured)
                        <i class="bi bi-star-fill text-warning" title="مميز"></i>
                    @endif
                    {{ $facility->id }}
                </td>
                <td>
                    <strong>{{ $facility->title }}</strong>
                    @if($facility->short_description)
                        <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($facility->short_description, 50) }}</small>
                    @endif
                </td>
                <td>
                    {{ $facility->providing_authority ?? '-' }}
                </td>
                <td>
                    @if($facility->facility_type)
                        <span class="badge bg-info">{{ $facility->facility_type }}</span>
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
                        $color = $statusColors[$facility->status] ?? 'secondary';
                        $statusNames = [
                            'draft' => 'مسودة',
                            'published' => 'منشور',
                            'archived' => 'مؤرشف',
                        ];
                    @endphp
                    <span class="badge bg-{{ $color }}">{{ $statusNames[$facility->status] ?? $facility->status }}</span>
                </td>
                <td>{{ $facility->views_count }}</td>
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        <a href="{{ route('government-facilities.show', $facility) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> عرض
                        </a>
                        <a href="{{ route('government-facilities.edit', $facility) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> تعديل
                        </a>
                        <form action="{{ route('government-facilities.toggle-featured', $facility) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $facility->is_featured ? 'btn-warning' : 'btn-outline-warning' }}" title="{{ $facility->is_featured ? 'إلغاء التمييز' : 'تمييز' }}">
                                <i class="bi bi-star{{ $facility->is_featured ? '-fill' : '' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('government-facilities.toggle-active', $facility) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $facility->is_active ? 'btn-secondary' : 'btn-success' }}" title="{{ $facility->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                <i class="bi bi-toggle-{{ $facility->is_active ? 'on' : 'off' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('government-facilities.destroy', $facility) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا التسهيل؟');">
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

