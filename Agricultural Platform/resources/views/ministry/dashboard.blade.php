@extends('layouts.app')

@section('title', 'لوحة تحكم وزارة الزراعة والموارد الطبيعية')

@section('content')
<div class="dashboard-wrapper">
    <aside class="dashboard-sidebar">
        <div class="sidebar-user-card">
            <div class="sidebar-user-avatar"><i class="fa-solid fa-shield-halved"></i></div>
            <div>
                <div class="fw-bold text-white small">مشرف وزارة الزراعة</div>
                <small class="text-success">صلاحيات الإشراف والاعتماد</small>
            </div>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item active"><a href="{{ url('/ministry/dashboard') }}"><i class="fa-solid fa-gauge"></i> نظرة عامة</a></li>
            <li class="sidebar-menu-item"><a href="{{ url('/products') }}"><i class="fa-solid fa-box-archive"></i> سوق المنتجات</a></li>
            <li class="sidebar-menu-item"><a href="{{ url('/map') }}"><i class="fa-solid fa-map"></i> الخريطة الزراعية</a></li>
            <li class="sidebar-menu-item"><a href="{{ url('/prices') }}"><i class="fa-solid fa-chart-pie"></i> مؤشر الأسعار</a></li>
            <li class="sidebar-menu-item"><a href="{{ url('/reports') }}"><i class="fa-solid fa-file-invoice"></i> مركز التقارير</a></li>
        </ul>
    </aside>

    <div class="dashboard-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h3 class="fw-bold m-0">لوحة تحكم وزارة الزراعة والموارد الطبيعية</h3>
                <p class="text-muted small mb-0">متابعة المخزون الوطني، اعتماد المنتجات والشهادات، وضبط الأسعار الاسترشادية</p>
            </div>
            <a href="{{ url('/reports') }}" class="btn btn-agri-primary">
                <i class="fa-solid fa-download me-1"></i> استخراج التقارير الرسمية
            </a>
        </div>

        <!-- Summary KPI Cards -->
        <div class="row g-3 mb-4">
            <div class="col-lg-2 col-md-4 col-6">
                <div class="p-3 bg-white rounded-3 border shadow-sm">
                    <div class="text-muted small">إجمالي الإنتاج</div>
                    <div class="fs-5 fw-bold text-success" id="m-kpi-production">-</div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <div class="p-3 bg-white rounded-3 border shadow-sm">
                    <div class="text-muted small">إجمالي المخزون</div>
                    <div class="fs-5 fw-bold text-primary" id="m-kpi-stock">-</div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <div class="p-3 bg-white rounded-3 border shadow-sm">
                    <div class="text-muted small">الشركات المسجلة</div>
                    <div class="fs-5 fw-bold text-dark" id="m-kpi-companies">-</div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <div class="p-3 bg-white rounded-3 border shadow-sm">
                    <div class="text-muted small">المزارع المسجلة</div>
                    <div class="fs-5 fw-bold text-dark" id="m-kpi-farms">-</div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <div class="p-3 bg-white rounded-3 border shadow-sm">
                    <div class="text-muted small">بانتظار الاعتماد</div>
                    <div class="fs-5 fw-bold text-warning" id="m-kpi-pending">-</div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <div class="p-3 bg-white rounded-3 border shadow-sm">
                    <div class="text-muted small">إنذارات نقص المخزون</div>
                    <div class="fs-5 fw-bold text-danger" id="m-kpi-alerts">-</div>
                </div>
            </div>
        </div>

        <!-- Charts Grid -->
        <div class="row g-4 mb-4">
            <div class="col-lg-7">
                <div class="bg-white p-4 rounded-4 border shadow-sm h-100">
                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-chart-column text-success me-1"></i> توزيع الإنتاج والمخزون حسب الولايات (طن):</h6>
                    <div style="height: 260px;">
                        <canvas id="chart-state-production"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="bg-white p-4 rounded-4 border shadow-sm h-100">
                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-chart-pie text-primary me-1"></i> نسبة المخزون حسب نوع المحصول:</h6>
                    <div style="height: 260px;">
                        <canvas id="chart-category-stock"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approvals Table -->
        <div class="agri-table-card mb-4">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold m-0"><i class="fa-solid fa-clock-rotate-left text-warning me-1"></i> طلبات اعتماد المنتجات المعلقة:</h6>
                <span class="badge bg-warning text-dark">مطلوب قرار المشرف</span>
            </div>
            <div class="table-responsive">
                <table class="table agri-table text-center align-middle">
                    <thead>
                        <tr>
                            <th>المنتج</th>
                            <th>المنشأة</th>
                            <th>التصنيف</th>
                            <th>الكمية المعروضة</th>
                            <th>السعر المقترح</th>
                            <th>حالة الطلب</th>
                            <th>الإجراء</th>
                        </tr>
                    </thead>
                    <tbody id="ministry-pending-table-body">
                        <!-- Injected by JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
