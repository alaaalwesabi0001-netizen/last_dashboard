@if($data->count() > 0)
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>المستخدم</th>
                <th>نوع العملية</th>
                <th>الوصف</th>
                <th>التاريخ والوقت</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $process)
            <tr class="{{ !$process->stats ? 'table-secondary' : '' }}">
                <td>{{ $process->id }}</td>
                <td>
                    @if($process->user)
                        <div class="d-flex align-items-center">
                            <i class="bi bi-person-circle me-2"></i>
                            <strong>{{ $process->user->name }}</strong>
                        </div>
                        <small class="text-muted">{{ $process->user->email }}</small>
                    @else
                        <span class="text-muted">مستخدم محذوف</span>
                    @endif
                </td>
                <td>
                    <span class="badge bg-{{ $process->process_type_badge }}">
                        {{ $process->process_type_arabic }}
                    </span>
                </td>
                <td>
                    <div class="text-truncate" style="max-width: 300px;" title="{{ $process->process }}">
                        {{ $process->process }}
                    </div>
                </td>
                <td>
                    <div>
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ $process->created_at->format('Y-m-d') }}
                    </div>
                    <small class="text-muted">
                        <i class="bi bi-clock me-1"></i>
                        {{ $process->created_at->format('H:i:s') }}
                    </small>
                </td>
                <td>
                    <span class="badge bg-{{ $process->stats ? 'success' : 'secondary' }}">
                        {{ $process->stats ? 'نشط' : 'غير نشط' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('process-history.show', $process) }}" class="btn btn-sm btn-info">
                        <i class="bi bi-eye"></i> عرض
                    </a>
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
    <i class="bi bi-clock-history" style="font-size: 3rem; color: #ccc;"></i>
    <p class="text-muted mt-3">لا توجد نتائج</p>
</div>
@endif

