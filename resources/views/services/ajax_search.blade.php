@if (@isset($data) && !@empty($data) && count($data)>0)
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم الخدمة</th>
                <th>الفئة</th>
                <th>النوع</th>
                <th>السعر</th>
                <th>الحالة</th>
                <th>الطلبات</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $service)
            <tr class="{{ !$service->is_active ? 'table-secondary' : '' }}">
                <td>
                    @if($service->is_featured)
                        <i class="bi bi-star-fill text-warning" title="خدمة مميزة"></i>
                    @endif
                    {{ $service->id }}
                </td>
                <td>
                    <strong>{{ $service->name }}</strong>
                    @if($service->description)
                        <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($service->description, 50) }}</small>
                    @endif
                </td>
                <td>
                    @if($service->category)
                        <span class="badge bg-info">
                            @if($service->category->icon)
                                <i class="bi {{ $service->category->icon }} me-1"></i>
                            @endif
                            {{ $service->category->name }}
                        </span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    @php
                        $typeNames = [
                            'free' => 'مجانية',
                            'paid' => 'مدفوعة',
                            'subscription' => 'اشتراك',
                        ];
                        $typeColors = [
                            'free' => 'success',
                            'paid' => 'warning',
                            'subscription' => 'info',
                        ];
                    @endphp
                    <span class="badge bg-{{ $typeColors[$service->service_type] ?? 'secondary' }}">
                        {{ $typeNames[$service->service_type] ?? $service->service_type }}
                    </span>
                </td>
                <td>
                    @if($service->price)
                        <strong>{{ number_format($service->price, 2) }} ر.س</strong>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    @php
                        $statusNames = [
                            'active' => 'نشطة',
                            'inactive' => 'غير نشطة',
                            'coming_soon' => 'قريباً',
                        ];
                        $statusColors = [
                            'active' => 'success',
                            'inactive' => 'secondary',
                            'coming_soon' => 'info',
                        ];
                    @endphp
                    <span class="badge bg-{{ $statusColors[$service->status] ?? 'secondary' }}">
                        {{ $statusNames[$service->status] ?? $service->status }}
                    </span>
                </td>
                <td>{{ $service->requests_count }}</td>
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        <a href="{{ route('services.show', $service) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> عرض
                        </a>
                        <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> تعديل
                        </a>
                        <form action="{{ route('services.toggle-featured', $service) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $service->is_featured ? 'btn-warning' : 'btn-outline-warning' }}" title="{{ $service->is_featured ? 'إلغاء التمييز' : 'تمييز' }}">
                                <i class="bi bi-star{{ $service->is_featured ? '-fill' : '' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذه الخدمة؟');">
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

