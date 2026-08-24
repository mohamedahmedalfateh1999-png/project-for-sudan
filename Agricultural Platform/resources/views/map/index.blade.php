@extends('layouts.app')

@section('title', 'الخريطة الزراعية التفاعلية وسلاسل الإمداد')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold m-0"><i class="fa-solid fa-map-location-dot text-success me-2"></i> الخريطة الزراعية وسلاسل الإمداد</h3>
            <p class="text-muted small mb-0">عرض جغرافي تفاعلي للمزارع، الصوامع، المستودعات ومواقع توفر المحاصيل عبر الولايات</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success p-2"><i class="fa-solid fa-tractor me-1"></i> مزارع إنتاجية</span>
            <span class="badge bg-primary p-2"><i class="fa-solid fa-warehouse me-1"></i> مستودعات وصوامع</span>
        </div>
    </div>

    <div class="map-container-box">
        <div id="national-agri-map"></div>
    </div>
</div>
@endsection
