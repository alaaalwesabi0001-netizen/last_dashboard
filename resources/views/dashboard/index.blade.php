@extends('layouts.app')

@section('title', 'لوحة التحكم')
@section('page-title', 'لوحة التحكم')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-white" style="background: linear-gradient(45deg, #185974 20%, #27AEB9 80%, #706F6F 100%);">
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
        <div class="card text-white" style="background: linear-gradient(135deg, #185974 20%, #27AEB9 80%, #706F6F 100%);">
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
        <div class="card text-white" style="background: linear-gradient(to bottom,  #185974 20%, #27AEB9 80%, #706F6F 100%);">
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
        <div class="card text-white" style="background: linear-gradient(135deg, #185974 0%, #185980 100%);">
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
        <div class="card text-white" style="background: linear-gradient(145deg,  #185974 20%, #27AEB9 80%, #706F6F 100%);">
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
        <div class="card text-white" style="background: linear-gradient(135deg, #a8edea 0%, #185974 100%);">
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
        <div class="card text-white" style="background: linear-gradient(135deg, #185974 0%, #27AEB9 100%);">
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
                    <i class="bi bi-geo-alt me-2"></i>
                    خارطة المشاريع في الجمهورية اليمنية
                </h5>
            </div>
            <div class="card-body">
                <div id="yemen-map" style="height: 600px; width: 100%; border-radius: 8px;"></div>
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
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #yemen-map {
        z-index: 1;
    }
</style>
<script>
    // بيانات المشاريع من Laravel
    const projects = @json($projects);
    
    // إنشاء الخارطة
    const map = L.map('yemen-map').setView([15.5, 44.2], 6);
    
    // إضافة طبقة الخارطة
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 18,
    }).addTo(map);
    
    // إضافة المشاريع كعلامات على الخارطة
    projects.forEach(function(project) {
        const marker = L.marker([project.latitude, project.longitude]).addTo(map);
        
        // إنشاء popup للمشروع
        const popupContent = `
            <div style="min-width: 200px;">
                <h6 style="margin-bottom: 10px; color: #0d679f;"><strong>${project.name}</strong></h6>
                <p style="margin: 5px 0; font-size: 12px;"><strong>المحافظة:</strong> ${project.governorate}</p>
                <p style="margin: 5px 0; font-size: 12px;"><strong>الموقع:</strong> ${project.location || 'غير محدد'}</p>
                <p style="margin: 5px 0; font-size: 12px;"><strong>الفئة:</strong> ${project.category}</p>
                <p style="margin: 5px 0; font-size: 12px;"><strong>الحالة:</strong> ${project.status}</p>
                ${project.sector ? `<p style="margin: 5px 0; font-size: 12px;"><strong>القطاع:</strong> ${project.sector}</p>` : ''}
                ${project.required_capital ? `<p style="margin: 5px 0; font-size: 12px;"><strong>رأس المال:</strong> ${parseFloat(project.required_capital).toLocaleString()} ر.س</p>` : ''}
                <a href="/projects/${project.id}" class="btn btn-sm btn-primary mt-2" style="width: 100%;">عرض التفاصيل</a>
            </div>
        `;
        
        marker.bindPopup(popupContent);
    });
</script>
@endpush
@endsection

