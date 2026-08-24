@extends('layouts.app')

@section('title', 'تفاصيل المنتج الزراعي')

@section('content')
<div class="container py-4">
    <a href="{{ url('/products') }}" class="btn btn-sm btn-outline-secondary mb-3">
        <i class="fa-solid fa-arrow-right me-1"></i> العودة لسوق المنتجات
    </a>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="bg-white p-3 rounded-4 border shadow-sm mb-4">
                <img id="pd-img" src="" class="rounded-3 w-100" style="max-height: 380px; object-fit: cover;" alt="Product">
            </div>
            <div class="bg-white p-3 rounded-4 border shadow-sm">
                <h6 class="fw-bold mb-2"><i class="fa-solid fa-location-dot text-danger me-1"></i> موقع المزرعة / المخزن:</h6>
                <div id="pd-mini-map" style="height: 200px; border-radius: 12px;" class="border"></div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="bg-white p-4 rounded-4 border shadow-sm">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <span id="pd-category" class="badge bg-success-subtle text-success mb-1 fs-6">محصول</span>
                        <h2 id="pd-title" class="fw-bold text-dark mb-1">-</h2>
                    </div>
                    <span id="pd-quality" class="quality-badge quality-export position-static">-</span>
                </div>

                <div class="text-muted d-flex align-items-center gap-3 mb-3 pb-3 border-bottom flex-wrap">
                    <span><i class="fa-regular fa-building text-primary me-1"></i> <strong id="pd-company">-</strong></span>
                    <span><i class="fa-solid fa-location-dot text-danger me-1"></i> <span id="pd-location">-</span></span>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border">
                            <div class="text-muted small">السعر الحالي المعروض:</div>
                            <div id="pd-price" class="fs-3 fw-bold text-success">-</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border">
                            <div class="text-muted small">السعر الاسترشادي لوزارة الزراعة:</div>
                            <div id="pd-ref-price" class="fs-4 fw-bold text-dark">-</div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold">وصف المحصول والمواصفات:</h6>
                    <p id="pd-description" class="text-muted">-</p>
                </div>

                <div class="p-3 rounded-3 border bg-light mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <div class="fw-bold"><i class="fa-solid fa-stamp text-warning me-1"></i> شهادة الجودة: <span id="pd-cert-num">-</span></div>
                        <small class="text-muted"><span id="pd-cert-type">-</span> | الحالة: <span id="pd-cert-status" class="text-success fw-bold">-</span></small>
                    </div>
                    <span class="badge bg-success"><i class="fa-solid fa-shield-check me-1"></i> موثق بالوزارة</span>
                </div>

                <button class="btn btn-agri-primary btn-lg w-100" onclick="window.agriApp.openQuoteModal({{ $id ?? 1 }})">
                    <i class="fa-solid fa-file-invoice-dollar me-1"></i> طلب عرض سعر فوري
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
