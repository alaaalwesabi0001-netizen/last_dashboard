@if (isset($data) && !empty($data) && $data->count() > 0)
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>العنوان</th>
                <th>الموقع</th>
                <th>الحالة</th>
                <th>تاريخ البدء</th>
                <th>تاريخ الانتهاء</th>
                <th>النقرات</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $ad)
            <tr>
                <td>{{ $ad->id }}</td>
                <td>
                    <strong>{{ $ad->title }}</strong>
                    @if($ad->image)
                        <br><small class="text-muted">يحتوي على صورة</small>
                    @endif
                </td>
                <td>
                    @php
                        $positions = [
                            'header' => 'رأس الصفحة',
                            'sidebar' => 'الشريط الجانبي',
                            'footer' => 'تذييل الصفحة',
                            'content' => 'المحتوى',
                            'popup' => 'نافذة منبثقة',
                        ];
                    @endphp
                    <span class="badge bg-info">{{ $positions[$ad->position] ?? $ad->position }}</span>
                </td>
                <td>
                    @php
                        $statusColors = [
                            'draft' => 'secondary',
                            'active' => 'success',
                            'expired' => 'danger',
                            'inactive' => 'dark',
                        ];
                        $statusNames = [
                            'draft' => 'مسودة',
                            'active' => 'نشط',
                            'expired' => 'منتهي',
                            'inactive' => 'غير نشط',
                        ];
                    @endphp
                    <span class="badge bg-{{ $statusColors[$ad->status] ?? 'secondary' }}">
                        {{ $statusNames[$ad->status] ?? $ad->status }}
                    </span>
                </td>
                <td>{{ $ad->start_date ? $ad->start_date->format('Y-m-d') : '-' }}</td>
                <td>{{ $ad->end_date ? $ad->end_date->format('Y-m-d') : '-' }}</td>
                <td>{{ $ad->clicks_count ?? 0 }}</td>
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        <a href="{{ route('advertisements.show', $ad) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> عرض
                        </a>
                        <a href="{{ route('advertisements.edit', $ad) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> تعديل
                        </a>
                        <form action="{{ route('advertisements.toggle-active', $ad) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $ad->is_active ? 'btn-secondary' : 'btn-success' }}">
                                <i class="bi bi-{{ $ad->is_active ? 'toggle-on' : 'toggle-off' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('advertisements.destroy', $ad) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الإعلان؟');">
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
<div class="alert alert-warning text-center py-4">
    <i class="bi bi-search" style="font-size: 2rem; color: #856404;"></i>
    <p class="mb-0 mt-2"><strong>عفواً، لا توجد نتائج للبحث!</strong></p>
    <p class="mb-0 text-muted">جرب البحث بكلمات مختلفة أو قم بتعديل الفلاتر</p>
</div>
@endif

