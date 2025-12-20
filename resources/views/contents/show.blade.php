@extends('layouts.app')

@section('title', 'عرض المحتوى')
@section('page-title', 'عرض المحتوى')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-file-text me-2"></i>
                عرض المحتوى
            </h5>
            <div>
                <a href="{{ route('contents.edit', $content) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>تعديل
                </a>
                <a href="{{ route('contents.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>رجوع
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <h6 class="text-primary mb-3"><i class="bi bi-info-circle me-1"></i>معلومات أساسية</h6>
        <div class="row mb-4">
            <div class="col-md-6">
                <strong>الصفحة:</strong>
                @if($content->page)
                    <span class="badge bg-primary">{{ $content->page->page_name }}</span>
                @else
                    <span class="text-muted">-</span>
                @endif
            </div>
            <div class="col-md-6">
                <strong>الحالة:</strong>
                <span class="badge bg-{{ $content->stats ? 'success' : 'secondary' }}">
                    {{ $content->stats ? 'نشط' : 'غير نشط' }}
                </span>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <strong>Slug (عربي):</strong> {{ $content->slug ?? '-' }}
            </div>
            <div class="col-md-6">
                <strong>Slug (إنجليزي):</strong> {{ $content->slug_en ?? '-' }}
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <strong>تاريخ الإنشاء:</strong> {{ $content->created_at->format('Y-m-d H:i') }}
            </div>
            <div class="col-md-6">
                <strong>آخر تحديث:</strong> {{ $content->updated_at->format('Y-m-d H:i') }}
            </div>
        </div>

        @if($content->contentInfos->count() > 0)
            <hr class="my-4">
            <h6 class="text-primary mb-3"><i class="bi bi-file-text me-1"></i>معلومات المحتوى</h6>
            @foreach($content->contentInfos as $contentInfo)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>نوع المحتوى:</strong>
                                @if($contentInfo->contentType)
                                    <span class="badge bg-info">{{ $contentInfo->contentType->type }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <strong>الحالة:</strong>
                                <span class="badge bg-{{ $contentInfo->stats ? 'success' : 'secondary' }}">
                                    {{ $contentInfo->stats ? 'نشط' : 'غير نشط' }}
                                </span>
                            </div>
                        </div>
                        @if($contentInfo->content)
                            <div class="mb-3">
                                <strong>المحتوى (عربي):</strong>
                                <div class="mt-2 p-3 bg-light rounded">
                                    {!! nl2br(e($contentInfo->content)) !!}
                                </div>
                            </div>
                        @endif
                        @if($contentInfo->content_en)
                            <div class="mb-3">
                                <strong>المحتوى (إنجليزي):</strong>
                                <div class="mt-2 p-3 bg-light rounded">
                                    {!! nl2br(e($contentInfo->content_en)) !!}
                                </div>
                            </div>
                        @endif

                        @if($contentInfo->file_path)
                            <div class="mb-3">
                                <strong>الملف المرفق:</strong>
                                <div class="mt-2">
                                    @if($contentInfo->file_type == 'image')
                                        <div class="text-center">
                                            <img src="{{ asset('storage/' . $contentInfo->file_path) }}" 
                                                 alt="{{ $contentInfo->file_name ?? 'صورة' }}" 
                                                 class="img-fluid rounded shadow-sm" 
                                                 style="max-width: 100%; max-height: 600px; object-fit: contain;">
                                        </div>
                                    @elseif($contentInfo->file_type == 'video')
                                        <div class="text-center">
                                            <video controls class="w-100 rounded shadow-sm" style="max-height: 600px;">
                                                <source src="{{ asset('storage/' . $contentInfo->file_path) }}" type="video/mp4">
                                                <source src="{{ asset('storage/' . $contentInfo->file_path) }}" type="video/webm">
                                                <source src="{{ asset('storage/' . $contentInfo->file_path) }}" type="video/ogg">
                                                متصفحك لا يدعم تشغيل الفيديو.
                                            </video>
                                        </div>
                                    @elseif($contentInfo->file_type == 'audio')
                                        <div class="p-3 bg-light rounded">
                                            <audio controls class="w-100">
                                                <source src="{{ asset('storage/' . $contentInfo->file_path) }}" type="audio/mpeg">
                                                <source src="{{ asset('storage/' . $contentInfo->file_path) }}" type="audio/wav">
                                                <source src="{{ asset('storage/' . $contentInfo->file_path) }}" type="audio/ogg">
                                                متصفحك لا يدعم تشغيل الصوت.
                                            </audio>
                                        </div>
                                    @else
                                        <div class="alert alert-info d-flex align-items-center">
                                            <i class="bi bi-file-earmark-pdf me-2" style="font-size: 2rem;"></i>
                                            <div class="flex-grow-1">
                                                <strong>ملف:</strong> {{ $contentInfo->file_name ?? 'ملف' }}
                                                <br>
                                                <a href="{{ asset('storage/' . $contentInfo->file_path) }}" download class="btn btn-sm btn-info mt-2">
                                                    <i class="bi bi-download"></i> تحميل الملف
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if($contentInfo->contentDetails->count() > 0)
                            <hr class="my-3">
                            <h6 class="text-secondary mb-3"><i class="bi bi-link-45deg me-1"></i>تفاصيل إضافية</h6>
                            @foreach($contentInfo->contentDetails as $detail)
                                <div class="mb-3">
                                    @if($detail->URL)
                                        <div class="mb-2">
                                            <strong>رابط URL:</strong>
                                            <a href="{{ $detail->URL }}" target="_blank" class="ms-2">{{ $detail->URL }}</a>
                                        </div>
                                    @endif
                                    @if($detail->additional_info)
                                        <div class="mb-2">
                                            <strong>معلومات إضافية (عربي):</strong>
                                            <div class="mt-1 p-2 bg-light rounded">
                                                {!! nl2br(e($detail->additional_info)) !!}
                                            </div>
                                        </div>
                                    @endif
                                    @if($detail->additional_info_en)
                                        <div class="mb-2">
                                            <strong>معلومات إضافية (إنجليزي):</strong>
                                            <div class="mt-1 p-2 bg-light rounded">
                                                {!! nl2br(e($detail->additional_info_en)) !!}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection

