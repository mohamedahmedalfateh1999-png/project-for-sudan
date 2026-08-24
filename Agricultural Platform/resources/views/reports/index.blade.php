@extends('layouts.app')

@section('title', 'مركز التقارير الزراعية الرسمية')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold m-0"><i class="fa-solid fa-file-invoice text-success me-2"></i> مركز التقارير والإحصائيات الرسمية</h3>
            <p class="text-muted small mb-0">توليد وتصدير التقارير بصيغ Excel/CSV وطباعة مستندات PDF المعتمدة</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-success" onclick="window.agriApp.exportReportExcel()">
                <i class="fa-solid fa-file-excel me-1"></i> تصدير Excel / CSV
            </button>
            <button class="btn btn-agri-primary" onclick="window.agriApp.exportReportPDF()">
                <i class="fa-solid fa-print me-1"></i> تصدير / طباعة PDF
            </button>
        </div>
    </div>

    <!-- Report Type Selector Tabs -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <button class="btn btn-agri-primary report-type-btn" data-report="inventory" onclick="window.agriApp.loadReportsPage('inventory')">
            <i class="fa-solid fa-boxes-stacked me-1"></i> تقرير المخزون الوطني
        </button>
        <button class="btn btn-outline-secondary report-type-btn" data-report="production" onclick="window.agriApp.loadReportsPage('production')">
            <i class="fa-solid fa-tractor me-1"></i> تقرير سجلات الإنتاج
        </button>
        <button class="btn btn-outline-secondary report-type-btn" data-report="prices" onclick="window.agriApp.loadReportsPage('prices')">
            <i class="fa-solid fa-chart-line me-1"></i> تقرير مؤشرات الأسعار
        </button>
        <button class="btn btn-outline-secondary report-type-btn" data-report="quality" onclick="window.agriApp.loadReportsPage('quality')">
            <i class="fa-solid fa-certificate me-1"></i> تقرير شهادات الجودة
        </button>
        <button class="btn btn-outline-secondary report-type-btn" data-report="companies" onclick="window.agriApp.loadReportsPage('companies')">
            <i class="fa-solid fa-building me-1"></i> دليل الشركات والمزارع
        </button>
    </div>

    <!-- Printable Report Sheet -->
    <div class="bg-white p-4 rounded-4 border shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
            <div>
                <h5 class="fw-bold m-0" id="report-title-display">تقرير المخزون الزراعي الوطني</h5>
                <small class="text-muted">المنصة الوطنية لتتبع وربط المنتجات الزراعية</small>
            </div>
            <div class="text-muted small">
                تاريخ الإصدار: <strong id="report-date-display">-</strong>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle" id="main-report-table">
                <thead class="table-light" id="report-table-head">
                    <!-- Injected by JS -->
                </thead>
                <tbody id="report-table-body">
                    <!-- Injected by JS -->
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
