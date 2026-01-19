@extends('layouts.app')

@section('title', 'سجل النشاطات')
@section('page-title', 'سجل النشاطات')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-clock-history me-2"></i>
                سجل نشاطات المستخدمين
            </h5>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <div class="row g-3 mb-4">
            <input type="hidden" id="token_search" value="{{ csrf_token() }}">
            <input type="hidden" id="ajax_search_url" value="{{ route('process-history.ajax-search') }}">
            
            <div class="col-md-3">
                <label class="form-label">البحث</label>
                <input type="text" id="search_by_text" class="form-control" placeholder="البحث في النشاطات...">
            </div>
            
            <div class="col-md-2">
                <label class="form-label">المستخدم</label>
                <select id="user_id_search" class="form-select">
                    <option value="all">الكل</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-2">
                <label class="form-label">نوع العملية</label>
                <select id="process_type_search" class="form-select">
                    <option value="all">الكل</option>
                    @foreach($processTypes as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-2">
                <label class="form-label">من تاريخ</label>
                <input type="date" id="date_from_search" class="form-control">
            </div>
            
            <div class="col-md-2">
                <label class="form-label">إلى تاريخ</label>
                <input type="date" id="date_to_search" class="form-control">
            </div>
            
            <div class="col-md-1">
                <label class="form-label">الحالة</label>
                <select id="status_search" class="form-select">
                    <option value="all">الكل</option>
                    <option value="1">نشط</option>
                    <option value="0">غير نشط</option>
                </select>
            </div>
            
            <div class="col-md-12">
                <a href="{{ route('process-history.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-1"></i>إعادة تعيين
                </a>
            </div>
        </div>

        <div id="ajax_responce_serarchDiv">
            @if($processes->count() > 0)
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
                        @foreach($processes as $process)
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
                {{ $processes->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-clock-history" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">لا توجد نشاطات مسجلة</p>
            </div>
            @endif
        </div>
    </div>
@push('scripts')
<script src="{{ asset('js/process-history.js') }}"></script>
@endpush
</div>
@endsection

