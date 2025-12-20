@extends('layouts.app')

@section('title', 'لوحة التحكم')
@section('page-title', 'لوحة التحكم')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">إجمالي المستخدمين</h6>
                        <h2 class="mb-0">{{ \App\Models\User::count() }}</h2>
                    </div>
                    <div>
                        <i class="bi bi-people" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">المستخدمون النشطون</h6>
                        <h2 class="mb-0">{{ \App\Models\User::whereNotNull('email_verified_at')->count() }}</h2>
                    </div>
                    <div>
                        <i class="bi bi-person-check" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">إجمالي المشاريع</h6>
                        <h2 class="mb-0">{{ \App\Models\Project::count() }}</h2>
                    </div>
                    <div>
                        <i class="bi bi-briefcase" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">إجمالي الطلبات</h6>
                        <h2 class="mb-0">{{ \App\Models\Request::count() }}</h2>
                    </div>
                    <div>
                        <i class="bi bi-inbox" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">قيد المراجعة</h6>
                        <h2 class="mb-0">{{ \App\Models\Request::whereHas('status', function($q) { $q->where('status_name', 'قيد المراجعة'); })->count() }}</h2>
                    </div>
                    <div>
                        <i class="bi bi-clock-history" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">موافق عليه</h6>
                        <h2 class="mb-0">{{ \App\Models\Request::whereHas('status', function($q) { $q->where('status_name', 'موافق عليه'); })->count() }}</h2>
                    </div>
                    <div>
                        <i class="bi bi-check-circle" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">مرفوض</h6>
                        <h2 class="mb-0">{{ \App\Models\Request::whereHas('status', function($q) { $q->where('status_name', 'تعذر اعتماد الطلب'); })->count() }}</h2>
                    </div>
                    <div>
                        <i class="bi bi-x-circle" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">مكتمل</h6>
                        <h2 class="mb-0">{{ \App\Models\Request::whereHas('status', function($q) { $q->where('status_name', 'مكتمل'); })->count() }}</h2>
                    </div>
                    <div>
                        <i class="bi bi-check2-all" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-speedometer2 me-2"></i>
                    مرحباً بك في لوحة التحكم
                </h5>
            </div>
            <div class="card-body">
                <p class="lead">مرحباً بك، <strong>{{ auth()->user()->name }}</strong>!</p>
                <p>يمكنك من خلال هذه اللوحة إدارة المستخدمين والتحكم في النظام.</p>
                <hr>
                <h6>الإجراءات السريعة:</h6>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('users.index') }}" class="btn btn-primary">
                        <i class="bi bi-people me-1"></i> عرض المستخدمين
                    </a>
                    <a href="{{ route('users.create') }}" class="btn btn-success">
                        <i class="bi bi-person-plus me-1"></i> إضافة مستخدم جديد
                    </a>
                    <a href="{{ route('requests.index') }}" class="btn btn-info">
                        <i class="bi bi-inbox me-1"></i> عرض الطلبات
                    </a>
                    <a href="{{ route('requests.create') }}" class="btn btn-warning">
                        <i class="bi bi-plus-circle me-1"></i> إضافة طلب جديد
                    </a>
                    <a href="{{ route('projects.index') }}" class="btn btn-primary">
                        <i class="bi bi-briefcase me-1"></i> عرض المشاريع
                    </a>
                    <a href="{{ route('projects.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i> إضافة مشروع جديد
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

