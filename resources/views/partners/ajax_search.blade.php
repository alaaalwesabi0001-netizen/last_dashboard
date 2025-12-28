@if (@isset($data) && !@empty($data) && count($data)>0)
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>الشعار</th>
                <th>اسم الشريك</th>
                <th>نوع الشريك</th>
                <th>الموقع الإلكتروني</th>
                <th>الحالة</th>
                <th>المشاهدات</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $partner)
            <tr class="{{ !$partner->is_active ? 'table-secondary' : '' }}">
                <td>
                    @if($partner->is_featured)
                        <i class="bi bi-star-fill text-warning" title="مميز"></i>
                    @endif
                    {{ $partner->id }}
                </td>
                <td>
                    @if($partner->logo)
                        <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" 
                             style="max-width: 60px; max-height: 60px; object-fit: contain;" class="img-thumbnail">
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    <strong>{{ $partner->name }}</strong>
                    @if($partner->description)
                        <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($partner->description, 50) }}</small>
                    @endif
                </td>
                <td>
                    @if($partner->partner_type)
                        <span class="badge bg-info">{{ $partner->partner_type }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    @if($partner->website)
                        <a href="{{ $partner->website }}" target="_blank" class="text-decoration-none">
                            {{ \Illuminate\Support\Str::limit($partner->website, 30) }}
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    <span class="badge bg-{{ $partner->is_active ? 'success' : 'secondary' }}">
                        {{ $partner->is_active ? 'نشط' : 'غير نشط' }}
                    </span>
                </td>
                <td>{{ $partner->views_count }}</td>
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        <a href="{{ route('partners.show', $partner) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> عرض
                        </a>
                        <a href="{{ route('partners.edit', $partner) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> تعديل
                        </a>
                        <form action="{{ route('partners.toggle-featured', $partner) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $partner->is_featured ? 'btn-warning' : 'btn-outline-warning' }}" title="{{ $partner->is_featured ? 'إلغاء التمييز' : 'تمييز' }}">
                                <i class="bi bi-star{{ $partner->is_featured ? '-fill' : '' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('partners.toggle-active', $partner) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $partner->is_active ? 'btn-secondary' : 'btn-success' }}" title="{{ $partner->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                <i class="bi bi-toggle-{{ $partner->is_active ? 'on' : 'off' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('partners.destroy', $partner) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الشريك؟');">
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

