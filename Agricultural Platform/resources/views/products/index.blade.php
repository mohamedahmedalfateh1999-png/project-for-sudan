@extends('layouts.app')

@section('title', 'سوق المنتجات الزراعية المعتمدة')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold m-0"><i class="fa-solid fa-store text-success me-2"></i> سوق المنتجات الزراعية</h3>
            <p class="text-muted small mb-0">استعراض وشراء المحاصيل المعتمدة مباشرة من الشركات والمزارع المسجلة</p>
        </div>
        <span id="products-count-badge" class="badge bg-success px-3 py-2 fs-6">جاري التحميل...</span>
    </div>

    <div class="row g-4">
        <div class="col-lg-3">
            <div class="filter-panel-card sticky-top" style="top: 85px;">
                <div class="filter-heading">
                    <span><i class="fa-solid fa-filter me-1 text-success"></i> تصفية المنتجات</span>
                    <button class="btn btn-link btn-sm text-decoration-none p-0 text-muted" onclick="window.agriApp.resetFilters()">إلغاء الكل</button>
                </div>
                <div class="filter-group">
                    <label>بحث:</label>
                    <input type="text" id="market-search-input" class="form-control form-control-sm" placeholder="اسم المحصول، الشركة..." oninput="window.agriApp.activeFilters.search = this.value; window.agriApp.applyMarketFilters();">
                </div>
                <div class="filter-group">
                    <label>الولاية:</label>
                    <select id="filter-state" class="form-select form-select-sm" onchange="window.agriApp.activeFilters.state_id = this.value; window.agriApp.applyMarketFilters();">
                        <option value="">جميع الولايات</option>
                        <option value="1">ولاية القضارف</option>
                        <option value="2">ولاية الجزيرة</option>
                        <option value="4">ولاية نهر النيل</option>
                        <option value="5">ولاية كسلا</option>
                        <option value="6">ولاية شمال كردفان</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>تصنيف المحصول:</label>
                    <select id="filter-category" class="form-select form-select-sm" onchange="window.agriApp.activeFilters.category_id = this.value; window.agriApp.applyMarketFilters();">
                        <option value="">كافة التصنيفات</option>
                        <option value="1">حبوب وبقوليات</option>
                        <option value="2">محاصيل زيتية ونقدية</option>
                        <option value="3">صمغ وغابات</option>
                        <option value="4">خضروات وبستانيات</option>
                        <option value="5">فواكه وتمور</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>درجة الجودة:</label>
                    <select id="filter-quality" class="form-select form-select-sm" onchange="window.agriApp.activeFilters.quality = this.value; window.agriApp.applyMarketFilters();">
                        <option value="">جميع الدرجات</option>
                        <option value="صادر">صادر (Export Grade)</option>
                        <option value="درجة أولى">درجة أولى (Grade A)</option>
                        <option value="استهلاك محلي">استهلاك محلي</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="row" id="products-market-grid">
                <!-- Injected dynamically via API & Fetch -->
            </div>
        </div>
    </div>
</div>
@endsection
