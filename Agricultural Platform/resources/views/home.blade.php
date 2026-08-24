@extends('layouts.app')

@section('title', 'المنصة الوطنية لتتبع وربط المنتجات الزراعية - الرئيسية')

@section('content')
<div class="hero-section">
    <div class="hero-pattern"></div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <div class="hero-badge">
                    <i class="fa-solid fa-shield-halved text-warning"></i>
                    <span>المنصة الرسمية المعتمدة لربط وتتبع المحاصيل الزراعية</span>
                </div>
                <h2 class="hero-title">من الإنتاج إلى السوق... نربط المنتج الزراعي بالمشتري</h2>
                <p class="hero-subtitle mx-auto">
                    منصة وطنية رقمية متكاملة لربط المزارع والشركات بالأسواق والمشترين، تتبع المحاصيل، إدارة المخزون، شهادات الجودة ومؤشرات الأسعار الاسترشادية.
                </p>

                <div class="hero-search-box text-start text-dark" dir="rtl">
                    <div class="search-input-group">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="hero-search-input" placeholder="ابحث عن محصول، سمسم، قمح، صمغ عربي، بصل...">
                    </div>
                    <div class="search-select-group">
                        <select id="hero-state-select">
                            <option value="">جميع الولايات</option>
                            <option value="1">ولاية القضارف</option>
                            <option value="2">ولاية الجزيرة</option>
                            <option value="4">ولاية نهر النيل</option>
                            <option value="5">ولاية كسلا</option>
                            <option value="6">ولاية شمال كردفان</option>
                        </select>
                    </div>
                    <div class="search-select-group">
                        <select id="hero-category-select">
                            <option value="">كافة التصنيفات</option>
                            <option value="1">حبوب وبقوليات</option>
                            <option value="2">محاصيل زيتية ونقدية</option>
                            <option value="3">صمغ وغابات</option>
                            <option value="4">خضروات وبستانيات</option>
                            <option value="5">فواكه وتمور</option>
                        </select>
                    </div>
                    <button class="btn btn-agri-primary px-4 py-2" onclick="window.agriApp.triggerHeroSearch()">
                        <i class="fa-solid fa-arrow-left me-1"></i> ابحث الآن
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container stats-banner-container">
    <div class="row g-3">
        <div class="col-md-4 col-lg col-sm-6">
            <div class="stats-card">
                <div class="stats-icon-wrapper stats-icon-green"><i class="fa-solid fa-tractor"></i></div>
                <div><div class="stats-value" id="stat-farms">86</div><div class="stats-label">مزرعة مسجلة</div></div>
            </div>
        </div>
        <div class="col-md-4 col-lg col-sm-6">
            <div class="stats-card">
                <div class="stats-icon-wrapper stats-icon-blue"><i class="fa-solid fa-building"></i></div>
                <div><div class="stats-value" id="stat-companies">24</div><div class="stats-label">شركة ومنشأة زراعية</div></div>
            </div>
        </div>
        <div class="col-md-4 col-lg col-sm-6">
            <div class="stats-card">
                <div class="stats-icon-wrapper stats-icon-amber"><i class="fa-solid fa-wheat-awn"></i></div>
                <div><div class="stats-value" id="stat-products">45</div><div class="stats-label">منتج زراعي معتمد</div></div>
            </div>
        </div>
        <div class="col-md-6 col-lg col-sm-6">
            <div class="stats-card">
                <div class="stats-icon-wrapper stats-icon-emerald"><i class="fa-solid fa-boxes-stacked"></i></div>
                <div><div class="stats-value" id="stat-stock">14,300</div><div class="stats-label">إجمالي المخزون (طن)</div></div>
            </div>
        </div>
        <div class="col-md-6 col-lg col-sm-12">
            <div class="stats-card">
                <div class="stats-icon-wrapper stats-icon-purple"><i class="fa-solid fa-map"></i></div>
                <div><div class="stats-value" id="stat-states">7</div><div class="stats-label">ولايات مشاركة</div></div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <span class="badge bg-success-subtle text-success mb-1">أبرز المحاصيل</span>
            <h3 class="fw-bold m-0">المنتجات الزراعية المعتمدة للتداول والتصدير</h3>
        </div>
        <a href="{{ url('/products') }}" class="btn btn-agri-outline">استعراض كافة المنتجات <i class="fa-solid fa-arrow-left ms-1"></i></a>
    </div>

    <div class="row" id="featured-products-grid">
        <!-- Injected by JS -->
    </div>
</div>
@endsection
