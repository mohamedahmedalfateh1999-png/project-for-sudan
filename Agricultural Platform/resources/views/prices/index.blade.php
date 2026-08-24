@extends('layouts.app')

@section('title', 'مؤشر الأسعار الزراعية الوطنية')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold m-0"><i class="fa-solid fa-chart-line text-success me-2"></i> مؤشر الأسعار الزراعية الوطنية</h3>
            <p class="text-muted small mb-0">متابعة دقيقة لمتوسطات الأسعار والأسعار الاسترشادية المعتمدة والتغيرات اليومية</p>
        </div>
        <span class="badge bg-dark p-2"><i class="fa-solid fa-clock-rotate-left me-1"></i> تحديث لحظي</span>
    </div>

    <!-- Price Trends Chart -->
    <div class="bg-white p-4 rounded-4 border shadow-sm mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="fw-bold m-0">حركة تغير أسعار المحاصيل الرئيسية (آخر 6 أشهر):</h5>
            <div class="btn-group btn-group-sm" dir="ltr">
                <button class="btn btn-outline-success active" onclick="window.agriApp.filterPriceChart('all')">الكل</button>
                <button class="btn btn-outline-success" onclick="window.agriApp.filterPriceChart('sesame')">السمسم</button>
                <button class="btn btn-outline-success" onclick="window.agriApp.filterPriceChart('gum')">الصمغ</button>
                <button class="btn btn-outline-success" onclick="window.agriApp.filterPriceChart('wheat')">القمح</button>
                <button class="btn btn-outline-success" onclick="window.agriApp.filterPriceChart('peanuts')">الفول</button>
            </div>
        </div>
        <div style="height: 320px;">
            <canvas id="chart-price-trends"></canvas>
        </div>
    </div>

    <!-- Prices Table -->
    <div class="agri-table-card">
        <div class="table-responsive">
            <table class="table agri-table text-center align-middle">
                <thead>
                    <tr>
                        <th>اسم المحصول</th>
                        <th>متوسط السعر</th>
                        <th>أقل سعر</th>
                        <th>أعلى سعر</th>
                        <th>السعر الاسترشادي</th>
                        <th>نسبة التغير</th>
                        <th>حالة السوق</th>
                        <th>تاريخ التحديث</th>
                    </tr>
                </thead>
                <tbody id="price-index-table-body">
                    <!-- Injected by JS -->
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
