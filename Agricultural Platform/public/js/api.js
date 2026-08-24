/**
 * المنصة الوطنية لتتبع وربط المنتجات الزراعية
 * API Service Layer & Persistent Data Repository
 */

class AgriAPI {
    constructor() {
        this.storageKey = 'agri_platform_db_v1';
        this.initStorage();
    }

    initStorage() {
        if (!localStorage.getItem(this.storageKey)) {
            localStorage.setItem(this.storageKey, JSON.stringify(window.AGRI_INITIAL_DATA));
        }
    }

    getDB() {
        try {
            return JSON.parse(localStorage.getItem(this.storageKey)) || window.AGRI_INITIAL_DATA;
        } catch (e) {
            return window.AGRI_INITIAL_DATA;
        }
    }

    saveDB(db) {
        localStorage.setItem(this.storageKey, JSON.stringify(db));
    }

    resetDB() {
        localStorage.setItem(this.storageKey, JSON.stringify(window.AGRI_INITIAL_DATA));
        return this.getDB();
    }

    // Current User / Auth
    getCurrentUser() {
        const db = this.getDB();
        return db.currentUser || db.users[0];
    }

    switchUser(role) {
        const db = this.getDB();
        const user = db.users.find(u => u.role === role) || db.users[0];
        db.currentUser = user;
        this.saveDB(db);
        return user;
    }

    // Products
    async getProducts(filters = {}) {
        const db = this.getDB();
        let list = [...db.products];

        // Status filter: By default only approved products in public market unless specified
        if (filters.status) {
            list = list.filter(p => p.status === filters.status);
        } else if (!filters.include_all) {
            list = list.filter(p => p.status === 'approved');
        }

        if (filters.search) {
            const q = filters.search.toLowerCase().trim();
            list = list.filter(p =>
                p.name.toLowerCase().includes(q) ||
                p.description.toLowerCase().includes(q) ||
                p.company_name.toLowerCase().includes(q) ||
                p.category_name.toLowerCase().includes(q)
            );
        }

        if (filters.state_id) {
            list = list.filter(p => p.state_id == filters.state_id);
        }

        if (filters.city_id) {
            list = list.filter(p => p.city_id == filters.city_id);
        }

        if (filters.category_id) {
            list = list.filter(p => p.category_id == filters.category_id);
        }

        if (filters.quality) {
            list = list.filter(p => p.quality === filters.quality);
        }

        if (filters.company_id) {
            list = list.filter(p => p.company_id == filters.company_id);
        }

        if (filters.min_price) {
            list = list.filter(p => p.price >= parseFloat(filters.min_price));
        }

        if (filters.max_price) {
            list = list.filter(p => p.price <= parseFloat(filters.max_price));
        }

        // Sorting
        if (filters.sort === 'price_low') {
            list.sort((a, b) => a.price - b.price);
        } else if (filters.sort === 'price_high') {
            list.sort((a, b) => b.price - a.price);
        } else if (filters.sort === 'quantity_high') {
            list.sort((a, b) => b.quantity - a.quantity);
        } else if (filters.sort === 'name_asc') {
            list.sort((a, b) => a.name.localeCompare(b.name, 'ar'));
        } else {
            list.sort((a, b) => b.id - a.id);
        }

        return { success: true, data: list, total: list.length };
    }

    async getProduct(id) {
        const db = this.getDB();
        const product = db.products.find(p => p.id == id);
        if (!product) throw new Error('المنتج غير موجود');

        const company = db.companies.find(c => c.id === product.company_id);
        const farm = db.farms.find(f => f.id === product.farm_id);
        const state = db.states.find(s => s.id === product.state_id);
        const city = db.cities.find(c => c.id === product.city_id);

        return {
            success: true,
            data: {
                ...product,
                company,
                farm,
                state,
                city
            }
        };
    }

    async createProduct(data) {
        const db = this.getDB();
        const newId = db.products.length ? Math.max(...db.products.map(p => p.id)) + 1 : 1;

        const category = db.categories.find(c => c.id == data.category_id) || db.categories[0];
        const state = db.states.find(s => s.id == data.state_id) || db.states[0];
        const city = db.cities.find(c => c.id == data.city_id) || db.cities[0];
        const company = db.companies.find(c => c.id == data.company_id) || db.companies[0];
        const farm = db.farms.find(f => f.id == data.farm_id) || null;

        const newProduct = {
            id: newId,
            company_id: company.id,
            farm_id: farm ? farm.id : null,
            category_id: category.id,
            name: data.name,
            category_name: category.name,
            description: data.description || '',
            quality: data.quality || 'درجة أولى',
            quantity: parseFloat(data.quantity) || 100,
            unit: data.unit || 'طن',
            price: parseFloat(data.price) || 1000,
            reference_price: parseFloat(data.reference_price) || parseFloat(data.price),
            image: data.image || 'https://images.unsplash.com/photo-1598965675045-45c5e72c7d05?auto=format&fit=crop&w=800&q=80',
            status: 'pending', // Requires ministry approval
            rejection_reason: null,
            harvest_date: data.harvest_date || new Date().toISOString().split('T')[0],
            state_id: state.id,
            city_id: city.id,
            company_name: company.name,
            state_name: state.name,
            city_name: city.name,
            lat: farm ? farm.latitude : (state.lat || 15.5),
            lng: farm ? farm.longitude : (state.lng || 32.5),
            cert_type: data.cert_type || 'شهادة جودة ومطابقة قياسية',
            cert_number: data.cert_number || 'CERT-' + Date.now().toString().slice(-6),
            cert_status: 'pending',
            warehouse: data.warehouse || 'المستودع الرئيسي للمنشأة',
            min_threshold: parseFloat(data.min_threshold) || 50,
            created_at: new Date().toISOString().split('T')[0]
        };

        db.products.unshift(newProduct);

        // Add notification to ministry admin
        db.notifications.unshift({
            id: Date.now(),
            user_id: 1,
            title: 'منتج جديد بانتظار الاعتماد',
            message: `قامت ${company.name} بإضافة منتج جديد: ${newProduct.name} بانتظار المراجعة والتصنيف.`,
            type: 'product_approval',
            severity: 'info',
            is_read: false,
            created_at: 'الآن'
        });

        this.saveDB(db);
        return { success: true, message: 'تم إضافة المنتج بنجاح وحالته الآن قيد مراجعة الوزارة', data: newProduct };
    }

    async updateProduct(id, data) {
        const db = this.getDB();
        const index = db.products.findIndex(p => p.id == id);
        if (index === -1) throw new Error('المنتج غير موجود');

        db.products[index] = { ...db.products[index], ...data };
        this.saveDB(db);
        return { success: true, message: 'تم تحديث بيانات المنتج بنجاح', data: db.products[index] };
    }

    async deleteProduct(id) {
        const db = this.getDB();
        db.products = db.products.filter(p => p.id != id);
        this.saveDB(db);
        return { success: true, message: 'تم حذف المنتج بنجاح' };
    }

    async approveProduct(id, approvalData = {}) {
        const db = this.getDB();
        const product = db.products.find(p => p.id == id);
        if (!product) throw new Error('المنتج غير موجود');

        product.status = 'approved';
        product.rejection_reason = null;
        if (approvalData.quality) product.quality = approvalData.quality;
        if (approvalData.reference_price) product.reference_price = parseFloat(approvalData.reference_price);
        product.cert_status = 'approved';

        // Add notification
        db.notifications.unshift({
            id: Date.now(),
            user_id: 2,
            title: 'تم اعتماد منتجك بنجاح',
            message: `تم اعتماد منتج (${product.name}) بتصنيف [${product.quality}] وأصبح متاحاً في السوق الزراعي العام.`,
            type: 'product_approval',
            severity: 'success',
            is_read: false,
            created_at: 'الآن'
        });

        this.saveDB(db);
        return { success: true, message: 'تم اعتماد المنتج ونشره بالسوق العام بنجاح', data: product };
    }

    async rejectProduct(id, reason) {
        const db = this.getDB();
        const product = db.products.find(p => p.id == id);
        if (!product) throw new Error('المنتج غير موجود');

        product.status = 'rejected';
        product.rejection_reason = reason;
        product.cert_status = 'rejected';

        // Add notification
        db.notifications.unshift({
            id: Date.now(),
            user_id: 2,
            title: 'تم رفض اعتماد المنتج',
            message: `تم رفض اعتماد منتج (${product.name}). سبب الرفض: ${reason}`,
            type: 'product_approval',
            severity: 'danger',
            is_read: false,
            created_at: 'الآن'
        });

        this.saveDB(db);
        return { success: true, message: 'تم رفض المنتج وتوجيه سبب الرفض إلى المنشأة', data: product };
    }

    // Price Indexes
    async getPriceIndexes() {
        const db = this.getDB();
        return {
            success: true,
            data: db.priceIndexes,
            history: db.priceHistoryData
        };
    }

    async updateReferencePrice(cropName, newRefPrice) {
        const db = this.getDB();
        const item = db.priceIndexes.find(pi => pi.crop_name.includes(cropName));
        if (item) {
            item.ref = parseFloat(newRefPrice);
        }

        // Update matching products
        db.products.forEach(p => {
            if (p.name.includes(cropName)) {
                p.reference_price = parseFloat(newRefPrice);
            }
        });

        this.saveDB(db);
        return { success: true, message: `تم تحديث السعر الاسترشادي لـ ${cropName} بنجاح إلى ${newRefPrice} ج.س` };
    }

    // Quote Requests
    async getQuoteRequests(companyId = null) {
        const db = this.getDB();
        let list = [...db.quoteRequests];
        if (companyId) {
            list = list.filter(q => q.company_id == companyId);
        }
        return { success: true, data: list };
    }

    async createQuoteRequest(data) {
        const db = this.getDB();
        const product = db.products.find(p => p.id == data.product_id);
        if (!product) throw new Error('المنتج غير موجود');

        const newRfq = {
            id: Date.now(),
            product_id: product.id,
            product_name: product.name,
            buyer_id: data.buyer_id || 4,
            buyer_name: data.buyer_name,
            buyer_phone: data.buyer_phone,
            buyer_email: data.buyer_email || '',
            company_id: product.company_id,
            company_name: product.company_name,
            requested_quantity: parseFloat(data.requested_quantity),
            target_price: parseFloat(data.target_price) || product.price,
            delivery_location: data.delivery_location || '',
            delivery_date: data.delivery_date || '',
            message: data.message || '',
            supplier_response: null,
            quoted_price: null,
            status: 'pending',
            created_at: new Date().toISOString().split('T')[0]
        };

        db.quoteRequests.unshift(newRfq);

        // Notify Supplier
        db.notifications.unshift({
            id: Date.now() + 1,
            user_id: 2,
            title: 'طلب عرض سعر جديد وارد',
            message: `ورد طلب عرض سعر من (${newRfq.buyer_name}) لكمية ${newRfq.requested_quantity} ${product.unit} من ${product.name}.`,
            type: 'quote_request',
            severity: 'success',
            is_read: false,
            created_at: 'الآن'
        });

        this.saveDB(db);
        return { success: true, message: 'تم إرسال طلب عرض السعر إلى المورد بنجاح', data: newRfq };
    }

    async respondQuoteRequest(id, responseData) {
        const db = this.getDB();
        const rfq = db.quoteRequests.find(q => q.id == id);
        if (!rfq) throw new Error('طلب عرض السعر غير موجود');

        rfq.status = responseData.status || 'responded';
        rfq.supplier_response = responseData.supplier_response;
        rfq.quoted_price = parseFloat(responseData.quoted_price) || rfq.target_price;

        db.notifications.unshift({
            id: Date.now(),
            user_id: 4,
            title: 'تم الرد على طلب عرض السعر',
            message: `تم الرد على طلبك بخصوص ${rfq.product_name}. رد المورد: ${rfq.supplier_response}`,
            type: 'quote_request',
            severity: 'info',
            is_read: false,
            created_at: 'الآن'
        });

        this.saveDB(db);
        return { success: true, message: 'تم حفظ الرد على طلب عرض السعر بنجاح', data: rfq };
    }

    // Ministry Analytics & Statistics
    async getMinistryStatistics() {
        const db = this.getDB();
        const approvedProducts = db.products.filter(p => p.status === 'approved');
        const pendingProducts = db.products.filter(p => p.status === 'pending');
        const totalStock = db.products.reduce((acc, p) => acc + (parseFloat(p.quantity) || 0), 0);
        const lowStockItems = db.products.filter(p => p.quantity <= (p.min_threshold || 150));

        // Regional production & stock
        const regionalData = {};
        db.products.forEach(p => {
            const state = p.state_name || 'أخرى';
            regionalData[state] = (regionalData[state] || 0) + p.quantity;
        });

        // Category stock
        const categoryData = {};
        db.products.forEach(p => {
            const cat = p.category_name || 'عام';
            categoryData[cat] = (categoryData[cat] || 0) + p.quantity;
        });

        return {
            success: true,
            kpis: {
                total_production: Math.round(totalStock * 1.35),
                total_stock: Math.round(totalStock),
                total_companies: db.companies.length,
                total_farms: db.farms.length,
                total_products: approvedProducts.length,
                pending_products_count: pendingProducts.length,
                low_stock_count: lowStockItems.length,
                participating_states: db.states.length
            },
            pending_products: pendingProducts,
            low_stock_items: lowStockItems,
            regional_production: regionalData,
            category_stock: categoryData
        };
    }

    // Map Locations
    async getMapLocations() {
        const db = this.getDB();
        const locations = [];

        // Add farms
        db.farms.forEach(f => {
            const company = db.companies.find(c => c.id === f.company_id);
            const farmProducts = db.products.filter(p => p.farm_id === f.id && p.status === 'approved');
            locations.push({
                id: 'farm_' + f.id,
                name: f.name,
                type: 'farm',
                company_name: company ? company.name : '',
                lat: f.latitude,
                lng: f.longitude,
                area: f.area_feddan,
                irrigation: f.irrigation_type,
                products: farmProducts
            });
        });

        // Add company warehouses / facilities
        db.companies.forEach(c => {
            const state = db.states.find(s => s.id === c.state_id);
            locations.push({
                id: 'company_' + c.id,
                name: c.name + ' (المقر والمستودعات)',
                type: 'warehouse',
                company_name: c.name,
                lat: (state ? state.lat : 15.5) + (Math.random() * 0.05 - 0.025),
                lng: (state ? state.lng : 32.5) + (Math.random() * 0.05 - 0.025),
                address: c.address,
                products: db.products.filter(p => p.company_id === c.id && p.status === 'approved')
            });
        });

        return { success: true, data: locations };
    }

    // Reports Generation
    async generateReport(type) {
        const db = this.getDB();
        let title = '';
        let headers = [];
        let rows = [];

        if (type === 'inventory') {
            title = 'تقرير المخزون الزراعي الوطني الشامل';
            headers = ['اسم المحصول', 'المنشأة الموردة', 'المستودع', 'المخزون المتوفر', 'حد الأمان', 'الحالة', 'تاريخ التحديث'];
            rows = db.products.map(p => [
                p.name,
                p.company_name,
                p.warehouse || 'المستودع الرئيسي',
                `${p.quantity} ${p.unit}`,
                `${p.min_threshold || 100} ${p.unit}`,
                (p.quantity <= (p.min_threshold || 100)) ? 'منخفض / تنبيه عاجل' : 'آمن ومستقر',
                p.created_at
            ]);
        } else if (type === 'production') {
            title = 'تقرير سجلات الإنتاج والحصاد الزراعي';
            headers = ['المزرعة', 'الولاية', 'المحصول', 'الكمية المنتجة', 'المساحة المزروعة', 'نوع الري', 'تاريخ الحصاد'];
            rows = db.farms.map((f, idx) => {
                const p = db.products[idx % db.products.length];
                const state = db.states.find(s => s.id === f.state_id);
                return [
                    f.name,
                    state ? state.name : 'غير محدد',
                    p ? p.name : 'حبوب منوعة',
                    `${(f.area_feddan * 0.75).toFixed(0)} طن`,
                    `${f.area_feddan} فدان`,
                    f.irrigation_type,
                    p ? p.harvest_date : '2026-07-01'
                ];
            });
        } else if (type === 'prices') {
            title = 'تقرير مؤشرات الأسعار الزراعية والأسعار الاسترشادية';
            headers = ['المحصول', 'متوسط السعر', 'أقل سعر', 'أعلى سعر', 'السعر الاسترشادي', 'نسبة التغير', 'حالة السوق'];
            rows = db.priceIndexes.map(pi => [
                pi.crop_name,
                `${pi.avg} ج.س`,
                `${pi.min} ج.س`,
                `${pi.max} ج.س`,
                `${pi.ref} ج.س`,
                `${pi.change > 0 ? '+' : ''}${pi.change}%`,
                pi.state
            ]);
        } else if (type === 'quality') {
            title = 'تقرير شهادات الجودة والمطابقة والاعتماد';
            headers = ['رقم الشهادة', 'المحصول', 'الشركة', 'نوع الشهادة', 'حالة الاعتماد', 'المواصفة'];
            rows = db.products.map(p => [
                p.cert_number || 'CERT-2026-001',
                p.name,
                p.company_name,
                p.cert_type || 'شهادة مطابقة',
                p.cert_status === 'approved' ? 'معتمدة' : (p.cert_status === 'rejected' ? 'مرفوضة' : 'قيد المراجعة'),
                'الهيئة العامة للمواصفات والمقاييس'
            ]);
        } else {
            title = 'سجل المنشآت والشركات والمزارع المسجلة';
            headers = ['اسم المنشأة', 'السجل التجاري', 'الولاية', 'عدد المزارع', 'المنتجات المسجلة', 'رقم الهاتف'];
            rows = db.companies.map(c => {
                const state = db.states.find(s => s.id === c.state_id);
                return [
                    c.name,
                    c.commercial_register,
                    state ? state.name : 'غير محدد',
                    c.farms_count || 1,
                    c.products_count || 3,
                    c.phone
                ];
            });
        }

        return {
            success: true,
            title,
            type,
            headers,
            rows,
            generated_at: new Date().toLocaleString('ar-EG')
        };
    }

    // Notifications
    async getNotifications() {
        const db = this.getDB();
        const user = this.getCurrentUser();
        const list = db.notifications || [];
        const unreadCount = list.filter(n => !n.is_read).length;
        return { success: true, data: list, unread_count: unreadCount };
    }

    async markNotificationRead(id) {
        const db = this.getDB();
        const notif = db.notifications.find(n => n.id == id);
        if (notif) notif.is_read = true;
        this.saveDB(db);
        return { success: true };
    }
}

window.agriApi = new AgriAPI();
