@extends('layouts.app')

@section('title', 'لوحة إدارة المنشأة الزراعية والمخزون')

@section('content')
<div class="dashboard-wrapper">
    <aside class="dashboard-sidebar">
        <div class="sidebar-user-card">
            <div class="sidebar-user-avatar"><i class="fa-solid fa-building-wheat"></i></div>
            <div>
                <div class="fw-bold text-white small">شركة الرواد الزراعية</div>
                <small class="text-success">منشأة زراعية معتمدة</small>
            </div>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item active"><a href="{{ url('/company/dashboard') }}"><i class="fa-solid fa-boxes-stacked"></i> منتجاتي ومخزوني</a></li>
            <li class="sidebar-menu-item"><a href="#" onclick="window.agriApp.openAddProductModal()"><i class="fa-solid fa-plus-circle text-warning"></i> إضافة منتج جديد</a></li>
            <li class="sidebar-menu-item"><a href="{{ url('/products') }}"><i class="fa-solid fa-store"></i> تصفح السوق العام</a></li>
            <li class="sidebar-menu-item"><a href="{{ url('/reports') }}"><i class="fa-solid fa-file-invoice"></i> تقارير المنشأة</a></li>
        </ul>
    </aside>

    <div class="dashboard-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h3 class="fw-bold m-0">لوحة إدارة المنتجات والمخزون وطلبات الأسعار</h3>
                <p class="text-muted small mb-0">إدارة المحاصيل المعروضة، تحديث الكميات والأسعار، واستقبال طلبات عروض الأسعار</p>
            </div>
            <button class="btn btn-agri-primary" onclick="window.agriApp.openAddProductModal()">
                <i class="fa-solid fa-plus me-1"></i> إضافة منتج زراعي جديد
            </button>
        </div>

        <div class="agri-table-card mb-4">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold m-0"><i class="fa-solid fa-wheat-awn text-success me-1"></i> قائمة المنتجات والمخزون المسجل:</h6>
                <span class="badge bg-primary">مباشر</span>
            </div>
            <div class="table-responsive">
                <table class="table agri-table text-center align-middle">
                    <thead>
                        <tr>
                            <th>المنتج</th>
                            <th>درجة الجودة</th>
                            <th>المخزون المتوفر</th>
                            <th>السعر الحالي</th>
                            <th>حالة الاعتماد</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="company-products-table-body">
                        <!-- Injected by JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <div class="agri-table-card">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold m-0"><i class="fa-solid fa-envelope-open-text text-primary me-1"></i> طلبات عروض الأسعار الواردة من المشترين:</h6>
                <span class="badge bg-success">فرص تجارية</span>
            </div>
            <div class="table-responsive">
                <table class="table agri-table text-center align-middle">
                    <thead>
                        <tr>
                            <th>المحصول المطلوب</th>
                            <th>اسم المشتري</th>
                            <th>الكمية المطلوبة</th>
                            <th>موقع التسليم</th>
                            <th>الحالة</th>
                            <th>الإجراء</th>
                        </tr>
                    </thead>
                    <tbody id="company-rfqs-table-body">
                        <!-- Injected by JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
