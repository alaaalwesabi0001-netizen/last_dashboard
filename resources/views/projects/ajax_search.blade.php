@if (@isset($data) && !@empty($data) && count($data)>0)
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم المشروع</th>
                <th>المحافظة</th>
                <th>صاحب المشروع</th>
                <th>الفئة</th>
                <th>الحالة</th>
                <th>رأس المال</th>
                <th>التقدم</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $project)
            <tr class="{{ !$project->is_active ? 'table-secondary' : '' }}">
                <td>
                    @if($project->is_featured)
                        <i class="bi bi-star-fill text-warning" title="مشروع مميز"></i>
                    @endif
                    {{ $project->id }}
                </td>
                <td>
                    <strong>{{ $project->name }}</strong>
                    @if($project->sector)
                        <br><small class="text-muted">{{ $project->sector }}</small>
                    @endif
                </td>
                <td>
                    @if($project->governorate)
                        <span class="badge bg-primary">{{ $project->governorate->name }}</span>
                        @if($project->location)
                            <br><small class="text-muted">{{ $project->location }}</small>
                        @endif
                    @else
                        <span class="text-muted">غير محدد</span>
                    @endif
                </td>
                <td>
                    @if($project->owner)
                        <i class="bi bi-person-circle me-2"></i>
                        {{ $project->owner->name }}
                    @else
                        <span class="text-muted">غير محدد</span>
                    @endif
                </td>
                <td>
                    @if($project->category)
                        <span class="badge bg-info">{{ $project->category->name }}</span>
                    @else
                        <span class="text-muted">غير محدد</span>
                    @endif
                </td>
                <td>
                    @if($project->status)
                        <span class="badge bg-{{ $project->status->color ?? 'secondary' }}">
                            {{ $project->status->name }}
                        </span>
                    @else
                        <span class="badge bg-secondary">غير محدد</span>
                    @endif
                </td>
                <td>
                    @if($project->required_capital)
                        <strong>{{ number_format($project->required_capital, 2) }} ر.س</strong>
                        <br>
                        <small class="text-muted">
                            متاح: {{ number_format($project->available_capital ?? 0, 2) }} ر.س
                        </small>
                    @else
                        <span class="text-muted">غير محدد</span>
                    @endif
                </td>
                <td>
                    @if($project->required_capital && $project->required_capital > 0)
                        @php
                            $percentage = round((($project->available_capital ?? 0) / $project->required_capital) * 100, 1);
                        @endphp
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar {{ $percentage >= 100 ? 'bg-success' : ($percentage >= 50 ? 'bg-info' : 'bg-warning') }}" 
                                 role="progressbar" 
                                 style="width: {{ min($percentage, 100) }}%">
                                {{ $percentage }}%
                            </div>
                        </div>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> عرض
                        </a>
                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> تعديل
                        </a>
                        <form action="{{ route('projects.toggle-active', $project) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-sm {{ $project->is_active ? 'btn-secondary' : 'btn-success' }}"
                                    title="{{ $project->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
                                <i class="bi bi-{{ $project->is_active ? 'toggle-on' : 'toggle-off' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('projects.toggle-featured', $project) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-sm {{ $project->is_featured ? 'btn-warning' : 'btn-outline-warning' }}"
                                    title="{{ $project->is_featured ? 'إلغاء التمييز' : 'تمييز' }}">
                                <i class="bi bi-star{{ $project->is_featured ? '-fill' : '' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا المشروع؟');">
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

