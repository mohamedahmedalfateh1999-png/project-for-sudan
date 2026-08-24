-- ==========================================================
-- المنصة الوطنية لتتبع وربط المنتجات الزراعية
-- National Platform for Agricultural Products Tracking and Linking
-- Full Database Schema & Initial Dataset (MySQL 8.0+)
-- ==========================================================

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS quote_requests;
DROP TABLE IF EXISTS locations;
DROP TABLE IF EXISTS quality_certificates;
DROP TABLE IF EXISTS prices;
DROP TABLE IF EXISTS inventory;
DROP TABLE IF EXISTS production_records;
DROP TABLE IF EXISTS price_indexes;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS farms;
DROP TABLE IF EXISTS companies;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS cities;
DROP TABLE IF EXISTS states;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. States Table
CREATE TABLE states (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(191) NOT NULL,
    code VARCHAR(10) NULL,
    latitude DECIMAL(10, 7) NULL,
    longitude DECIMAL(10, 7) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Cities Table
CREATE TABLE cities (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    state_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(191) NOT NULL,
    latitude DECIMAL(10, 7) NULL,
    longitude DECIMAL(10, 7) NULL,
    FOREIGN KEY (state_id) REFERENCES states(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Users Table
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(191) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('ministry_admin', 'company', 'farm_owner', 'buyer') DEFAULT 'buyer',
    phone VARCHAR(50) NULL,
    status ENUM('active', 'pending', 'suspended') DEFAULT 'active',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Companies Table
CREATE TABLE companies (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    name VARCHAR(191) NOT NULL,
    commercial_register VARCHAR(100) NULL,
    description TEXT NULL,
    phone VARCHAR(50) NULL,
    email VARCHAR(191) NULL,
    address VARCHAR(255) NULL,
    state_id BIGINT UNSIGNED NULL,
    city_id BIGINT UNSIGNED NULL,
    status ENUM('active', 'pending', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (state_id) REFERENCES states(id) ON DELETE SET NULL,
    FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Farms Table
CREATE TABLE farms (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(191) NOT NULL,
    state_id BIGINT UNSIGNED NULL,
    city_id BIGINT UNSIGNED NULL,
    latitude DECIMAL(10, 7) NULL,
    longitude DECIMAL(10, 7) NULL,
    area_feddan DECIMAL(10, 2) DEFAULT 0.00,
    irrigation_type VARCHAR(100) NULL,
    description TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
    FOREIGN KEY (state_id) REFERENCES states(id) ON DELETE SET NULL,
    FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Categories Table
CREATE TABLE categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(191) NOT NULL,
    slug VARCHAR(191) NOT NULL UNIQUE,
    icon VARCHAR(100) NULL,
    description TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Products Table
CREATE TABLE products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id BIGINT UNSIGNED NOT NULL,
    farm_id BIGINT UNSIGNED NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(191) NOT NULL,
    description TEXT NULL,
    quality ENUM('درجة أولى', 'صادر', 'استهلاك محلي') DEFAULT 'درجة أولى',
    quantity DECIMAL(12, 2) DEFAULT 0.00,
    unit VARCHAR(50) DEFAULT 'طن',
    price DECIMAL(12, 2) NOT NULL,
    reference_price DECIMAL(12, 2) NULL,
    image VARCHAR(255) NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    rejection_reason TEXT NULL,
    harvest_date DATE NULL,
    state_id BIGINT UNSIGNED NULL,
    city_id BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
    FOREIGN KEY (farm_id) REFERENCES farms(id) ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    FOREIGN KEY (state_id) REFERENCES states(id) ON DELETE SET NULL,
    FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Inventory Table
CREATE TABLE inventory (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    warehouse_name VARCHAR(191) NULL,
    quantity DECIMAL(12, 2) DEFAULT 0.00,
    minimum_threshold DECIMAL(12, 2) DEFAULT 50.00,
    last_updated TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Prices Table
CREATE TABLE prices (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    price DECIMAL(12, 2) NOT NULL,
    reference_price DECIMAL(12, 2) NULL,
    date DATE NOT NULL,
    note VARCHAR(255) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Quality Certificates Table
CREATE TABLE quality_certificates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    certificate_number VARCHAR(191) NOT NULL,
    issuing_authority VARCHAR(191) NULL,
    quality_type VARCHAR(191) NOT NULL,
    file VARCHAR(255) NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    rejection_reason TEXT NULL,
    approved_by BIGINT UNSIGNED NULL,
    approved_at TIMESTAMP NULL,
    expires_at DATE NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Locations Table
CREATE TABLE locations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id BIGINT UNSIGNED NULL,
    farm_id BIGINT UNSIGNED NULL,
    warehouse_name VARCHAR(191) NULL,
    type VARCHAR(50) DEFAULT 'farm',
    latitude DECIMAL(10, 7) NOT NULL,
    longitude DECIMAL(10, 7) NOT NULL,
    address VARCHAR(255) NULL,
    state_id BIGINT UNSIGNED NULL,
    city_id BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
    FOREIGN KEY (farm_id) REFERENCES farms(id) ON DELETE CASCADE,
    FOREIGN KEY (state_id) REFERENCES states(id) ON DELETE SET NULL,
    FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Quote Requests Table
CREATE TABLE quote_requests (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    buyer_id BIGINT UNSIGNED NULL,
    company_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    buyer_name VARCHAR(191) NOT NULL,
    buyer_phone VARCHAR(50) NULL,
    buyer_email VARCHAR(191) NULL,
    requested_quantity DECIMAL(12, 2) NOT NULL,
    target_price DECIMAL(12, 2) NULL,
    delivery_location VARCHAR(255) NULL,
    delivery_date DATE NULL,
    message TEXT NULL,
    supplier_response TEXT NULL,
    quoted_price DECIMAL(12, 2) NULL,
    status ENUM('pending', 'responded', 'accepted', 'rejected', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Production Records Table
CREATE TABLE production_records (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    farm_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NULL,
    quantity DECIMAL(12, 2) NOT NULL,
    unit VARCHAR(50) DEFAULT 'طن',
    production_date DATE NOT NULL,
    season VARCHAR(50) NULL,
    cultivated_area_feddan DECIMAL(10, 2) DEFAULT 0.00,
    notes TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (farm_id) REFERENCES farms(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Price Indexes Table
CREATE TABLE price_indexes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    crop_name VARCHAR(191) NOT NULL,
    category_id BIGINT UNSIGNED NULL,
    product_id BIGINT UNSIGNED NULL,
    average_price DECIMAL(12, 2) NOT NULL,
    minimum_price DECIMAL(12, 2) NOT NULL,
    maximum_price DECIMAL(12, 2) NOT NULL,
    reference_price DECIMAL(12, 2) NOT NULL,
    change_percentage DECIMAL(6, 2) DEFAULT 0.00,
    unit VARCHAR(50) DEFAULT 'طن',
    date DATE NOT NULL,
    market_state VARCHAR(50) DEFAULT 'مستقر',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Notifications Table
CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    title VARCHAR(191) NOT NULL,
    message TEXT NOT NULL,
    type VARCHAR(50) DEFAULT 'system',
    severity VARCHAR(20) DEFAULT 'info',
    related_entity_type VARCHAR(50) NULL,
    related_entity_id BIGINT UNSIGNED NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- Initial Seed Data
-- ==========================================================

INSERT INTO states (id, name, code, latitude, longitude) VALUES
(1, 'ولاية القضارف', 'GD', 14.0350, 35.3833),
(2, 'ولاية الجزيرة', 'GZ', 14.4000, 33.5167),
(3, 'ولاية الخرطوم', 'KH', 15.5007, 32.5599),
(4, 'ولاية نهر النيل', 'NR', 17.5833, 33.9667),
(5, 'ولاية كسلا', 'KS', 15.4500, 36.4000),
(6, 'ولاية شمال كردفان', 'NK', 13.1833, 30.2167),
(7, 'ولاية سنار', 'SN', 13.5500, 33.6000);

INSERT INTO cities (id, state_id, name, latitude, longitude) VALUES
(1, 1, 'القضارف (المركز)', 14.0350, 35.3833),
(2, 1, 'الفشقة', 14.1500, 35.8000),
(3, 1, 'الرهد', 13.6167, 34.6167),
(4, 2, 'ود مدني', 14.4000, 33.5167),
(5, 2, 'المناقل', 14.2500, 32.9833),
(6, 3, 'الخرطوم بحري', 15.6500, 32.5333),
(7, 3, 'أم درمان', 15.6500, 32.4833),
(8, 4, 'الدامر', 17.5833, 33.9667),
(9, 4, 'عطبرة', 17.7000, 33.9833),
(10, 4, 'شندي', 16.6833, 33.4333),
(11, 5, 'كسلا (المركز)', 15.4500, 36.4000),
(12, 6, 'الأبيض', 13.1833, 30.2167),
(13, 6, 'أم روابة', 12.9000, 31.2167);

-- Passwords are hashed 'password123'
INSERT INTO users (id, name, email, password, role, phone, status) VALUES
(1, 'د. عثمان البدري - مشرف الوزارة', 'admin@moa.gov.sd', '$2y$12$6/7aE7fV59v8GvjX6s5c0eZ5eB98gD3W6B1bQ5eJ9C6vU9L8W3Cq.', 'ministry_admin', '+249912345678', 'active'),
(2, 'م. طارق المهدي - شركة الرواد', 'info@alrowad-agri.com', '$2y$12$6/7aE7fV59v8GvjX6s5c0eZ5eB98gD3W6B1bQ5eJ9C6vU9L8W3Cq.', 'company', '+249912001122', 'active'),
(3, 'مزارع وادي النيل للإنتاج الحديث', 'contact@nilefarms.sd', '$2y$12$6/7aE7fV59v8GvjX6s5c0eZ5eB98gD3W6B1bQ5eJ9C6vU9L8W3Cq.', 'farm_owner', '+249912998877', 'active'),
(4, 'شركة مطاحن الغلال (المشتري)', 'purchasing@sudanmills.com', '$2y$12$6/7aE7fV59v8GvjX6s5c0eZ5eB98gD3W6B1bQ5eJ9C6vU9L8W3Cq.', 'buyer', '+249911445566', 'active');

INSERT INTO categories (id, name, slug, icon, description) VALUES
(1, 'حبوب وبقوليات', 'grains-pulses', 'fa-wheat-awn', 'القمح، الذرة، الفول، والعدس'),
(2, 'محاصيل زيتية ونقدية', 'oilseeds-cash-crops', 'fa-seedling', 'السمسم، الفول السوداني، زهرة الشمس'),
(3, 'صمغ وغابات', 'gum-forestry', 'fa-tree', 'الصمغ العربي الهشاب والطلح'),
(4, 'خضروات وبستانيات', 'vegetables', 'fa-carrot', 'البصل، الطماطم، البطاطس، البقوليات الخضراء'),
(5, 'فواكه وتمور', 'fruits-dates', 'fa-apple-whole', 'المانجو، الموز، الحمضيات، والتمور الجافة والرطبة'),
(6, 'أعلاف وإنتاج حيواني', 'fodder', 'fa-leaf', 'البرسيم، الرودس، الذرة العلفية');

INSERT INTO companies (id, user_id, name, commercial_register, description, phone, email, address, state_id, city_id, status) VALUES
(1, 2, 'شركة الرواد الزراعية المتطورة', 'CR-2024-8849', 'شركة رائدة متخصصة في إنتاج وتصدير المحاصيل الزيتية والصمغ العربي والحبوب بمعايير الجودة العالمية.', '+249912001122', 'info@alrowad-agri.com', 'المنطقة الصناعية، القضارف', 1, 1, 'active'),
(2, 3, 'مزارع وادي النيل للإنتاج والتسويق الزراعي', 'CR-2023-4412', 'مجمع زراعي متكامل لإنتاج القمح والخضروات المحمية والفواكه بأحدث تقنيات الري.', '+249912998877', 'contact@nilefarms.sd', 'مشروع الأمن الغذائي، الدامر', 4, 8, 'active');

INSERT INTO farms (id, company_id, name, state_id, city_id, latitude, longitude, area_feddan, irrigation_type, description) VALUES
(1, 1, 'مزرعة الرواد الكبرى - قطاع الفشقة', 1, 2, 14.1500, 35.8000, 12500.00, 'مطري آلي حديث', 'مزرعة إنتاج السمسم الأبيض النقاوي والذرة والفتريتة.'),
(2, 2, 'مزارع الواحة للقمح والخضر - الدامر', 4, 8, 17.5833, 33.9667, 6000.00, 'ري محوري من النيل', 'إنتاج القمح المحسن صنف إمام ومحصول البصل الممتاز للتصدير.'),
(3, 1, 'غابات الهشاب النموذجية - أم روابة', 6, 13, 12.9000, 31.2167, 8000.00, 'طبيعي ومطري', 'غابات لإنتاج الصمغ العربي الهشاب العضوي النقي.'),
(4, 2, 'بساتين القاش للمانجو والموز - كسلا', 5, 11, 15.4500, 36.4000, 2400.00, 'ري فيضي وبالتنقيط', 'إنتاج المانجو التومي الفاخر والبصل الأبيض المميز.');

INSERT INTO products (id, company_id, farm_id, category_id, name, description, quality, quantity, unit, price, reference_price, image, status, harvest_date, state_id, city_id) VALUES
(1, 1, 1, 2, 'السمسم الأبيض النقاوي (صادر)', 'سمسم أبيض سوداني نقاوة 99.9% مجهز للتصدير، خالي من الشوائب ومطابق لأعلى المواصفات القياسية.', 'صادر', 1200.00, 'طن', 2450.00, 2400.00, 'https://images.unsplash.com/photo-1598965675045-45c5e72c7d05?auto=format&fit=crop&w=800&q=80', 'approved', '2026-07-15', 1, 1),
(2, 1, 3, 3, 'الصمغ العربي الهشاب النقي درجة أولى', 'صمغ عربي طبيعي عضوي 100% مستخلص من أشجار الهشاب بكردفان للصناعات الدوائية والغذائية.', 'صادر', 850.00, 'طن', 3800.00, 3750.00, 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80', 'approved', '2026-06-20', 6, 13),
(3, 2, 2, 1, 'قمح صلب عالي البروتين (صنف إمام)', 'قمح محلي عالي الجودة بنسبة بروتين تفوق 13.5%، رطوبة منخفضة، مناسب لأرقى المخابز.', 'درجة أولى', 3200.00, 'طن', 620.00, 600.00, 'https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?auto=format&fit=crop&w=800&q=80', 'approved', '2026-05-10', 4, 8),
(4, 1, 1, 1, 'الذرة الرفيعة الفتريتة البيضاء', 'ذرة فتريتة ممتازة مخصصة للأمن الغذائي الوطني وصناعة النشا والأغذية.', 'استهلاك محلي', 5400.00, 'طن', 450.00, 460.00, 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=800&q=80', 'approved', '2026-04-28', 1, 1),
(5, 1, 1, 2, 'فول سوداني مقشور نخب أول (نقاوي)', 'فول سوداني خالي تماماً من الأفلاتوكسين، حبات كبيرة متجانسة الحجم مخصصة لمعاصر الزيوت والتصدير.', 'درجة أولى', 1950.00, 'طن', 1480.00, 1450.00, 'https://images.unsplash.com/photo-1567493263481-e2e0dfcb64a2?auto=format&fit=crop&w=800&q=80', 'approved', '2026-07-02', 1, 2),
(6, 2, 2, 4, 'بصل أحمر محسن للتخزين والتصدير', 'بصل أحمر ذو قشرة صلبة وقابلية تخزين تمتد لأكثر من 8 أشهر، معبأ بشباك تهوية 25 كجم.', 'درجة أولى', 950.00, 'طن', 520.00, 500.00, 'https://images.unsplash.com/photo-1508747703725-719777637510?auto=format&fit=crop&w=800&q=80', 'approved', '2026-06-12', 4, 8),
(7, 2, 4, 5, 'مانجو تومي فاخرة (صادر محمي)', 'ثمار مانجو تومي خالية من ذبابة الفاكهة، معالجة بالماء الساخن ومغلفة بكراتين تصدير 4 كجم.', 'صادر', 380.00, 'طن', 1900.00, 1850.00, 'https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=800&q=80', 'approved', '2026-08-01', 5, 11),
(8, 2, 2, 5, 'تمور بركاوي فاخرة جافة', 'تمور بركاوي منتقاة من نخيل نهر النيل، غنية بالعناصر الغذائية ومحفوظة بمستودعات مبردة.', 'درجة أولى', 450.00, 'طن', 1350.00, 1300.00, 'https://images.unsplash.com/photo-1596797882870-8c33deeac224?auto=format&fit=crop&w=800&q=80', 'approved', '2026-05-18', 4, 10),
(9, 1, 1, 2, 'فول صويا غير معدل وراثياً (Non-GMO)', 'فول صويا طبيعي غني بالبروتين والزيوت النباتية مخصص لصناعة الأعلاف وعصر الزيوت النباتية.', 'درجة أولى', 620.00, 'طن', 1100.00, 1120.00, 'https://images.unsplash.com/photo-1599599810769-bcde5a160d32?auto=format&fit=crop&w=800&q=80', 'pending', '2026-08-10', 1, 3),
(10, 2, 2, 4, 'طماطم بيوت محمية نخب أول', 'طماطم صلبة متجانسة النضج مزروعة تحت البيوت المحمية، خالية من متبقيات المبيدات.', 'استهلاك محلي', 120.00, 'طن', 680.00, 700.00, 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?auto=format&fit=crop&w=800&q=80', 'pending', '2026-08-18', 4, 9);

INSERT INTO inventory (id, product_id, warehouse_name, quantity, minimum_threshold) VALUES
(1, 1, 'صوامع القضارف المركزية', 1200.00, 200.00),
(2, 2, 'مستودعات الأبيض اللوجستية', 850.00, 150.00),
(3, 3, 'صوامع الدامر الاستراتيجية', 3200.00, 500.00),
(4, 4, 'صوامع الرهد', 5400.00, 800.00),
(5, 5, 'مستودعات الفشقة', 1950.00, 300.00),
(6, 6, 'مخازن الدامر المبردة', 950.00, 150.00),
(7, 7, 'محطة التبريد بكسلا', 380.00, 80.00),
(8, 8, 'مستودع تمور بربر', 450.00, 90.00),
(9, 9, 'صوامع الرواد', 620.00, 100.00),
(10, 10, 'مستودع الخضر بعطبرة', 120.00, 30.00);

INSERT INTO quality_certificates (id, product_id, certificate_number, issuing_authority, quality_type, file, status, approved_by, approved_at, expires_at) VALUES
(1, 1, 'SS-EXP-2026-901', 'الهيئة العامة للرقابة والمواصفات', 'صادر موثق', 'certs/ss_exp_901.pdf', 'approved', 1, '2026-08-15 10:00:00', '2027-08-15'),
(2, 2, 'GUM-ORG-2026-332', 'هيئة الزراعة العضوية الدولية ISO', 'عضوي معتمد (ISO 22000)', 'certs/gum_org_332.pdf', 'approved', 1, '2026-08-16 11:30:00', '2027-08-16'),
(3, 3, 'WHT-2026-8871', 'المختبر المركزي للحبوب والرقابة', 'شهادة فحص نقاوة وجودة', 'certs/wht_8871.pdf', 'approved', 1, '2026-08-18 09:15:00', '2027-08-18'),
(4, 7, 'MNG-2026-102', 'إدارة وقاية النباتات والحجر الزراعي', 'Global G.A.P ومعالجة حرارية', 'certs/mng_102.pdf', 'approved', 1, '2026-08-19 14:00:00', '2027-08-19'),
(5, 9, 'SOY-2026-118', 'مركز الفحص الوراثي والمطابقة', 'شهادة فحص وراثي Non-GMO', 'certs/soy_118.pdf', 'pending', NULL, NULL, '2027-08-20');

INSERT INTO locations (id, company_id, farm_id, warehouse_name, type, latitude, longitude, address, state_id, city_id) VALUES
(1, 1, 1, 'صوامع الرواد المركزية - القضارف', 'warehouse', 14.0350, 35.3833, 'المنطقة الصناعية الكبرى، القضارف', 1, 1),
(2, 1, 3, 'مركز تجميع صمغ الهشاب - أم روابة', 'farm', 12.9000, 31.2167, 'طريق الصادرات الرئيسي، أم روابة', 6, 13),
(3, 2, 2, 'مستودعات وادي النيل للحبوب - الدامر', 'warehouse', 17.5833, 33.9667, 'مشروع الأمن الغذائي، الدامر', 4, 8),
(4, 2, 4, 'محطة الفرز والتعبئة للتصدير - كسلا', 'farm', 15.4500, 36.4000, 'ضفاف نهر القاش، كسلا', 5, 11);

INSERT INTO price_indexes (id, crop_name, category_id, product_id, average_price, minimum_price, maximum_price, reference_price, change_percentage, unit, date, market_state) VALUES
(1, 'السمسم الأبيض (طن)', 2, 1, 2450.00, 2350.00, 2580.00, 2400.00, 2.10, 'طن', '2026-08-24', 'صاعد'),
(2, 'الصمغ العربي الهشاب (طن)', 3, 2, 3800.00, 3650.00, 4100.00, 3750.00, 1.35, 'طن', '2026-08-24', 'صاعد'),
(3, 'القمح الصلب (طن)', 1, 3, 620.00, 590.00, 650.00, 600.00, -0.80, 'طن', '2026-08-24', 'مستقر'),
(4, 'الذرة الرفيعة الفتريتة (طن)', 1, 4, 450.00, 420.00, 475.00, 460.00, -1.20, 'طن', '2026-08-24', 'هابط'),
(5, 'الفول السوداني النقاوي (طن)', 2, 5, 1480.00, 1410.00, 1540.00, 1450.00, 3.20, 'طن', '2026-08-24', 'صاعد'),
(6, 'البصل الأحمر المحسن (طن)', 4, 6, 520.00, 480.00, 580.00, 500.00, 4.50, 'طن', '2026-08-24', 'صاعد'),
(7, 'المانجو التومي صادر (طن)', 5, 7, 1900.00, 1800.00, 2100.00, 1850.00, 0.00, 'طن', '2026-08-24', 'مستقر');

INSERT INTO quote_requests (id, buyer_id, company_id, product_id, buyer_name, buyer_phone, buyer_email, requested_quantity, target_price, delivery_location, delivery_date, message, supplier_response, quoted_price, status) VALUES
(1, 4, 1, 1, 'شركة مطاحن الغلال والمواد الغذائية', '+249911445566', 'purchasing@sudanmills.com', 250.00, 2400.00, 'صوامع ومستودعات بحري، الخرطوم', '2026-09-15', 'نطلب عرض سعر معتمد لتوريد 250 طن سمسم أبيض نخب أول مع شهادة الفحص ونتائج التحليل المخبري.', 'تم قبول الطلب المبدئي وجاهزون للتوريد بالسعر الموضح مع توفير كافة شهادات الجودة المطلوبة.', 2420.00, 'responded');

INSERT INTO notifications (id, user_id, title, message, type, severity, is_read) VALUES
(1, 1, 'تنبيه نقص متوقع في محصول القمح', 'انخفض المخزون المتاح من القمح في ولاية نهر النيل بنسبة 18% مقارنة بمتوسط الاستهلاك الشهري.', 'shortage_alert', 'warning', 0),
(2, 1, 'منتجات جديدة تنتظر اعتماد المشرف', 'قامت شركة الرواد ومزارع وادي النيل بتقديم 2 منتجات وشهادات جودة جديدة بانتظار المراجعة والاعتماد.', 'product_approval', 'info', 0),
(3, 2, 'طلب عرض سعر جديد وارد', 'ورد طلب عرض سعر جديد من شركة مطاحن الغلال لكمية 250 طن من السمسم الأبيض.', 'quote_request', 'success', 0);
