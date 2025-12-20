@extends('layouts.app')

@section('title', 'إدارة المستخدمين')
@section('page-title', 'إدارة المستخدمين')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-people me-2"></i>
            قائمة المستخدمين
        </h5>
        @can('all')
        <a href="{{ route('users.create') }}" class="btn btn-light">
            <i class="bi bi-person-plus me-1"></i>
            إضافة مستخدم جديد
        </a>
        @endcan
    </div>
    <div class="card-body">
        @if($users->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>رقم الهاتف</th>
                        <th>الصلاحية</th>
                        <th>الحالة</th>
                        <th>تاريخ الإنشاء</th>
                        @can('all')
                        <th>الإجراءات</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr class="{{ !$user->stats ? 'table-secondary' : '' }}">
                        <td>{{ $user->id }}</td>
                        <td>
                            <i class="bi bi-person-circle me-2"></i>
                            {{ $user->name }}
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td>
                            @if($user->role)
                                @if($user->role->permissions === 'all')
                                    <span class="badge bg-danger">
                                        <i class="bi bi-shield-check me-1"></i>{{ $user->role->name }}
                                    </span>
                                @elseif($user->role->permissions === 'insert')
                                    <span class="badge bg-info">
                                        <i class="bi bi-person me-1"></i>{{ $user->role->name }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-eye me-1"></i>{{ $user->role->name }}
                                    </span>
                                @endif
                            @else
                                <span class="badge bg-secondary">-</span>
                            @endif
                        </td>
                        <td>
                            @if($user->stats)
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>نشط
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="bi bi-x-circle me-1"></i>غير نشط
                                </span>
                            @endif
                        </td>
                        <td>{{ $user->created_at->format('Y-m-d') }}</td>
                        @can('all')
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('users.toggle-active', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" 
                                            class="btn btn-sm {{ $user->stats ? 'btn-secondary' : 'btn-success' }}"
                                            title="{{ $user->stats ? 'إلغاء التفعيل' : 'تفعيل' }}"
                                            onclick="return confirm('{{ $user->stats ? 'هل تريد إلغاء تفعيل هذا المستخدم؟' : 'هل تريد تفعيل هذا المستخدم؟' }}');">
                                        <i class="bi bi-{{ $user->stats ? 'toggle-on' : 'toggle-off' }}"></i>
                                        {{ $user->stats ? 'إلغاء التفعيل' : 'تفعيل' }}
                                    </button>
                                </form>
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> حذف
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                        @endcan
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $users->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">لا يوجد مستخدمين بعد</p>
            @can('all')
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus me-1"></i>
                إضافة أول مستخدم
            </a>
            @endcan
        </div>
        @endif
    </div>
</div>
@endsection
