/**
 * سيلفا استور | Silva Store
 * JavaScript Vanilla - Full E-Commerce Logic & Cart Management
 */

// =============================================================================
// 1. Data Store: Luxury Perfumes Catalog
// =============================================================================
const PRODUCTS = [
  {
    id: 1,
    name: 'ديور سوفاج (Dior Sauvage)',
    brand: 'Dior',
    category: 'men',
    categoryName: 'عطور رجالية',
    type: 'Eau de Parfum',
    price: 540,
    rating: 4.9,
    reviewsCount: 148,
    image: 'https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=700&q=80',
    description: 'عطر رجالي أيقوني يجمع بين انتعاش البرغموت الكالابري الحار واللمسات الخشبية الدافئة للأمبروكسان.'
  },
  {
    id: 2,
    name: 'بلو دي شانيل (Bleu de Chanel)',
    brand: 'Chanel',
    category: 'men',
    categoryName: 'عطور رجالية',
    type: 'Parfum',
    price: 620,
    rating: 5.0,
    reviewsCount: 210,
    image: 'https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&w=700&q=80',
    description: 'توليفة خشبية أروماتية آسرة تعبر عن حرية الرجل وأناقته اللامتناهية مع خشب الصندل الكاليدوني.'
  },
  {
    id: 3,
    name: 'شانيل رقم 5 (Chanel No. 5)',
    brand: 'Chanel',
    category: 'women',
    categoryName: 'عطور نسائية',
    type: 'Eau de Parfum',
    price: 680,
    rating: 4.9,
    reviewsCount: 312,
    image: 'https://images.unsplash.com/photo-1541643600914-78b084683601?auto=format&fit=crop&w=700&q=80',
    description: 'أسطورة العطور النسائية عبر العصور، باقة زهرية بودرية فريدة تتألق بورد مايو والياسمين.'
  },
  {
    id: 4,
    name: 'كريد أفينتوس (Creed Aventus)',
    brand: 'Creed',
    category: 'luxury',
    categoryName: 'عطور فاخرة',
    type: 'Millésime',
    price: 1450,
    rating: 5.0,
    reviewsCount: 185,
    image: 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=700&q=80',
    description: 'عطر النخبة والنجاح، يفتتح بالأناناس والبرغموت وينساب إلى قلب من البتولا مع قاعدة من المسك والعنبر.'
  },
  {
    id: 5,
    name: 'توم فورد عود وود (Tom Ford Oud Wood)',
    brand: 'Tom Ford',
    category: 'luxury',
    categoryName: 'عطور فاخرة',
    type: 'Private Blend',
    price: 1250,
    rating: 4.9,
    reviewsCount: 160,
    image: 'https://images.unsplash.com/photo-1615397349754-cfa2066a298e?auto=format&fit=crop&w=700&q=80',
    description: 'أحد أندر المكونات في عالم العطور، خشب العود المدخن ممزوج بالهيل وخشب الورد ونجيل الهند الحسي.'
  },
  {
    id: 6,
    name: 'جورجيو أرماني أكوا دي جيو (Acqua Di Giò)',
    brand: 'Giorgio Armani',
    category: 'men',
    categoryName: 'عطور رجالية',
    type: 'Eau de Toilette',
    price: 480,
    rating: 4.8,
    reviewsCount: 275,
    image: 'https://images.unsplash.com/photo-1588405748880-12d1d2a59f75?auto=format&fit=crop&w=700&q=80',
    description: 'انتعاش البحر الأبيض المتوسط في زجاجة، نفحات مائية منعشة مع إكليل الجبل والباتشولي الإندونيسي.'
  },
  {
    id: 7,
    name: 'باكارات روج 540 (Baccarat Rouge 540)',
    brand: 'Maison Francis Kurkdjian',
    category: 'luxury',
    categoryName: 'عطور فاخرة',
    type: 'Extrait de Parfum',
    price: 1380,
    rating: 5.0,
    reviewsCount: 220,
    image: 'https://images.unsplash.com/photo-1587017539504-67cfbddac569?auto=format&fit=crop&w=700&q=80',
    description: 'كيمياء عطرية مذهلة تجمع بين بريق الزعفران والياسمين ونفحات خشب الأرز والعنبر الرمادي المترف.'
  },
  {
    id: 8,
    name: 'إيف سان لوران واي (YSL Y)',
    brand: 'Yves Saint Laurent',
    category: 'men',
    categoryName: 'عطور رجالية',
    type: 'Eau de Parfum',
    price: 510,
    rating: 4.8,
    reviewsCount: 190,
    image: 'https://images.unsplash.com/photo-1595425970377-c9703cf48b6d?auto=format&fit=crop&w=700&q=80',
    description: 'عطر يعبر عن روح الإصرار والنجاح مع التوت العرعر والمريمية وخشب الأرز العميق.'
  },
  {
    id: 9,
    name: 'كارولينا هيريرا جود جيرل (Good Girl)',
    brand: 'Carolina Herrera',
    category: 'women',
    categoryName: 'عطور نسائية',
    type: 'Eau de Parfum',
    price: 530,
    rating: 4.9,
    reviewsCount: 340,
    image: 'https://images.unsplash.com/photo-1582211594533-268f4f1edcb9?auto=format&fit=crop&w=700&q=80',
    description: 'ازدواجية الأنوثة الساحرة مع مسك الروم والياسمين سامباك الأبيض الفاتن وحبوب التونكا المحمصة.'
  },
  {
    id: 10,
    name: 'لانكوم لافي إي بيل (La Vie Est Belle)',
    brand: 'Lancôme',
    category: 'women',
    categoryName: 'عطور نسائية',
    type: 'L\'Eau de Parfum',
    price: 490,
    rating: 4.8,
    reviewsCount: 280,
    image: 'https://images.unsplash.com/photo-1563178406-4cdc2923acbc?auto=format&fit=crop&w=700&q=80',
    description: 'إعلان الفرح والجمال مع السوسن النبيل والياسمين وزهر البرتقال مع لمسات الفانيليا الدافئة.'
  },
  {
    id: 11,
    name: 'باكو رابان ون مليون (1 Million)',
    brand: 'Paco Rabanne',
    category: 'men',
    categoryName: 'عطور رجالية',
    type: 'Eau de Toilette',
    price: 430,
    rating: 4.7,
    reviewsCount: 240,
    image: 'https://images.unsplash.com/photo-1583445013765-46c20c4a6772?auto=format&fit=crop&w=700&q=80',
    description: 'السبائك الذهبية الجذابة بنفحات القرفة والجلد الأبيض واليوسفي الصقلي المفعم بالطاقة.'
  },
  {
    id: 12,
    name: 'توم فورد بلاك أوركيد (Black Orchid)',
    brand: 'Tom Ford',
    category: 'unisex',
    categoryName: 'عطور للجنسين',
    type: 'Eau de Parfum',
    price: 720,
    rating: 4.9,
    reviewsCount: 175,
    image: 'https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=700&q=80',
    description: 'غموض وترف مطلق، عطر فاخر يمزج الأوركيد الأسود والتوابل الغنية والشوكولاتة المكسيكية الداكنة.'
  },
  {
    id: 13,
    name: 'ميسون مارجيلا ريبليكا جاز كلوب (Jazz Club)',
    brand: 'Maison Margiela',
    category: 'unisex',
    categoryName: 'عطور للجنسين',
    type: 'Eau de Toilette',
    price: 580,
    rating: 4.8,
    reviewsCount: 130,
    image: 'https://images.unsplash.com/photo-1616949755610-8c9bbc08f138?auto=format&fit=crop&w=700&q=80',
    description: 'يعيد ذكريات الليالي الدافئة في نوادي الجاز مع أوراق التبغ والرم وحبوب الفانيليا العطرية.'
  },
  {
    id: 14,
    name: 'ديور جادور (Dior J\'adore)',
    brand: 'Dior',
    category: 'women',
    categoryName: 'عطور نسائية',
    type: 'Eau de Parfum',
    price: 610,
    rating: 4.9,
    reviewsCount: 260,
    image: 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=700&q=80',
    description: 'باقة زهرية استثنائية تحتفل باليلانج يلانج والورد الجوري وياسمين غراس في تناغم ملكي.'
  },
  {
    id: 15,
    name: 'فرزاتشي إيروس (Versace Eros)',
    brand: 'Versace',
    category: 'men',
    categoryName: 'عطور رجالية',
    type: 'Eau de Parfum',
    price: 420,
    rating: 4.8,
    reviewsCount: 305,
    image: 'https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=700&q=80',
    description: 'رمز القوة والعاطفة مع النعناع المنعش وقشر الليمون الإيطالي والتفاح الأخضر مع خشب الأرز.'
  },
  {
    id: 16,
    name: 'كيليان أنجلز شير (Kilian Angels\' Share)',
    brand: 'Kilian Paris',
    category: 'luxury',
    categoryName: 'عطور فاخرة',
    type: 'The Liquors',
    price: 1150,
    rating: 5.0,
    reviewsCount: 140,
    image: 'https://images.unsplash.com/photo-1587017539504-67cfbddac569?auto=format&fit=crop&w=700&q=80',
    description: 'تحفة عطرية مستوحاة من عراقة الكونياك المعتق مع القرفة وخشب البلوط والبرالين اللذيذ.'
  }
];

// =============================================================================
// 2. LocalStorage Cart Helper Functions
// =============================================================================
const CART_STORAGE_KEY = 'silva_store_cart_v1';

function getCart() {
  try {
    const data = localStorage.getItem(CART_STORAGE_KEY);
    return data ? JSON.parse(data) : [];
  } catch (e) {
    console.error('Error reading cart from localStorage', e);
    return [];
  }
}

function saveCart(cart) {
  try {
    localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
    updateCartBadge();
    window.dispatchEvent(new Event('cartUpdated'));
  } catch (e) {
    console.error('Error saving cart to localStorage', e);
  }
}

function addToCart(productId, quantity = 1) {
  const product = PRODUCTS.find(p => p.id === productId);
  if (!product) return;

  let cart = getCart();
  const existingItemIndex = cart.findIndex(item => item.id === productId);

  if (existingItemIndex > -1) {
    cart[existingItemIndex].quantity += quantity;
  } else {
    cart.push({
      id: product.id,
      name: product.name,
      brand: product.brand,
      price: product.price,
      image: product.image,
      type: product.type,
      quantity: quantity
    });
  }

  saveCart(cart);
  showToast(`تمت إضافة "${product.name}" إلى حقيبتك`);
}

function updateCartQuantity(productId, newQty) {
  let cart = getCart();
  if (newQty <= 0) {
    removeFromCart(productId);
    return;
  }
  const item = cart.find(item => item.id === productId);
  if (item) {
    item.quantity = newQty;
    saveCart(cart);
  }
}

function removeFromCart(productId) {
  let cart = getCart();
  const removedItem = cart.find(i => i.id === productId);
  cart = cart.filter(item => item.id !== productId);
  saveCart(cart);
  if (removedItem) {
    showToast(`تمت إزالة "${removedItem.name}" من حقيبتك`, 'info');
  }
}

function clearCart() {
  localStorage.removeItem(CART_STORAGE_KEY);
  updateCartBadge();
  window.dispatchEvent(new Event('cartUpdated'));
  showToast('تم إفراغ الحقيبة بالكامل', 'info');
}

function getCartTotalCount() {
  const cart = getCart();
  return cart.reduce((total, item) => total + item.quantity, 0);
}

function updateCartBadge() {
  const badgeElements = document.querySelectorAll('.cart-badge');
  const count = getCartTotalCount();
  badgeElements.forEach(badge => {
    badge.textContent = count;
    badge.classList.remove('bump');
    void badge.offsetWidth; // trigger reflow
    badge.classList.add('bump');
  });
}

// =============================================================================
// 3. Toast Notifications
// =============================================================================
function showToast(message, type = 'success') {
  let container = document.querySelector('.toast-container');
  if (!container) {
    container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = 'toast-msg';
  
  const icon = type === 'info' 
    ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>'
    : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>';

  toast.innerHTML = `
    <span class="toast-icon">${icon}</span>
    <span>${message}</span>
  `;

  container.appendChild(toast);

  // Trigger animation
  setTimeout(() => toast.classList.add('show'), 20);

  // Auto remove
  setTimeout(() => {
    toast.classList.remove('show');
    setTimeout(() => toast.remove(), 400);
  }, 3200);
}

// =============================================================================
// 4. Render Product Card Component
// =============================================================================
function createProductCardHTML(product) {
  return `
    <article class="product-card" data-id="${product.id}" data-category="${product.category}">
      <div class="product-image-box">
        <span class="product-brand-tag">${product.brand}</span>
        <img src="${product.image}" alt="${product.name}" loading="lazy">
        <span class="product-type-tag">${product.type}</span>
      </div>
      <div class="product-info">
        <div class="product-rating">
          <span>★</span>
          <strong>${product.rating}</strong>
          <span class="rating-count">(${product.reviewsCount})</span>
        </div>
        <h3 class="product-title">${product.name}</h3>
        <p class="product-desc">${product.description}</p>
        <div class="product-footer">
          <div class="product-price">
            <span class="price-currency">السعر المعروف</span>
            <span class="price-amount">${product.price.toLocaleString('ar-SA')} <small>ر.س</small></span>
          </div>
          <button type="button" class="btn-add-cart" onclick="addToCart(${product.id})">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
              <line x1="3" y1="6" x2="21" y2="6"></line>
              <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
            أضف للحقيبة
          </button>
        </div>
      </div>
    </article>
  `;
}

// =============================================================================
// 5. Page Initializations
// =============================================================================
document.addEventListener('DOMContentLoaded', () => {
  // Update badge across all pages
  updateCartBadge();

  // Mobile menu drawer toggle
  const mobileToggle = document.querySelector('.mobile-toggle');
  const navMenu = document.querySelector('.nav-menu');
  if (mobileToggle && navMenu) {
    mobileToggle.addEventListener('click', () => {
      navMenu.classList.toggle('open');
    });
  }

  // --- Page 1: Homepage (index.html) ---
  const featuredContainer = document.getElementById('featured-products-grid');
  if (featuredContainer) {
    // Show top 4 highlighted perfumes
    const featuredItems = PRODUCTS.slice(0, 4);
    featuredContainer.innerHTML = featuredItems.map(p => createProductCardHTML(p)).join('');
  }

  // --- Page 2: Shop Page (shop.html) ---
  const shopContainer = document.getElementById('shop-products-grid');
  if (shopContainer) {
    initShopPage();
  }

  // --- Page 3: Cart Page (cart.html) ---
  const cartContainer = document.getElementById('cart-items-container');
  if (cartContainer) {
    initCartPage();
  }
});

// =============================================================================
// 6. Shop Page Logic (Filtering, Searching, Sorting)
// =============================================================================
function initShopPage() {
  const shopContainer = document.getElementById('shop-products-grid');
  const filterBtns = document.querySelectorAll('.filter-btn');
  const searchInput = document.getElementById('shop-search-input');
  const sortSelect = document.getElementById('shop-sort-select');

  let currentCategory = 'all';
  let searchQuery = '';
  let currentSort = 'default';

  function renderFilteredProducts() {
    let list = [...PRODUCTS];

    // Category filter
    if (currentCategory !== 'all') {
      list = list.filter(p => p.category === currentCategory);
    }

    // Search filter
    if (searchQuery.trim() !== '') {
      const q = searchQuery.trim().toLowerCase();
      list = list.filter(p => 
        p.name.toLowerCase().includes(q) || 
        p.brand.toLowerCase().includes(q) ||
        p.description.toLowerCase().includes(q)
      );
    }

    // Sort
    if (currentSort === 'price-low') {
      list.sort((a, b) => a.price - b.price);
    } else if (currentSort === 'price-high') {
      list.sort((a, b) => b.price - a.price);
    } else if (currentSort === 'rating') {
      list.sort((a, b) => b.rating - a.rating);
    }

    // Output
    if (list.length === 0) {
      shopContainer.innerHTML = `
        <div class="no-results">
          <div class="no-results-icon">🔍</div>
          <h3>لم نتمكن من العثور على أي عطر يطابق بحثك</h3>
          <p>جرّب البحث باسم ماركة أخرى أو تغيير تصنيف الفلترة.</p>
        </div>
      `;
    } else {
      shopContainer.innerHTML = list.map(p => createProductCardHTML(p)).join('');
    }
  }

  // Event Listeners for Filters
  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      currentCategory = btn.getAttribute('data-filter');
      renderFilteredProducts();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      searchQuery = e.target.value;
      renderFilteredProducts();
    });
  }

  if (sortSelect) {
    sortSelect.addEventListener('change', (e) => {
      currentSort = e.target.value;
      renderFilteredProducts();
    });
  }

  // Initial render
  renderFilteredProducts();
}

// =============================================================================
// 7. Cart & Checkout Page Logic (cart.html)
// =============================================================================
let activeDiscountPercent = 0;
let appliedPromoCode = '';

function initCartPage() {
  renderCartView();

  window.addEventListener('cartUpdated', () => {
    renderCartView();
  });

  // Shipping selection change
  const shippingRadios = document.querySelectorAll('input[name="shipping_method"]');
  shippingRadios.forEach(radio => {
    radio.addEventListener('change', (e) => {
      document.querySelectorAll('.shipping-option-card').forEach(c => c.classList.remove('selected'));
      e.target.closest('.custom-radio-option').classList.add('selected');
      calculateCartTotals();
    });
  });

  // Payment selection change
  const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
  paymentRadios.forEach(radio => {
    radio.addEventListener('change', (e) => {
      document.querySelectorAll('.payment-option-card').forEach(c => c.classList.remove('selected'));
      e.target.closest('.custom-radio-option').classList.add('selected');
    });
  });

  // Coupon code apply
  const applyCouponBtn = document.getElementById('apply-coupon-btn');
  const couponInput = document.getElementById('coupon-code-input');
  if (applyCouponBtn && couponInput) {
    applyCouponBtn.addEventListener('click', () => {
      const code = couponInput.value.trim().toUpperCase();
      if (code === 'SILVA10' || code === 'WELCOME') {
        activeDiscountPercent = 0.10; // 10% discount
        appliedPromoCode = code;
        showToast('تم تطبيق كود الخصم بنجاح (10% خصم)', 'success');
        calculateCartTotals();
      } else if (code === '') {
        showToast('يرجى إدخال كود الخصم أولاً', 'info');
      } else {
        showToast('كود الخصم غير صحيح أو منتهي الصلاحية', 'info');
      }
    });
  }

  // Clear cart button
  const clearBtn = document.getElementById('btn-clear-all-cart');
  if (clearBtn) {
    clearBtn.addEventListener('click', () => {
      if (confirm('هل أنت متأكد من رغبتك في إفراغ الحقيبة بالكامل؟')) {
        clearCart();
      }
    });
  }

  // Checkout Form Submission
  const checkoutForm = document.getElementById('checkout-order-form');
  if (checkoutForm) {
    checkoutForm.addEventListener('submit', handleCheckoutSubmit);
  }
}

function renderCartView() {
  const cartContainer = document.getElementById('cart-items-container');
  const cartLayout = document.querySelector('.cart-layout');
  const cart = getCart();

  if (!cartContainer) return;

  if (cart.length === 0) {
    cartContainer.innerHTML = `
      <div class="empty-cart-state">
        <div class="empty-cart-icon">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <path d="M16 10a4 4 0 0 1-8 0"></path>
          </svg>
        </div>
        <h3>حقيبتك فارغة حالياً</h3>
        <p>لم تقم بإضافة أي عطور فاخرة إلى حقيبة التسوق بعد.</p>
        <a href="shop.html" class="btn btn-gold">
          تصفح العطور الآن
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
          </svg>
        </a>
      </div>
    `;

    // Disable checkout controls if empty
    const orderSummaryBox = document.querySelector('.order-summary-box');
    const checkoutFormBox = document.querySelector('.checkout-form-box');
    if (orderSummaryBox) orderSummaryBox.style.opacity = '0.5';
    if (checkoutFormBox) checkoutFormBox.style.opacity = '0.5';
    const submitBtn = document.getElementById('btn-submit-order');
    if (submitBtn) submitBtn.disabled = true;

    calculateCartTotals();
    return;
  }

  // If items exist
  const orderSummaryBox = document.querySelector('.order-summary-box');
  const checkoutFormBox = document.querySelector('.checkout-form-box');
  if (orderSummaryBox) orderSummaryBox.style.opacity = '1';
  if (checkoutFormBox) checkoutFormBox.style.opacity = '1';
  const submitBtn = document.getElementById('btn-submit-order');
  if (submitBtn) submitBtn.disabled = false;

  let itemsHTML = '';
  cart.forEach(item => {
    const itemTotal = item.price * item.quantity;
    itemsHTML += `
      <div class="cart-item-row" data-id="${item.id}">
        <div class="cart-item-img">
          <img src="${item.image}" alt="${item.name}">
        </div>
        <div class="cart-item-details">
          <h4>${item.name}</h4>
          <span>${item.brand} • ${item.type || 'عطر فاخر'}</span>
          <span class="item-unit-price">${item.price.toLocaleString('ar-SA')} ر.س للقطعة</span>
        </div>
        <div class="qty-control">
          <button type="button" class="qty-btn" onclick="updateCartQuantity(${item.id}, ${item.quantity - 1})">-</button>
          <span class="qty-number">${item.quantity}</span>
          <button type="button" class="qty-btn" onclick="updateCartQuantity(${item.id}, ${item.quantity + 1})">+</button>
        </div>
        <div class="cart-item-total">
          ${itemTotal.toLocaleString('ar-SA')} ر.س
        </div>
        <button type="button" class="cart-item-remove" title="حذف العطر" onclick="removeFromCart(${item.id})">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="3 6 5 6 21 6"></polyline>
            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
          </svg>
        </button>
      </div>
    `;
  });

  cartContainer.innerHTML = itemsHTML;
  calculateCartTotals();
}

function calculateCartTotals() {
  const cart = getCart();
  const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

  // Selected shipping
  let shippingCost = 0;
  const selectedShippingInput = document.querySelector('input[name="shipping_method"]:checked');
  const shippingType = selectedShippingInput ? selectedShippingInput.value : 'standard';

  if (shippingType === 'express') {
    shippingCost = 45;
  } else {
    // Standard shipping: Free if subtotal >= 500, else 25 SAR
    shippingCost = subtotal >= 500 ? 0 : 25;
  }

  // Discount
  const discountAmount = subtotal * activeDiscountPercent;
  const finalTotal = Math.max(0, subtotal - discountAmount + shippingCost);

  // Update DOM Elements
  const subtotalElem = document.getElementById('summary-subtotal');
  const shippingElem = document.getElementById('summary-shipping');
  const discountRow = document.getElementById('summary-discount-row');
  const discountElem = document.getElementById('summary-discount');
  const totalElem = document.getElementById('summary-final-total');

  if (subtotalElem) subtotalElem.textContent = `${subtotal.toLocaleString('ar-SA')} ر.س`;
  
  if (shippingElem) {
    if (shippingCost === 0 && subtotal > 0) {
      shippingElem.innerHTML = '<span style="color: var(--accent-green)">مجاني (عرض خاص)</span>';
    } else {
      shippingElem.textContent = `${shippingCost.toLocaleString('ar-SA')} ر.س`;
    }
  }

  if (discountRow && discountElem) {
    if (activeDiscountPercent > 0) {
      discountRow.style.display = 'flex';
      discountElem.textContent = `- ${discountAmount.toLocaleString('ar-SA')} ر.س (${activeDiscountPercent * 100}%)`;
    } else {
      discountRow.style.display = 'none';
    }
  }

  if (totalElem) {
    totalElem.textContent = `${finalTotal.toLocaleString('ar-SA')} ر.س`;
  }
}

// =============================================================================
// 8. Order Submission & Mock Payment Modal
// =============================================================================
function handleCheckoutSubmit(e) {
  e.preventDefault();

  const cart = getCart();
  if (cart.length === 0) {
    showToast('حقيبة التسوق فارغة، أضف بعض العطور أولاً', 'info');
    return;
  }

  // Form Fields Validation
  const fullName = document.getElementById('cust-name').value.trim();
  const phone = document.getElementById('cust-phone').value.trim();
  const email = document.getElementById('cust-email').value.trim();
  const city = document.getElementById('cust-city').value.trim();
  const address = document.getElementById('cust-address').value.trim();

  if (!fullName || !phone || !city || !address) {
    showToast('يرجى ملء جميع الحقول المطلوبة لبيانات الشحن', 'info');
    return;
  }

  // Generate Mock Order ID
  const randomOrderNum = Math.floor(10000 + Math.random() * 90000);
  const orderId = `SLV-2026-${randomOrderNum}`;

  // Show Success Modal
  const modal = document.getElementById('order-success-modal');
  const orderNumberElem = document.getElementById('mock-order-id');
  const custNameDisplay = document.getElementById('success-cust-name');

  if (orderNumberElem) orderNumberElem.textContent = orderId;
  if (custNameDisplay) custNameDisplay.textContent = fullName;
  if (modal) modal.classList.add('show');

  // Clear Cart from LocalStorage
  clearCart();
}

function closeSuccessModal() {
  const modal = document.getElementById('order-success-modal');
  if (modal) modal.classList.remove('show');
  window.location.href = 'index.html';
}
