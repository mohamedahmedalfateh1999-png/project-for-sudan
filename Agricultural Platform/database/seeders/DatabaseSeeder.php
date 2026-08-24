<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\State;
use App\Models\City;
use App\Models\Company;
use App\Models\Farm;
use App\Models\Category;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\Price;
use App\Models\QualityCertificate;
use App\Models\Location;
use App\Models\QuoteRequest;
use App\Models\Notification;
use App\Models\ProductionRecord;
use App\Models\PriceIndex;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. States & Cities
        $statesData = [
            [
                'name' => 'ولاية القضارف',
                'code' => 'GD',
                'lat' => 14.0350,
                'lng' => 35.3833,
                'cities' => [
                    ['name' => 'القضارف (المركز)', 'lat' => 14.0350, 'lng' => 35.3833],
                    ['name' => 'الفشقة', 'lat' => 14.1500, 'lng' => 35.8000],
                    ['name' => 'الرهد', 'lat' => 13.6167, 'lng' => 34.6167],
                    ['name' => 'قلع النحل', 'lat' => 13.6833, 'lng' => 34.9500],
                ]
            ],
            [
                'name' => 'ولاية الجزيرة',
                'code' => 'GZ',
                'lat' => 14.4000,
                'lng' => 33.5167,
                'cities' => [
                    ['name' => 'ود مدني', 'lat' => 14.4000, 'lng' => 33.5167],
                    ['name' => 'المناقل', 'lat' => 14.2500, 'lng' => 32.9833],
                    ['name' => 'الحصاحيصا', 'lat' => 14.7333, 'lng' => 33.3000],
                    ['name' => 'بركات', 'lat' => 14.3167, 'lng' => 33.5333],
                ]
            ],
            [
                'name' => 'ولاية الخرطوم',
                'code' => 'KH',
                'lat' => 15.5007,
                'lng' => 32.5599,
                'cities' => [
                    ['name' => 'الخرطوم بحري', 'lat' => 15.6500, 'lng' => 32.5333],
                    ['name' => 'أم درمان', 'lat' => 15.6500, 'lng' => 32.4833],
                    ['name' => 'شرق النيل', 'lat' => 15.6000, 'lng' => 32.6167],
                ]
            ],
            [
                'name' => 'ولاية نهر النيل',
                'code' => 'NR',
                'lat' => 17.5833,
                'lng' => 33.9667,
                'cities' => [
                    ['name' => 'الدامر', 'lat' => 17.5833, 'lng' => 33.9667],
                    ['name' => 'عطبرة', 'lat' => 17.7000, 'lng' => 33.9833],
                    ['name' => 'شندي', 'lat' => 16.6833, 'lng' => 33.4333],
                    ['name' => 'بربر', 'lat' => 18.0167, 'lng' => 33.9833],
                ]
            ],
            [
                'name' => 'ولاية كسلا',
                'code' => 'KS',
                'lat' => 15.4500,
                'lng' => 36.4000,
                'cities' => [
                    ['name' => 'كسلا (المركز)', 'lat' => 15.4500, 'lng' => 36.4000],
                    ['name' => 'حلفا الجديدة', 'lat' => 15.3333, 'lng' => 35.6000],
                    ['name' => 'خشم القربة', 'lat' => 14.9667, 'lng' => 35.9000],
                ]
            ],
            [
                'name' => 'ولاية شمال كردفان',
                'code' => 'NK',
                'lat' => 13.1833,
                'lng' => 30.2167,
                'cities' => [
                    ['name' => 'الأبيض', 'lat' => 13.1833, 'lng' => 30.2167],
                    ['name' => 'أم روابة', 'lat' => 12.9000, 'lng' => 31.2167],
                    ['name' => 'الرهد أبو دكنة', 'lat' => 12.7167, 'lng' => 30.6500],
                ]
            ],
            [
                'name' => 'ولاية سنار',
                'code' => 'SN',
                'lat' => 13.5500,
                'lng' => 33.6000,
                'cities' => [
                    ['name' => 'سنجة', 'lat' => 13.1500, 'lng' => 33.9333],
                    ['name' => 'سنار المدينة', 'lat' => 13.5500, 'lng' => 33.6000],
                    ['name' => 'الدندر', 'lat' => 13.3167, 'lng' => 34.3167],
                ]
            ],
        ];

        $stateModels = [];
        $cityModels = [];

        foreach ($statesData as $sData) {
            $state = State::create([
                'name' => $sData['name'],
                'code' => $sData['code'],
                'latitude' => $sData['lat'],
                'longitude' => $sData['lng'],
            ]);
            $stateModels[$sData['name']] = $state;

            foreach ($sData['cities'] as $cData) {
                $city = City::create([
                    'state_id' => $state->id,
                    'name' => $cData['name'],
                    'latitude' => $cData['lat'],
                    'longitude' => $cData['lng'],
                ]);
                $cityModels[$cData['name']] = $city;
            }
        }

        // 2. Users
        $admin = User::create([
            'name' => 'د. عثمان البدري - مشرف الوزارة',
            'email' => 'admin@moa.gov.sd',
            'password' => Hash::make('password123'),
            'role' => 'ministry_admin',
            'phone' => '+249912345678',
            'status' => 'active',
        ]);

        $companyUser1 = User::create([
            'name' => 'م. طارق المهدي - شركة الرواد الزراعية',
            'email' => 'info@alrowad-agri.com',
            'password' => Hash::make('password123'),
            'role' => 'company',
            'phone' => '+249912001122',
            'status' => 'active',
        ]);

        $companyUser2 = User::create([
            'name' => 'مزارع وادي النيل للإنتاج الحديث',
            'email' => 'contact@nilefarms.sd',
            'password' => Hash::make('password123'),
            'role' => 'farm_owner',
            'phone' => '+249912998877',
            'status' => 'active',
        ]);

        $buyerUser = User::create([
            'name' => 'شركة مطاحن الغلال والمواد الغذائية (المشتري)',
            'email' => 'purchasing@sudanmills.com',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
            'phone' => '+249911445566',
            'status' => 'active',
        ]);

        // 3. Categories
        $categories = [
            ['name' => 'حبوب وبقوليات', 'slug' => 'grains-pulses', 'icon' => 'fa-wheat-awn', 'description' => 'القمح، الذرة، الفول، والعدس'],
            ['name' => 'محاصيل زيتية ونقدية', 'slug' => 'oilseeds-cash-crops', 'icon' => 'fa-seedling', 'description' => 'السمسم، الفول السوداني، زهرة الشمس'],
            ['name' => 'صمغ وغابات', 'slug' => 'gum-forestry', 'icon' => 'fa-tree', 'description' => 'الصمغ العربي الهشاب والطلح'],
            ['name' => 'خضروات وبستانيات', 'slug' => 'vegetables', 'icon' => 'fa-carrot', 'description' => 'البصل، الطماطم، البطاطس، البقوليات الخضراء'],
            ['name' => 'فواكه وتمور', 'slug' => 'fruits-dates', 'icon' => 'fa-apple-whole', 'description' => 'المانجو، الموز، الحمضيات، والتمور الجافة والرطبة'],
            ['name' => 'أعلاف وإنتاج حيواني', 'slug' => 'fodder', 'icon' => 'fa-leaf', 'description' => 'البرسيم، الرودس، الذرة العلفية'],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[$cat['name']] = Category::create($cat);
        }

        // 4. Companies & Farms
        $company1 = Company::create([
            'user_id' => $companyUser1->id,
            'name' => 'شركة الرواد الزراعية المتطورة',
            'commercial_register' => 'CR-2024-8849',
            'description' => 'شركة رائدة متخصصة في إنتاج وتصدير المحاصيل الزيتية والصمغ العربي والحبوب بمعايير الجودة العالمية.',
            'phone' => '+249912001122',
            'email' => 'info@alrowad-agri.com',
            'address' => 'المنطقة الصناعية، القضارف',
            'state_id' => $stateModels['ولاية القضارف']->id,
            'city_id' => $cityModels['القضارف (المركز)']->id,
            'status' => 'active',
        ]);

        $company2 = Company::create([
            'user_id' => $companyUser2->id,
            'name' => 'مزارع وادي النيل للإنتاج والتسويق الزراعي',
            'commercial_register' => 'CR-2023-4412',
            'description' => 'مجمع زراعي متكامل لإنتاج القمح والخضروات المحمية والفواكه بأحدث تقنيات الري المحوري والتنقيط.',
            'phone' => '+249912998877',
            'email' => 'contact@nilefarms.sd',
            'address' => 'مشروع الأمن الغذائي، الدامر',
            'state_id' => $stateModels['ولاية نهر النيل']->id,
            'city_id' => $cityModels['الدامر']->id,
            'status' => 'active',
        ]);

        $farm1 = Farm::create([
            'company_id' => $company1->id,
            'name' => 'مزرعة الرواد الكبرى - قطاع الفشقة',
            'state_id' => $stateModels['ولاية القضارف']->id,
            'city_id' => $cityModels['الفشقة']->id,
            'latitude' => 14.1500,
            'longitude' => 35.8000,
            'area_feddan' => 12500.00,
            'irrigation_type' => 'مطري آلي حديث',
            'description' => 'مزرعة إنتاج السمسم الأبيض النقاوي والذرة الرفيعة الفتريتة والفول السوداني.',
        ]);

        $farm2 = Farm::create([
            'company_id' => $company2->id,
            'name' => 'مزارع الواحة للقمح والخضر - الدامر',
            'state_id' => $stateModels['ولاية نهر النيل']->id,
            'city_id' => $cityModels['الدامر']->id,
            'latitude' => 17.5833,
            'longitude' => 33.9667,
            'area_feddan' => 6000.00,
            'irrigation_type' => 'ري محوري من النيل',
            'description' => 'إنتاج القمح المحسن صنف إمام ومصر-1 بالإضافة لمحصول البصل عالي الجودة للتصدير.',
        ]);

        $farm3 = Farm::create([
            'company_id' => $company1->id,
            'name' => 'غابات الهشاب النموذجية - أم روابة',
            'state_id' => $stateModels['ولاية شمال كردفان']->id,
            'city_id' => $cityModels['أم روابة']->id,
            'latitude' => 12.9000,
            'longitude' => 31.2167,
            'area_feddan' => 8000.00,
            'irrigation_type' => 'طبيعي ومطري',
            'description' => 'غابات لإنتاج الصمغ العربي الهشاب العضوي النقي المعتمد للتصدير.',
        ]);

        $farm4 = Farm::create([
            'company_id' => $company2->id,
            'name' => 'بساتين القاش للمانجو والموز - كسلا',
            'state_id' => $stateModels['ولاية كسلا']->id,
            'city_id' => $cityModels['كسلا (المركز)']->id,
            'latitude' => 15.4500,
            'longitude' => 36.4000,
            'area_feddan' => 2400.00,
            'irrigation_type' => 'ري فيضي وبساتين بالتنقيط',
            'description' => 'إنتاج المانجو التومي والفاخر والبصل الأبيض والكسلاوي المميز.',
        ]);

        // 5. Products, Inventory, Quality Certs, Prices
        $productsData = [
            [
                'name' => 'السمسم الأبيض النقاوي (صادر)',
                'company_id' => $company1->id,
                'farm_id' => $farm1->id,
                'category_id' => $catModels['محاصيل زيتية ونقدية']->id,
                'description' => 'سمسم أبيض سوداني نقاوة 99.9% مجهز للتصدير، خالي من الشوائب ومطابق لأعلى المواصفات القياسية العالمية.',
                'quality' => 'صادر',
                'quantity' => 1200.00,
                'unit' => 'طن',
                'price' => 2450.00,
                'reference_price' => 2400.00,
                'image' => 'https://images.unsplash.com/photo-1598965675045-45c5e72c7d05?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved',
                'harvest_date' => '2026-07-15',
                'state_id' => $stateModels['ولاية القضارف']->id,
                'city_id' => $cityModels['القضارف (المركز)']->id,
                'cert_type' => 'صادر موثق',
                'cert_num' => 'SS-EXP-2026-901',
                'min_thresh' => 200,
            ],
            [
                'name' => 'الصمغ العربي الهشاب النقي درجة أولى',
                'company_id' => $company1->id,
                'farm_id' => $farm3->id,
                'category_id' => $catModels['صمغ وغابات']->id,
                'description' => 'صمغ عربي طبيعي عضوي 100% مستخلص من أشجار الهشاب بكردفان، معالجة وفرز يدوي فائق النظافة للصناعات الدوائية والغذائية.',
                'quality' => 'صادر',
                'quantity' => 850.00,
                'unit' => 'طن',
                'price' => 3800.00,
                'reference_price' => 3750.00,
                'image' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved',
                'harvest_date' => '2026-06-20',
                'state_id' => $stateModels['ولاية شمال كردفان']->id,
                'city_id' => $cityModels['أم روابة']->id,
                'cert_type' => 'عضوي معتمد (ISO 22000)',
                'cert_num' => 'GUM-ORG-2026-332',
                'min_thresh' => 150,
            ],
            [
                'name' => 'قمح صلب عالي البروتين (صنف إمام)',
                'company_id' => $company2->id,
                'farm_id' => $farm2->id,
                'category_id' => $catModels['حبوب وبقوليات']->id,
                'description' => 'قمح محلي عالي الجودة بنسبة بروتين تفوق 13.5%، رطوبة منخفضة، مناسب لأرقى المخابز ومصانع المكرونة.',
                'quality' => 'درجة أولى',
                'quantity' => 3200.00,
                'unit' => 'طن',
                'price' => 620.00,
                'reference_price' => 600.00,
                'image' => 'https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved',
                'harvest_date' => '2026-05-10',
                'state_id' => $stateModels['ولاية نهر النيل']->id,
                'city_id' => $cityModels['الدامر']->id,
                'cert_type' => 'شهادة فحص نقاوة وجودة',
                'cert_num' => 'WHT-2026-8871',
                'min_thresh' => 500,
            ],
            [
                'name' => 'الذرة الرفيعة الفتريتة البيضاء',
                'company_id' => $company1->id,
                'farm_id' => $farm1->id,
                'category_id' => $catModels['حبوب وبقوليات']->id,
                'description' => 'ذرة فتريتة ممتازة مخصصة للأمن الغذائي الوطني وصناعة النشا والأغذية، مخزنة بصوامع القضارف الحديثة.',
                'quality' => 'استهلاك محلي',
                'quantity' => 5400.00,
                'unit' => 'طن',
                'price' => 450.00,
                'reference_price' => 460.00,
                'image' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved',
                'harvest_date' => '2026-04-28',
                'state_id' => $stateModels['ولاية القضارف']->id,
                'city_id' => $cityModels['القضارف (المركز)']->id,
                'cert_type' => 'مطابقة المواصفات القياسية',
                'cert_num' => 'SRG-2026-004',
                'min_thresh' => 800,
            ],
            [
                'name' => 'فول سوداني مقشور نخب أول (نقاوي)',
                'company_id' => $company1->id,
                'farm_id' => $farm1->id,
                'category_id' => $catModels['محاصيل زيتية ونقدية']->id,
                'description' => 'فول سوداني خالي تماماً من الأفلاتوكسين، حبات كبيرة متجانسة الحجم مخصصة لمعاصر الزيوت النقية والتصدير.',
                'quality' => 'درجة أولى',
                'quantity' => 1950.00,
                'unit' => 'طن',
                'price' => 1480.00,
                'reference_price' => 1450.00,
                'image' => 'https://images.unsplash.com/photo-1567493263481-e2e0dfcb64a2?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved',
                'harvest_date' => '2026-07-02',
                'state_id' => $stateModels['ولاية القضارف']->id,
                'city_id' => $cityModels['الفشقة']->id,
                'cert_type' => 'خالي من الأفلاتوكسين وصادر',
                'cert_num' => 'PNT-2026-559',
                'min_thresh' => 300,
            ],
            [
                'name' => 'بصل أحمر محسن للتخزين والتصدير',
                'company_id' => $company2->id,
                'farm_id' => $farm2->id,
                'category_id' => $catModels['خضروات وبستانيات']->id,
                'description' => 'بصل أحمر ذو قشرة صلبة وقابلية تخزين تمتد لأكثر من 8 أشهر، معبأ بشباك تهوية 25 كجم مخصصة للأسواق الإقليمية.',
                'quality' => 'درجة أولى',
                'quantity' => 950.00,
                'unit' => 'طن',
                'price' => 520.00,
                'reference_price' => 500.00,
                'image' => 'https://images.unsplash.com/photo-1508747703725-719777637510?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved',
                'harvest_date' => '2026-06-12',
                'state_id' => $stateModels['ولاية نهر النيل']->id,
                'city_id' => $cityModels['الدامر']->id,
                'cert_type' => 'شهادة فحص وقاية نباتات',
                'cert_num' => 'ONN-2026-778',
                'min_thresh' => 150,
            ],
            [
                'name' => 'مانجو تومي فاخرة (صادر محمي)',
                'company_id' => $company2->id,
                'farm_id' => $farm4->id,
                'category_id' => $catModels['فواكه وتمور']->id,
                'description' => 'ثمار مانجو تومي خالية من ذبابة الفاكهة، معالجة بالماء الساخن ومغلفة بكراتين تصدير 4 كجم وفق متطلبات الأسواق الخليجية والأوروبية.',
                'quality' => 'صادر',
                'quantity' => 380.00,
                'unit' => 'طن',
                'price' => 1900.00,
                'reference_price' => 1850.00,
                'image' => 'https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved',
                'harvest_date' => '2026-08-01',
                'state_id' => $stateModels['ولاية كسلا']->id,
                'city_id' => $cityModels['كسلا (المركز)']->id,
                'cert_type' => 'Global G.A.P ومعالجة حرارية',
                'cert_num' => 'MNG-2026-102',
                'min_thresh' => 80,
            ],
            [
                'name' => 'تمور بركاوي فاخرة جافة',
                'company_id' => $company2->id,
                'farm_id' => $farm2->id,
                'category_id' => $catModels['فواكه وتمور']->id,
                'description' => 'تمور بركاوي منتقاة من نخيل الولاية الشمالية ونهر النيل، غنية بالعناصر الغذائية ومحفوظة بمستودعات مبردة.',
                'quality' => 'درجة أولى',
                'quantity' => 450.00,
                'unit' => 'طن',
                'price' => 1350.00,
                'reference_price' => 1300.00,
                'image' => 'https://images.unsplash.com/photo-1596797882870-8c33deeac224?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved',
                'harvest_date' => '2026-05-18',
                'state_id' => $stateModels['ولاية نهر النيل']->id,
                'city_id' => $cityModels['بربر']->id,
                'cert_type' => 'شهادة الجودة والمقاييس',
                'cert_num' => 'DAT-2026-902',
                'min_thresh' => 90,
            ],
            [
                'name' => 'فول صويا غير معدل وراثياً (Non-GMO)',
                'company_id' => $company1->id,
                'farm_id' => $farm1->id,
                'category_id' => $catModels['محاصيل زيتية ونقدية']->id,
                'description' => 'فول صويا طبيعي غني بالبروتين والزيوت النباتية مخصص لصناعة الأعلاف وعصر الزيوت النباتية النقية.',
                'quality' => 'درجة أولى',
                'quantity' => 620.00,
                'unit' => 'طن',
                'price' => 1100.00,
                'reference_price' => 1120.00,
                'image' => 'https://images.unsplash.com/photo-1599599810769-bcde5a160d32?auto=format&fit=crop&w=800&q=80',
                'status' => 'pending', // Pending approval from ministry
                'harvest_date' => '2026-08-10',
                'state_id' => $stateModels['ولاية القضارف']->id,
                'city_id' => $cityModels['الرهد']->id,
                'cert_type' => 'شهادة فحص وراثي Non-GMO',
                'cert_num' => 'SOY-2026-118',
                'min_thresh' => 100,
            ],
            [
                'name' => 'طماطم بيوت محمية نخب أول',
                'company_id' => $company2->id,
                'farm_id' => $farm2->id,
                'category_id' => $catModels['خضروات وبستانيات']->id,
                'description' => 'طماطم صلبة متجانسة النضج مزروعة تحت البيوت المحمية، خالية من متبقيات المبيدات، مناسبة للأسواق الاستهلاكية الكبرى.',
                'quality' => 'استهلاك محلي',
                'quantity' => 120.00,
                'unit' => 'طن',
                'price' => 680.00,
                'reference_price' => 700.00,
                'image' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?auto=format&fit=crop&w=800&q=80',
                'status' => 'pending',
                'harvest_date' => '2026-08-18',
                'state_id' => $stateModels['ولاية نهر النيل']->id,
                'city_id' => $cityModels['عطبرة']->id,
                'cert_type' => 'شهادة خلو مبيدات',
                'cert_num' => 'TOM-2026-443',
                'min_thresh' => 30,
            ],
        ];

        foreach ($productsData as $pData) {
            $product = Product::create([
                'company_id' => $pData['company_id'],
                'farm_id' => $pData['farm_id'],
                'category_id' => $pData['category_id'],
                'name' => $pData['name'],
                'description' => $pData['description'],
                'quality' => $pData['quality'],
                'quantity' => $pData['quantity'],
                'unit' => $pData['unit'],
                'price' => $pData['price'],
                'reference_price' => $pData['reference_price'],
                'image' => $pData['image'],
                'status' => $pData['status'],
                'harvest_date' => $pData['harvest_date'],
                'state_id' => $pData['state_id'],
                'city_id' => $pData['city_id'],
            ]);

            // Inventory
            Inventory::create([
                'product_id' => $product->id,
                'warehouse_name' => 'صوامع ومستودعات المركز الرئيسي',
                'quantity' => $pData['quantity'],
                'minimum_threshold' => $pData['min_thresh'],
                'last_updated' => now(),
            ]);

            // Price history
            Price::create([
                'product_id' => $product->id,
                'price' => $pData['price'],
                'reference_price' => $pData['reference_price'],
                'date' => now()->toDateString(),
                'note' => 'تحديث الأسعار الأسبوعي المعتمد',
            ]);

            // Quality Certificate
            QualityCertificate::create([
                'product_id' => $product->id,
                'certificate_number' => $pData['cert_num'],
                'issuing_authority' => 'الهيئة العامة للرقابة على الصادرات والواردات والمواصفات',
                'quality_type' => $pData['cert_type'],
                'file' => 'certs/' . strtolower(str_replace(' ', '_', $pData['cert_num'])) . '.pdf',
                'status' => ($pData['status'] === 'approved') ? 'approved' : 'pending',
                'approved_by' => ($pData['status'] === 'approved') ? $admin->id : null,
                'approved_at' => ($pData['status'] === 'approved') ? now()->subDays(5) : null,
                'expires_at' => now()->addYear(),
            ]);

            // Production Record
            ProductionRecord::create([
                'farm_id' => $pData['farm_id'],
                'product_id' => $product->id,
                'quantity' => $pData['quantity'] * 1.25,
                'unit' => $pData['unit'],
                'production_date' => $pData['harvest_date'],
                'season' => 'موسم 2026',
                'cultivated_area_feddan' => 1500.00,
                'notes' => 'سجل الحصاد الفعلي والفرز النهائي.',
            ]);
        }

        // 6. Locations on Leaflet Map
        Location::create([
            'company_id' => $company1->id,
            'farm_id' => $farm1->id,
            'warehouse_name' => 'صوامع الرواد المركزية - القضارف',
            'type' => 'warehouse',
            'latitude' => 14.0350,
            'longitude' => 35.3833,
            'address' => 'المنطقة الصناعية الكبرى، القضارف',
            'state_id' => $stateModels['ولاية القضارف']->id,
            'city_id' => $cityModels['القضارف (المركز)']->id,
        ]);

        Location::create([
            'company_id' => $company1->id,
            'farm_id' => $farm3->id,
            'warehouse_name' => 'مركز تجميع صمغ الهشاب - أم روابة',
            'type' => 'farm',
            'latitude' => 12.9000,
            'longitude' => 31.2167,
            'address' => 'طريق الصادرات الرئيسي، أم روابة',
            'state_id' => $stateModels['ولاية شمال كردفان']->id,
            'city_id' => $cityModels['أم روابة']->id,
        ]);

        Location::create([
            'company_id' => $company2->id,
            'farm_id' => $farm2->id,
            'warehouse_name' => 'مستودعات وادي النيل للحبوب - الدامر',
            'type' => 'warehouse',
            'latitude' => 17.5833,
            'longitude' => 33.9667,
            'address' => 'مشروع الأمن الغذائي، الدامر',
            'state_id' => $stateModels['ولاية نهر النيل']->id,
            'city_id' => $cityModels['الدامر']->id,
        ]);

        Location::create([
            'company_id' => $company2->id,
            'farm_id' => $farm4->id,
            'warehouse_name' => 'محطة الفرز والتعبئة للتصدير - كسلا',
            'type' => 'farm',
            'latitude' => 15.4500,
            'longitude' => 36.4000,
            'address' => 'ضفاف نهر القاش، كسلا',
            'state_id' => $stateModels['ولاية كسلا']->id,
            'city_id' => $cityModels['كسلا (المركز)']->id,
        ]);

        // 7. Price Indexes
        $priceIndexesData = [
            ['crop_name' => 'السمسم الأبيض (طن)', 'avg' => 2450.00, 'min' => 2350.00, 'max' => 2580.00, 'ref' => 2400.00, 'chg' => 2.10, 'state' => 'صاعد'],
            ['crop_name' => 'الصمغ العربي الهشاب (طن)', 'avg' => 3800.00, 'min' => 3650.00, 'max' => 4100.00, 'ref' => 3750.00, 'chg' => 1.35, 'state' => 'صاعد'],
            ['crop_name' => 'القمح الصلب (طن)', 'avg' => 620.00, 'min' => 590.00, 'max' => 650.00, 'ref' => 600.00, 'chg' => -0.80, 'state' => 'مستقر'],
            ['crop_name' => 'الذرة الرفيعة الفتريتة (طن)', 'avg' => 450.00, 'min' => 420.00, 'max' => 475.00, 'ref' => 460.00, 'chg' => -1.20, 'state' => 'هابط'],
            ['crop_name' => 'الفول السوداني النقاوي (طن)', 'avg' => 1480.00, 'min' => 1410.00, 'max' => 1540.00, 'ref' => 1450.00, 'chg' => 3.20, 'state' => 'صاعد'],
            ['crop_name' => 'البصل الأحمر المحسن (طن)', 'avg' => 520.00, 'min' => 480.00, 'max' => 580.00, 'ref' => 500.00, 'chg' => 4.50, 'state' => 'صاعد'],
            ['crop_name' => 'المانجو التومي صادر (طن)', 'avg' => 1900.00, 'min' => 1800.00, 'max' => 2100.00, 'ref' => 1850.00, 'chg' => 0.00, 'state' => 'مستقر'],
        ];

        foreach ($priceIndexesData as $pi) {
            PriceIndex::create([
                'crop_name' => $pi['crop_name'],
                'average_price' => $pi['avg'],
                'minimum_price' => $pi['min'],
                'maximum_price' => $pi['max'],
                'reference_price' => $pi['ref'],
                'change_percentage' => $pi['chg'],
                'unit' => 'طن',
                'date' => now()->toDateString(),
                'market_state' => $pi['state'],
            ]);
        }

        // 8. Quote Requests
        $firstProduct = Product::first();
        QuoteRequest::create([
            'buyer_id' => $buyerUser->id,
            'company_id' => $company1->id,
            'product_id' => $firstProduct->id,
            'buyer_name' => 'شركة مطاحن الغلال والمواد الغذائية',
            'buyer_phone' => '+249911445566',
            'buyer_email' => 'purchasing@sudanmills.com',
            'requested_quantity' => 250.00,
            'target_price' => 2400.00,
            'delivery_location' => 'صوامع ومستودعات بحري، الخرطوم',
            'delivery_date' => now()->addDays(20)->toDateString(),
            'message' => 'نطلب عرض سعر معتمد لتوريد 250 طن سمسم أبيض نخب أول مع شهادة الفحص ونتائج التحليل المخبري.',
            'supplier_response' => 'تم قبول الطلب المبدئي وجاهزون للتوريد بالسعر الموضح مع توفير كافة شهادات الجودة المطلوبة.',
            'quoted_price' => 2420.00,
            'status' => 'responded',
        ]);

        // 9. Notifications
        Notification::create([
            'user_id' => $admin->id,
            'title' => 'تنبيه نقص متوقع في محصول القمح',
            'message' => 'انخفض المخزون المتاح من القمح في ولاية نهر النيل بنسبة 18% مقارنة بمتوسط الاستهلاك الشهري.',
            'type' => 'shortage_alert',
            'severity' => 'warning',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $admin->id,
            'title' => 'منتجات جديدة تنتظر اعتماد المشرف',
            'message' => 'قامت شركة الرواد ومزارع وادي النيل بتقديم 2 منتجات وشهادات جودة جديدة بانتظار المراجعة والاعتماد.',
            'type' => 'product_approval',
            'severity' => 'info',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $companyUser1->id,
            'title' => 'طلب عرض سعر جديد وارد',
            'message' => 'ورد طلب عرض سعر جديد من شركة مطاحن الغلال لكمية 250 طن من السمسم الأبيض.',
            'type' => 'quote_request',
            'severity' => 'success',
            'is_read' => false,
        ]);
    }
}
