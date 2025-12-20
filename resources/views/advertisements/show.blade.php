@extends('layouts.app')

@section('title', 'تفاصيل الإعلان')
@section('page-title', 'تفاصيل الإعلان')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    تفاصيل الإعلان #{{ $advertisement->id }}
                </h5>
                <div>
                    <a href="{{ route('advertisements.edit', $advertisement) }}" class="btn btn-sm btn-warning">تعديل</a>
                    <a href="{{ route('advertisements.index') }}" class="btn btn-sm btn-secondary">رجوع</a>
                </div>
            </div>
            <div class="card-body">
                <h3>{{ $advertisement->title }}</h3>
                @if($advertisement->image)
                    <img src="{{ asset('storage/' . $advertisement->image) }}" alt="{{ $advertisement->title }}" class="img-fluid mb-3" style="max-height: 400px;">
                @endif
                @if($advertisement->description)
                    <p>{{ $advertisement->description }}</p>
                @endif
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <strong>الموقع:</strong> 
                        @php
                            $positions = ['header' => 'رأس الصفحة', 'sidebar' => 'الشريط الجانبي', 'footer' => 'تذييل الصفحة', 'content' => 'المحتوى', 'popup' => 'نافذة منبثقة'];
                        @endphp
                        {{ $positions[$advertisement->position] ?? $advertisement->position }}<br>
                        <strong>الحالة:</strong> 
                        @php
                            $statusNames = ['draft' => 'مسودة', 'active' => 'نشط', 'expired' => 'منتهي', 'inactive' => 'غير نشط'];
                        @endphp
                        <span class="badge bg-{{ $advertisement->status == 'active' ? 'success' : 'secondary' }}">
                            {{ $statusNames[$advertisement->status] ?? $advertisement->status }}
                        </span><br>
                        <strong>رابط الإعلان:</strong> 
                        @if($advertisement->link_url)
                            <a href="{{ $advertisement->link_url }}" target="_blank">{{ $advertisement->link_url }}</a>
                        @else
                            غير محدد
                        @endif
                    </div>
                    <div class="col-md-6">
                        <strong>تاريخ البدء:</strong> {{ $advertisement->start_date ? $advertisement->start_date->format('Y-m-d H:i') : 'غير محدد' }}<br>
                        <strong>تاريخ الانتهاء:</strong> {{ $advertisement->end_date ? $advertisement->end_date->format('Y-m-d H:i') : 'غير محدد' }}<br>
                        <strong>عدد النقرات:</strong> {{ $advertisement->clicks_count }}<br>
                        <strong>عدد مرات العرض:</strong> {{ $advertisement->impressions_count }}<br>
                        <strong>ترتيب العرض:</strong> {{ $advertisement->display_order }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

