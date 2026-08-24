/**
 * المنصة الوطنية لتتبع وربط المنتجات الزراعية
 * Core Application Controller (SPA & Dynamic Views)
 */

class AgriApp {
    constructor() {
        this.currentView = 'home';
        this.currentProductId = null;
        this.activeFilters = {
            search: '',
            state_id: '',
            city_id: '',
            category_id: '',
            quality: '',
            company_id: '',
            min_price: '',
            max_price: '',
            sort: 'latest'
        };
        this.init();
    }

    async init() {
        this.bindEvents();
        this.renderAuthUI();
        this.updateNotificationBadge();
        this.navigate('home');
    }

    bindEvents() {
        // Global navigation links
        document.querySelectorAll('[data-nav]').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const view = link.getAttribute('data-nav');
                const param = link.getAttribute('data-param');
                this.navigate(view, param);
            });
        });

        // Search inputs
        const heroSearchInput = document.getElementById('hero-search-input');
        if (heroSearchInput) {
            heroSearchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') this.triggerHeroSearch();
            });
        }
    }

    // View Routing
    async navigate(viewName, param = null) {
        this.currentView = viewName;
        window.scrollTo({ top: 0, behavior: 'smooth' });

        // Update active class on nav links
        document.querySelectorAll('.nav-link-agri').forEach(link => {
            if (link.getAttribute('data-nav') === viewName) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });

        // Hide all views
        document.querySelectorAll('.view-section').forEach(sec => {
            sec.style.display = 'none';
        });

        // Show target view
        const targetSec = document.getElementById(`view-${viewName}`);
        if (targetSec) {
            targetSec.style.display = 'block';
        }

        // View specific initializers
        switch (viewName) {
            case 'home':
                await this.loadHomeData();
                break;
            case 'products':
                await this.loadProductsMarket();
                break;
            case 'product-details':
                if (param) await this.loadProductDetails(param);
                break;
            case 'map':
                this.loadMapPage();
                break;
            case 'prices':
                await this.loadPricesPage();
                break;
            case 'ministry':
                await this.loadMinistryDashboard();
                break;
            case 'company':
                await this.loadCompanyDashboard();
                break;
            case 'reports':
                await this.loadReportsPage();
                break;
        }
    }

    // Auth & Role Switcher
    renderAuthUI() {
        const user = window.agriApi.getCurrentUser();
        const roleNameEl = document.getElementById('current-role-name');
        const userDisplayNameEl = document.getElementById('user-display-name');
        const roleSwitcherBtn = document.getElementById('role-switcher-btn');

        let roleText = 'مشتري / عام';
        if (user.role === 'ministry_admin') roleText = 'مشرف وزارة الزراعة';
        else if (user.role === 'company') roleText = 'شركة الرواد الزراعية';
        else if (user.role === 'farm_owner') roleText = 'مزارع وادي النيل';

        if (roleNameEl) roleNameEl.textContent = roleText;
        if (userDisplayNameEl) userDisplayNameEl.textContent = user.name;
        if (roleSwitcherBtn) roleSwitcherBtn.textContent = roleText;

        // Toggle nav items according to role
        const ministryNav = document.getElementById('nav-ministry-link');
        const companyNav = document.getElementById('nav-company-link');

        if (ministryNav) ministryNav.style.display = (user.role === 'ministry_admin') ? 'inline-flex' : 'none';
        if (companyNav) companyNav.style.display = (user.role === 'company' || user.role === 'farm_owner') ? 'inline-flex' : 'none';
    }

    switchUserRole(role) {
        const user = window.agriApi.switchUser(role);
        this.renderAuthUI();
        this.showToast(`تم التبديل إلى حساب: ${user.name}`, 'success');

        if (role === 'ministry_admin') {
            this.navigate('ministry');
        } else if (role === 'company' || role === 'farm_owner') {
            this.navigate('company');
        } else {
            this.navigate('products');
        }
    }

    // Home Page
    async loadHomeData() {
        const statsRes = await window.agriApi.getMinistryStatistics();
        if (statsRes.success && statsRes.kpis) {
            const kpi = statsRes.kpis;
            this.animateCounter('stat-farms', kpi.total_farms || 86);
            this.animateCounter('stat-companies', kpi.total_companies || 24);
            this.animateCounter('stat-products', kpi.total_products || 45);
            this.animateCounter('stat-stock', kpi.total_stock || 14300);
            this.animateCounter('stat-states', kpi.participating_states || 7);
        }

        // Load Featured Products
        const prodRes = await window.agriApi.getProducts({ sort: 'latest' });
        const container = document.getElementById('featured-products-grid');
        if (container && prodRes.success) {
            const featured = prodRes.data.slice(0, 4);
            container.innerHTML = featured.map(p => this.renderProductCardHtml(p)).join('');
        }

        // Load Ticker
        const pricesRes = await window.agriApi.getPriceIndexes();
        const tickerContainer = document.getElementById('commodity-ticker');
        if (tickerContainer && pricesRes.success) {
            tickerContainer.innerHTML = pricesRes.data.map(pi => `
                <span class="ticker-item">
                    <span>${pi.crop_name}:</span>
                    <span class="ticker-price">${pi.avg} ج.س</span>
                    <span class="${pi.change > 0 ? 'ticker-up' : (pi.change < 0 ? 'ticker-down' : 'ticker-stable')}">
                        <i class="fa-solid ${pi.change > 0 ? 'fa-arrow-up' : (pi.change < 0 ? 'fa-arrow-down' : 'fa-minus')}"></i>
                        ${Math.abs(pi.change)}%
                    </span>
                </span>
            `).join(' | ');
        }
    }

    triggerHeroSearch() {
        const query = document.getElementById('hero-search-input')?.value || '';
        const state = document.getElementById('hero-state-select')?.value || '';
        const category = document.getElementById('hero-category-select')?.value || '';

        this.activeFilters.search = query;
        this.activeFilters.state_id = state;
        this.activeFilters.category_id = category;

        this.navigate('products');
    }

    // Products Market Page
    async loadProductsMarket() {
        // Sync filter controls with activeFilters
        const searchInput = document.getElementById('market-search-input');
        const stateSelect = document.getElementById('filter-state');
        const catSelect = document.getElementById('filter-category');
        const qualitySelect = document.getElementById('filter-quality');
        const sortSelect = document.getElementById('market-sort-select');

        if (searchInput) searchInput.value = this.activeFilters.search || '';
        if (stateSelect) stateSelect.value = this.activeFilters.state_id || '';
        if (catSelect) catSelect.value = this.activeFilters.category_id || '';
        if (qualitySelect) qualitySelect.value = this.activeFilters.quality || '';
        if (sortSelect) sortSelect.value = this.activeFilters.sort || 'latest';

        await this.applyMarketFilters();
    }

    async applyMarketFilters() {
        const container = document.getElementById('products-market-grid');
        const countBadge = document.getElementById('products-count-badge');
        if (container) {
            container.innerHTML = `
                <div class="col-12 text-center py-5">
                    <div class="spinner-border text-success" role="status"></div>
                    <p class="mt-2 text-muted">جاري تحميل المنتجات الزراعية المعتمدة...</p>
                </div>
            `;
        }

        const res = await window.agriApi.getProducts(this.activeFilters);
        if (res.success && container) {
            if (countBadge) countBadge.textContent = `${res.total} منتج معتمد`;

            if (res.data.length === 0) {
                container.innerHTML = `
                    <div class="col-12 text-center py-5">
                        <div class="p-5 bg-white rounded-4 border">
                            <i class="fa-solid fa-box-open text-muted fa-3x mb-3"></i>
                            <h5>لا توجد منتجات مطابقة للبحث</h5>
                            <p class="text-muted small">يرجى تجربة معايير بحث أخرى أو إزالة بعض الفلاتر.</p>
                            <button class="btn btn-sm btn-agri-outline mt-2" onclick="window.agriApp.resetFilters()">إعادة ضبط الفلاتر</button>
                        </div>
                    </div>
                `;
                return;
            }

            container.innerHTML = res.data.map(p => this.renderProductCardHtml(p)).join('');
        }
    }

    resetFilters() {
        this.activeFilters = {
            search: '',
            state_id: '',
            city_id: '',
            category_id: '',
            quality: '',
            company_id: '',
            min_price: '',
            max_price: '',
            sort: 'latest'
        };
        this.loadProductsMarket();
    }

    renderProductCardHtml(p) {
        let qualityBadgeClass = 'quality-grade-a';
        if (p.quality === 'صادر') qualityBadgeClass = 'quality-export';
        else if (p.quality === 'استهلاك محلي') qualityBadgeClass = 'quality-local';

        const refDiff = p.reference_price ? (p.price - p.reference_price) : 0;
        let refDiffBadge = '';
        if (refDiff > 0) {
            refDiffBadge = `<span class="badge bg-warning-subtle text-dark small">+${refDiff} عن الاسترشادي</span>`;
        } else if (refDiff < 0) {
            refDiffBadge = `<span class="badge bg-success-subtle text-success small">${refDiff} أقل من الاسترشادي</span>`;
        } else {
            refDiffBadge = `<span class="badge bg-light text-muted small">مطابق للاسترشادي</span>`;
        }

        return `
            <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                <div class="product-card">
                    <div class="product-img-wrapper">
                        <img src="${p.image}" alt="${p.name}" loading="lazy">
                        <span class="quality-badge ${qualityBadgeClass}">
                            <i class="fa-solid ${p.quality === 'صادر' ? 'fa-award' : 'fa-certificate'} me-1"></i>
                            ${p.quality}
                        </span>
                        <span class="status-badge-approved">
                            <i class="fa-solid fa-circle-check me-1"></i> معتمد
                        </span>
                    </div>
                    <div class="product-body">
                        <span class="product-category-tag">${p.category_name}</span>
                        <h4 class="product-title">${p.name}</h4>
                        <div class="product-company">
                            <i class="fa-regular fa-building text-muted"></i>
                            <span>${p.company_name}</span>
                        </div>
                        <div class="d-flex align-items-center gap-1 text-muted small mb-2">
                            <i class="fa-solid fa-location-dot text-danger"></i>
                            <span>${p.state_name} - ${p.city_name}</span>
                        </div>

                        <div class="product-pricing-box">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <div>
                                    <span class="price-main">${p.price.toLocaleString()}</span>
                                    <span class="price-unit">ج.س / ${p.unit}</span>
                                </div>
                                ${refDiffBadge}
                            </div>
                            <div class="ref-price-tag mt-1">
                                السعر الاسترشادي الوطني: <strong>${p.reference_price ? p.reference_price.toLocaleString() : p.price.toLocaleString()} ج.س</strong>
                            </div>
                        </div>

                        <div class="stock-indicator">
                            <div class="d-flex justify-content-between text-muted small">
                                <span>المخزون المتوفر:</span>
                                <strong class="text-dark">${p.quantity} ${p.unit}</strong>
                            </div>
                            <div class="stock-progress-bar">
                                <div class="stock-progress-fill" style="width: ${Math.min(100, (p.quantity / 5000) * 100)}%"></div>
                            </div>
                        </div>

                        <div class="product-footer-actions">
                            <button class="btn btn-sm btn-agri-outline" onclick="window.agriApp.navigate('product-details', ${p.id})">
                                <i class="fa-regular fa-eye me-1"></i> التفاصيل
                            </button>
                            <button class="btn btn-sm btn-agri-primary" onclick="window.agriApp.openQuoteModal(${p.id})">
                                <i class="fa-solid fa-file-invoice-dollar me-1"></i> طلب عرض سعر
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    // Product Details Page
    async loadProductDetails(id) {
        this.currentProductId = id;
        const res = await window.agriApi.getProduct(id);
        if (!res.success || !res.data) {
            this.showToast('تعذر العثور على المنتج المطلوب', 'danger');
            this.navigate('products');
            return;
        }

        const p = res.data;
        document.getElementById('pd-title').textContent = p.name;
        document.getElementById('pd-category').textContent = p.category_name;
        document.getElementById('pd-quality').textContent = p.quality;
        document.getElementById('pd-img').src = p.image;
        document.getElementById('pd-company').textContent = p.company_name;
        document.getElementById('pd-price').textContent = `${p.price.toLocaleString()} ج.س / ${p.unit}`;
        document.getElementById('pd-ref-price').textContent = `${p.reference_price ? p.reference_price.toLocaleString() : p.price.toLocaleString()} ج.س`;
        document.getElementById('pd-quantity').textContent = `${p.quantity} ${p.unit}`;
        document.getElementById('pd-location').textContent = `${p.state_name} - ${p.city_name}`;
        document.getElementById('pd-harvest-date').textContent = p.harvest_date || 'غير محدد';
        document.getElementById('pd-description').textContent = p.description;
        document.getElementById('pd-cert-num').textContent = p.cert_number || 'CERT-2026-001';
        document.getElementById('pd-cert-type').textContent = p.cert_type || 'شهادة مطابقة ومواصفات قياسية';
        document.getElementById('pd-cert-status').textContent = p.cert_status === 'approved' ? 'معتمدة رسمياً' : 'قيد المراجعة';
        document.getElementById('pd-warehouse').textContent = p.warehouse || 'المستودع الرئيسي';

        // Load mini map
        setTimeout(() => {
            window.agriMap.initProductMiniMap('pd-mini-map', p.lat || 14.5, p.lng || 33.5, p.name, p.company_name);
        }, 150);
    }

    // Map Page
    loadMapPage() {
        setTimeout(() => {
            window.agriMap.init();
        }, 150);
    }

    filterMarketByLocation(locationName) {
        this.activeFilters.search = locationName;
        this.navigate('products');
    }

    // Price Index Page
    async loadPricesPage() {
        const res = await window.agriApi.getPriceIndexes();
        if (!res.success) return;

        const tableBody = document.getElementById('price-index-table-body');
        if (tableBody) {
            tableBody.innerHTML = res.data.map(pi => `
                <tr>
                    <td class="fw-bold">${pi.crop_name}</td>
                    <td class="text-primary fw-bold">${pi.avg.toLocaleString()} ج.س</td>
                    <td class="text-muted">${pi.min.toLocaleString()} ج.س</td>
                    <td class="text-muted">${pi.max.toLocaleString()} ج.س</td>
                    <td class="text-success fw-bold">${pi.ref.toLocaleString()} ج.س</td>
                    <td>
                        <span class="badge ${pi.change > 0 ? 'bg-success-subtle text-success' : (pi.change < 0 ? 'bg-danger-subtle text-danger' : 'bg-light text-muted')}">
                            <i class="fa-solid ${pi.change > 0 ? 'fa-arrow-up' : (pi.change < 0 ? 'fa-arrow-down' : 'fa-minus')} me-1"></i>
                            ${Math.abs(pi.change)}%
                        </span>
                    </td>
                    <td>
                        <span class="badge ${pi.state === 'صاعد' ? 'bg-success' : (pi.state === 'هابط' ? 'bg-danger' : 'bg-info')}">
                            ${pi.state}
                        </span>
                    </td>
                    <td class="small text-muted">${pi.date}</td>
                </tr>
            `).join('');
        }

        // Init Chart
        setTimeout(() => {
            window.agriCharts.initPriceTrendsChart(res.history, 'all');
        }, 100);
    }

    filterPriceChart(cropKey) {
        window.agriApi.getPriceIndexes().then(res => {
            window.agriCharts.initPriceTrendsChart(res.history, cropKey);
        });
    }

    // Ministry Dashboard
    async loadMinistryDashboard() {
        const stats = await window.agriApi.getMinistryStatistics();
        if (!stats.success) return;

        const k = stats.kpis;
        document.getElementById('m-kpi-production').textContent = k.total_production.toLocaleString() + ' طن';
        document.getElementById('m-kpi-stock').textContent = k.total_stock.toLocaleString() + ' طن';
        document.getElementById('m-kpi-companies').textContent = k.total_companies;
        document.getElementById('m-kpi-farms').textContent = k.total_farms;
        document.getElementById('m-kpi-pending').textContent = k.pending_products_count;
        document.getElementById('m-kpi-alerts').textContent = k.low_stock_count;

        // Pending approvals table
        const pendingTbody = document.getElementById('ministry-pending-table-body');
        if (pendingTbody) {
            if (stats.pending_products.length === 0) {
                pendingTbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted py-4">لا توجد منتجات تنتظر المراجعة حالياً. كافة المنتجات معتمدة!</td></tr>`;
            } else {
                pendingTbody.innerHTML = stats.pending_products.map(p => `
                    <tr>
                        <td class="fw-bold">${p.name}</td>
                        <td>${p.company_name}</td>
                        <td>${p.category_name}</td>
                        <td>${p.quantity} ${p.unit}</td>
                        <td class="text-primary fw-bold">${p.price.toLocaleString()} ج.س</td>
                        <td>
                            <span class="badge bg-warning text-dark"><i class="fa-solid fa-clock me-1"></i> قيد المراجعة</span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-success" onclick="window.agriApp.quickApproveProduct(${p.id})">
                                    <i class="fa-solid fa-check me-1"></i> اعتماد
                                </button>
                                <button class="btn btn-outline-danger" onclick="window.agriApp.openRejectModal(${p.id}, '${p.name}')">
                                    <i class="fa-solid fa-xmark me-1"></i> رفض
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }
        }

        // Low stock shortage warnings table
        const alertsTbody = document.getElementById('ministry-alerts-table-body');
        if (alertsTbody) {
            alertsTbody.innerHTML = stats.low_stock_items.map(p => `
                <tr>
                    <td class="fw-bold text-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i> ${p.name}</td>
                    <td>${p.state_name}</td>
                    <td class="text-danger fw-bold">${p.quantity} ${p.unit}</td>
                    <td class="text-muted">${p.min_threshold} ${p.unit}</td>
                    <td>
                        <span class="badge bg-danger">إنذار عجز متوقع</span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="window.agriApp.openRefPriceModal('${p.name}', ${p.reference_price})">
                            <i class="fa-solid fa-sliders me-1"></i> ضبط السعر الاسترشادي
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        // Charts
        setTimeout(() => {
            window.agriCharts.initMinistryCharts(stats);
        }, 150);
    }

    async quickApproveProduct(id) {
        const res = await window.agriApi.approveProduct(id);
        if (res.success) {
            this.showToast(res.message, 'success');
            await this.loadMinistryDashboard();
            this.updateNotificationBadge();
        }
    }

    openRejectModal(id, productName) {
        document.getElementById('reject-product-id').value = id;
        document.getElementById('reject-product-title').textContent = productName;
        document.getElementById('reject-reason-input').value = '';
        this.openCustomModal('modal-reject-product');
    }

    async confirmProductRejection() {
        const id = document.getElementById('reject-product-id').value;
        const reason = document.getElementById('reject-reason-input').value.trim();
        if (!reason) {
            this.showToast('يرجى توضيح سبب الرفض للمنشأة', 'warning');
            return;
        }

        const res = await window.agriApi.rejectProduct(id, reason);
        if (res.success) {
            this.closeCustomModal('modal-reject-product');
            this.showToast(res.message, 'info');
            await this.loadMinistryDashboard();
            this.updateNotificationBadge();
        }
    }

    openRefPriceModal(cropName, currentPrice) {
        document.getElementById('ref-crop-name').value = cropName;
        document.getElementById('ref-crop-name-display').textContent = cropName;
        document.getElementById('ref-price-input').value = currentPrice || 1000;
        this.openCustomModal('modal-update-ref-price');
    }

    async confirmRefPriceUpdate() {
        const cropName = document.getElementById('ref-crop-name').value;
        const price = document.getElementById('ref-price-input').value;
        if (!price || price <= 0) {
            this.showToast('يرجى إدخال سعر استرشادي صحيح', 'warning');
            return;
        }

        const res = await window.agriApi.updateReferencePrice(cropName, price);
        if (res.success) {
            this.closeCustomModal('modal-update-ref-price');
            this.showToast(res.message, 'success');
            await this.loadMinistryDashboard();
        }
    }

    // Company / Farm Dashboard
    async loadCompanyDashboard() {
        const user = window.agriApi.getCurrentUser();
        const companyId = user.company_id || 1;

        const myProdsRes = await window.agriApi.getProducts({ company_id: companyId, include_all: true });
        const tbody = document.getElementById('company-products-table-body');
        if (tbody && myProdsRes.success) {
            tbody.innerHTML = myProdsRes.data.map(p => `
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="${p.image}" class="rounded" width="40" height="40" style="object-fit: cover;">
                            <div>
                                <div class="fw-bold">${p.name}</div>
                                <small class="text-muted">${p.category_name}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge ${p.quality === 'صادر' ? 'bg-warning text-dark' : 'bg-success'}">${p.quality}</span>
                    </td>
                    <td>
                        <span class="fw-bold text-dark">${p.quantity}</span> ${p.unit}
                    </td>
                    <td class="text-primary fw-bold">${p.price.toLocaleString()} ج.س</td>
                    <td>
                        ${p.status === 'approved' ? '<span class="badge bg-success"><i class="fa-solid fa-check me-1"></i> معتمد</span>' :
                         (p.status === 'rejected' ? '<span class="badge bg-danger"><i class="fa-solid fa-xmark me-1"></i> مرفوض</span>' :
                          '<span class="badge bg-warning text-dark"><i class="fa-solid fa-clock me-1"></i> قيد المراجعة</span>')}
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary" onclick="window.agriApp.openQuickStockModal(${p.id}, ${p.quantity}, ${p.price})">
                                <i class="fa-solid fa-pen-to-square me-1"></i> تحديث المخزون/السعر
                            </button>
                            <button class="btn btn-outline-danger" onclick="window.agriApp.deleteCompanyProduct(${p.id})">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // RFQs Received
        const rfqRes = await window.agriApi.getQuoteRequests(companyId);
        const rfqTbody = document.getElementById('company-rfqs-table-body');
        if (rfqTbody && rfqRes.success) {
            rfqTbody.innerHTML = rfqRes.data.map(q => `
                <tr>
                    <td class="fw-bold">${q.product_name}</td>
                    <td>
                        <div>${q.buyer_name}</div>
                        <small class="text-muted">${q.buyer_phone}</small>
                    </td>
                    <td class="fw-bold text-primary">${q.requested_quantity} طن</td>
                    <td>${q.delivery_location || 'حسب الاتفاق'}</td>
                    <td>
                        <span class="badge ${q.status === 'responded' ? 'bg-info' : (q.status === 'accepted' ? 'bg-success' : 'bg-warning text-dark')}">
                            ${q.status === 'responded' ? 'تم الرد' : (q.status === 'accepted' ? 'مقبول' : 'طلب جديد')}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-agri-primary" onclick="window.agriApp.openRespondQuoteModal(${q.id}, '${q.buyer_name}', '${q.product_name}', ${q.requested_quantity})">
                            <i class="fa-solid fa-reply me-1"></i> الرد والتسعير
                        </button>
                    </td>
                </tr>
            `).join('');
        }
    }

    openAddProductModal() {
        this.openCustomModal('modal-add-product');
        setTimeout(() => {
            window.agriMap.initLocationPicker('new-farm-location-picker', 'new-prod-lat', 'new-prod-lng');
        }, 200);
    }

    async submitNewProduct(event) {
        event.preventDefault();
        const user = window.agriApi.getCurrentUser();
        const data = {
            name: document.getElementById('new-prod-name').value,
            category_id: document.getElementById('new-prod-cat').value,
            quality: document.getElementById('new-prod-quality').value,
            quantity: document.getElementById('new-prod-quantity').value,
            unit: document.getElementById('new-prod-unit').value,
            price: document.getElementById('new-prod-price').value,
            state_id: document.getElementById('new-prod-state').value,
            description: document.getElementById('new-prod-desc').value,
            image: document.getElementById('new-prod-image').value || 'https://images.unsplash.com/photo-1598965675045-45c5e72c7d05?auto=format&fit=crop&w=800&q=80',
            cert_number: document.getElementById('new-prod-cert-num').value,
            cert_type: document.getElementById('new-prod-cert-type').value,
            company_id: user.company_id || 1,
            harvest_date: document.getElementById('new-prod-harvest-date').value
        };

        const res = await window.agriApi.createProduct(data);
        if (res.success) {
            this.closeCustomModal('modal-add-product');
            this.showToast(res.message, 'success');
            await this.loadCompanyDashboard();
            this.updateNotificationBadge();
        }
    }

    openQuickStockModal(id, currentQty, currentPrice) {
        document.getElementById('quick-prod-id').value = id;
        document.getElementById('quick-prod-qty').value = currentQty;
        document.getElementById('quick-prod-price').value = currentPrice;
        this.openCustomModal('modal-quick-stock');
    }

    async submitQuickStockUpdate() {
        const id = document.getElementById('quick-prod-id').value;
        const qty = document.getElementById('quick-prod-qty').value;
        const price = document.getElementById('quick-prod-price').value;

        const res = await window.agriApi.updateProduct(id, { quantity: parseFloat(qty), price: parseFloat(price) });
        if (res.success) {
            this.closeCustomModal('modal-quick-stock');
            this.showToast('تم تحديث المخزون والسعر بنجاح', 'success');
            await this.loadCompanyDashboard();
        }
    }

    async deleteCompanyProduct(id) {
        if (!confirm('هل أنت متأكد من رغبتك في حذف هذا المنتج من سجلات المنشأة؟')) return;
        const res = await window.agriApi.deleteProduct(id);
        if (res.success) {
            this.showToast(res.message, 'info');
            await this.loadCompanyDashboard();
        }
    }

    // Quote Requests (RFQ)
    openQuoteModal(productId) {
        const db = window.agriApi.getDB();
        const p = db.products.find(item => item.id == productId);
        if (!p) return;

        document.getElementById('rfq-product-id').value = p.id;
        document.getElementById('rfq-crop-name').textContent = p.name;
        document.getElementById('rfq-supplier-name').textContent = p.company_name;
        document.getElementById('rfq-available-stock').textContent = `${p.quantity} ${p.unit}`;
        document.getElementById('rfq-unit-label').textContent = p.unit;
        document.getElementById('rfq-price-hint').textContent = `${p.price.toLocaleString()} ج.س / ${p.unit}`;

        this.openCustomModal('modal-quote-request');
    }

    async submitQuoteRequest(event) {
        event.preventDefault();
        const user = window.agriApi.getCurrentUser();
        const data = {
            product_id: document.getElementById('rfq-product-id').value,
            buyer_id: user ? user.id : 4,
            buyer_name: document.getElementById('rfq-buyer-name').value,
            buyer_phone: document.getElementById('rfq-buyer-phone').value,
            buyer_email: document.getElementById('rfq-buyer-email').value,
            requested_quantity: document.getElementById('rfq-qty').value,
            target_price: document.getElementById('rfq-target-price').value,
            delivery_location: document.getElementById('rfq-delivery-location').value,
            delivery_date: document.getElementById('rfq-delivery-date').value,
            message: document.getElementById('rfq-notes').value
        };

        const res = await window.agriApi.createQuoteRequest(data);
        if (res.success) {
            this.closeCustomModal('modal-quote-request');
            this.showToast('تم إرسال طلب عرض السعر بنجاح إلى المورد', 'success');
            this.updateNotificationBadge();
        }
    }

    openRespondQuoteModal(rfqId, buyerName, cropName, qty) {
        document.getElementById('respond-rfq-id').value = rfqId;
        document.getElementById('respond-buyer-name').textContent = buyerName;
        document.getElementById('respond-crop-qty').textContent = `${cropName} (${qty} طن)`;
        this.openCustomModal('modal-respond-rfq');
    }

    async submitQuoteResponse(event) {
        event.preventDefault();
        const id = document.getElementById('respond-rfq-id').value;
        const data = {
            status: 'responded',
            quoted_price: document.getElementById('respond-quoted-price').value,
            supplier_response: document.getElementById('respond-message').value
        };

        const res = await window.agriApi.respondQuoteRequest(id, data);
        if (res.success) {
            this.closeCustomModal('modal-respond-rfq');
            this.showToast('تم إرسال الرد وتحديث حالة الطلب بنجاح', 'success');
            await this.loadCompanyDashboard();
        }
    }

    // Reports Center
    async loadReportsPage(type = 'inventory') {
        const res = await window.agriApi.generateReport(type);
        if (!res.success) return;

        document.getElementById('report-title-display').textContent = res.title;
        document.getElementById('report-date-display').textContent = res.generated_at;

        // Render Table Header
        const thead = document.getElementById('report-table-head');
        if (thead) {
            thead.innerHTML = `<tr>${res.headers.map(h => `<th>${h}</th>`).join('')}</tr>`;
        }

        // Render Table Body
        const tbody = document.getElementById('report-table-body');
        if (tbody) {
            tbody.innerHTML = res.rows.map(row => `
                <tr>${row.map(cell => `<td>${cell}</td>`).join('')}</tr>
            `).join('');
        }

        // Update active tab buttons
        document.querySelectorAll('.report-type-btn').forEach(btn => {
            if (btn.getAttribute('data-report') === type) {
                btn.classList.add('btn-agri-primary');
                btn.classList.remove('btn-outline-secondary');
            } else {
                btn.classList.remove('btn-agri-primary');
                btn.classList.add('btn-outline-secondary');
            }
        });
    }

    exportReportExcel() {
        const table = document.getElementById('main-report-table');
        if (!table) return;

        let csvContent = "\uFEFF"; // UTF-8 BOM for Arabic support
        const rows = table.querySelectorAll('tr');

        rows.forEach(row => {
            const cols = row.querySelectorAll('th, td');
            const rowData = [];
            cols.forEach(col => rowData.push(`"${col.innerText.replace(/"/g, '""')}"`));
            csvContent += rowData.join(',') + "\r\n";
        });

        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.setAttribute('download', `التقرير_الزراعي_${new Date().toISOString().split('T')[0]}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        this.showToast('تم تصدير التقرير بصيغة Excel/CSV بنجاح', 'success');
    }

    exportReportPDF() {
        window.print();
    }

    // Modal & Toast Helpers
    openCustomModal(modalId) {
        const el = document.getElementById(modalId);
        if (el) el.classList.add('active');
    }

    closeCustomModal(modalId) {
        const el = document.getElementById(modalId);
        if (el) el.classList.remove('active');
    }

    showToast(message, type = 'info') {
        const toastContainer = document.getElementById('toast-container');
        if (!toastContainer) return;

        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'danger' ? 'danger' : (type === 'success' ? 'success' : 'info')} shadow-sm border-0 d-flex align-items-center gap-2 mb-2`;
        toast.innerHTML = `
            <i class="fa-solid ${type === 'success' ? 'fa-circle-check' : (type === 'danger' ? 'fa-circle-exclamation' : 'fa-circle-info')}"></i>
            <div>${message}</div>
        `;

        toastContainer.appendChild(toast);
        setTimeout(() => {
            toast.remove();
        }, 4000);
    }

    async updateNotificationBadge() {
        const res = await window.agriApi.getNotifications();
        const badge = document.getElementById('notif-badge');
        const listContainer = document.getElementById('notif-list-dropdown');

        if (badge) {
            badge.textContent = res.unread_count || 0;
            badge.style.display = res.unread_count > 0 ? 'inline-block' : 'none';
        }

        if (listContainer && res.data) {
            listContainer.innerHTML = res.data.map(n => `
                <div class="dropdown-item py-2 border-bottom" style="cursor: pointer;" onclick="window.agriApp.readNotification(${n.id})">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong class="small text-${n.severity || 'primary'}">${n.title}</strong>
                        <span class="text-muted" style="font-size: 0.7rem;">${n.created_at}</span>
                    </div>
                    <div class="text-muted small text-truncate" style="max-width: 250px;">${n.message}</div>
                </div>
            `).join('');
        }
    }

    async readNotification(id) {
        await window.agriApi.markNotificationRead(id);
        this.updateNotificationBadge();
    }

    animateCounter(id, target) {
        const el = document.getElementById(id);
        if (!el) return;
        let start = 0;
        const duration = 1200;
        const stepTime = 20;
        const steps = duration / stepTime;
        const increment = target / steps;

        const timer = setInterval(() => {
            start += increment;
            if (start >= target) {
                el.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                el.textContent = Math.floor(start).toLocaleString();
            }
        }, stepTime);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.agriApp = new AgriApp();
});
