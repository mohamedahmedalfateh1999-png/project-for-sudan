<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'المنصة الوطنية لتتبع وربط المنتجات الزراعية')</title>
    
    <!-- Bootstrap 5 RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Leaflet.js CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    
    <!-- Platform CSS -->
    <link rel="stylesheet" href="{{ asset('css/platform.css') }}">
    @stack('styles')
</head>
<body>

    <div id="toast-container" class="position-fixed bottom-0 end-0 p-3" style="z-index: 2000;"></div>

    <!-- Top Government Bar -->
    <div class="top-gov-bar">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
                <span><i class="fa-solid fa-landmark-flag me-1"></i> وزارة الزراعة والموارد الطبيعية</span>
                <span class="d-none d-md-inline">|</span>
                <span class="d-none d-md-inline"><i class="fa-regular fa-calendar-check me-1"></i> المنصة الوطنية لتتبع سلاسل الإمداد الزراعي</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button class="role-switcher-badge dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-user-shield me-1"></i> <span id="role-switcher-btn">مشرف وزارة الزراعة</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow" dir="rtl">
                        <li><a class="dropdown-item" href="#" onclick="window.agriApp.switchUserRole('ministry_admin')"><i class="fa-solid fa-shield-halved text-success me-2"></i> مشرف وزارة الزراعة</a></li>
                        <li><a class="dropdown-item" href="#" onclick="window.agriApp.switchUserRole('company')"><i class="fa-solid fa-building text-primary me-2"></i> شركة الرواد الزراعية</a></li>
                        <li><a class="dropdown-item" href="#" onclick="window.agriApp.switchUserRole('farm_owner')"><i class="fa-solid fa-tractor text-warning me-2"></i> مزارع وادي النيل</a></li>
                        <li><a class="dropdown-item" href="#" onclick="window.agriApp.switchUserRole('buyer')"><i class="fa-solid fa-bag-shopping text-info me-2"></i> مشتري تجاري / عام</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Header -->
    <nav class="navbar navbar-expand-lg navbar-agri">
        <div class="container">
            <a class="brand-logo-container" href="{{ url('/') }}">
                <div class="brand-icon-box">
                    <i class="fa-solid fa-seedling"></i>
                </div>
                <div class="brand-text">
                    <h1>المنصة الوطنية لتتبع وربط المنتجات الزراعية</h1>
                    <span>نظام وطني موحد لإدارة الإنتاج والمخزون والأسعار والجودة</span>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <i class="fa-solid fa-bars fa-lg text-success"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                    <li class="nav-item"><a class="nav-link-agri active" href="{{ url('/') }}"><i class="fa-solid fa-house"></i> الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link-agri" href="{{ url('/products') }}"><i class="fa-solid fa-store"></i> سوق المنتجات</a></li>
                    <li class="nav-item"><a class="nav-link-agri" href="{{ url('/map') }}"><i class="fa-solid fa-map-location-dot"></i> الخريطة الزراعية</a></li>
                    <li class="nav-item"><a class="nav-link-agri" href="{{ url('/prices') }}"><i class="fa-solid fa-chart-line"></i> مؤشر الأسعار</a></li>
                    <li class="nav-item"><a class="nav-link-agri" href="{{ url('/reports') }}"><i class="fa-solid fa-file-lines"></i> التقارير</a></li>
                    <li class="nav-item"><a class="nav-link-agri text-success fw-bold" href="{{ url('/ministry/dashboard') }}"><i class="fa-solid fa-gauge-high"></i> لوحة الوزارة</a></li>
                    <li class="nav-item"><a class="nav-link-agri text-primary fw-bold" href="{{ url('/company/dashboard') }}"><i class="fa-solid fa-building-wheat"></i> لوحة المنشأة</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 border-top border-secondary mt-5">
        <div class="container text-center">
            <p class="m-0">المنصة الوطنية لتتبع وربط المنتجات الزراعية © 2026 - وزارة الزراعة والموارد الطبيعية</p>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js 4 -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <!-- Leaflet.js -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Platform Scripts -->
    <script src="{{ asset('js/data-seed.js') }}"></script>
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/map.js') }}"></script>
    <script src="{{ asset('js/charts.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
