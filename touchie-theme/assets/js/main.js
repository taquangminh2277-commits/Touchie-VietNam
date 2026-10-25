/**
 * Touchie Vietnam Boutique - Main JavaScript
 * Version 1.4.0 - $10,000 Flagship Luxury Lighting & Editorial Motion Engine
 *
 * @package Touchie_Theme
 * @version 1.4.0
 */

(function(window, document) {
    'use strict';

    // State Giỏ hàng & Bộ lọc Shop
    let cart = [];
    let activeScentFilter = 'all';
    let activePriceFilter = 'all';

    const baseThemeUrl = (typeof touchieData !== 'undefined' ? touchieData.themeUrl : '');
    const baseSiteUrl  = (typeof touchieData !== 'undefined' ? touchieData.siteUrl : '/');

    // Cấu hình màu sắc ánh sáng môi trường (Chromatic Scent Aura)
    const scentAuraPalettes = {
        'warm-orange': {
            primary: 'rgba(217, 130, 43, 0.28)',
            secondary: 'rgba(200, 90, 23, 0.14)',
            title: 'Warm Orange',
            badge: 'Signature Scent • Bestseller',
            notes: 'Cam Chín • Nhựa Thông • Hổ Phách',
            img: baseThemeUrl + '/assets/images/warm-orange.png'
        },
        'creamy-butter': {
            primary: 'rgba(235, 190, 115, 0.32)',
            secondary: 'rgba(217, 130, 43, 0.15)',
            title: 'Creamy Butter',
            badge: 'Gourmand & Vanilla',
            notes: 'Sữa Tươi • Bơ Hạt Mỡ • Vani Madagascar',
            img: baseThemeUrl + '/assets/images/creamy-butter.png'
        },
        'orchid-veil': {
            primary: 'rgba(142, 124, 147, 0.30)',
            secondary: 'rgba(197, 168, 128, 0.15)',
            title: 'Orchid Veil',
            badge: 'Floral & Sandalwood',
            notes: 'Lê Xanh • Phong Lan Tím • Đàn Hương Mysore',
            img: baseThemeUrl + '/assets/images/orchid-veil.png'
        }
    };

    // Danh mục dữ liệu đầy đủ 7 sản phẩm cho QuickView
    const productData = {
        'warm-orange': {
            title: 'Nến Thơm Warm Orange (100gr)',
            badge: 'Best Seller',
            price: 120000,
            desc: 'Hương cam vàng mọng nước chín đượm, hòa quyện hương thông Siberi thanh mát và hổ phách ấm nồng. Thích hợp xua tan áp lực và làm mới không gian.',
            img: baseThemeUrl + '/assets/images/warm-orange.png',
            url: baseSiteUrl + 'san-pham/warm-orange/'
        },
        'creamy-butter': {
            title: 'Nến Thơm Creamy Butter (100gr)',
            badge: 'Gourmand Sweet',
            price: 120000,
            desc: 'Vị béo ngậy ngọt dịu của bơ hạt mỡ kết hợp vani Madagascar và hạnh nhân nướng. Êm ái, ấm cúng và vỗ về cảm xúc như bước vào tiệm bánh.',
            img: baseThemeUrl + '/assets/images/creamy-butter.png',
            url: baseSiteUrl + 'san-pham/creamy-butter/'
        },
        'orchid-veil': {
            title: 'Nến Thơm Orchid Veil (100gr)',
            badge: 'Floral & Sandalwood',
            price: 120000,
            desc: 'Hương phong lan dại thanh khiết, quả lê tươi mọng kết hợp gỗ đàn hương Mysore trầm lắng. Tinh tế, thanh lọc tâm trí và thích hợp cho góc thiền/làm việc.',
            img: baseThemeUrl + '/assets/images/orchid-veil.png',
            url: baseSiteUrl + 'san-pham/orchid-veil/'
        },
        'giftset-trio': {
            title: 'The Signature Trio Giftset (3 Hũ 100gr)',
            badge: 'Tiết kiệm 20% + Freeship',
            price: 324000,
            desc: 'Trọn bộ 3 mùi hương Signature trong hộp quà cứng cao cấp kèm diêm gỗ dài vintage, thiệp thảo mộc viết tay và miễn phí vận chuyển toàn quốc.',
            img: baseThemeUrl + '/assets/images/warm-orange.png',
            url: baseSiteUrl + 'san-pham/giftset-trio/'
        },
        'combo-2-hu-tu-chon': {
            title: 'Combo 2 Hũ Nến Thơm Tự Chọn',
            badge: 'Tiết kiệm 19k',
            price: 216000,
            desc: 'Combo tiết kiệm gồm 02 hũ nến thơm 100gr tùy chọn mùi hương (Warm Orange, Creamy Butter hoặc Orchid Veil), tặng kèm diêm dài vintage.',
            img: baseThemeUrl + '/assets/images/creamy-butter.png',
            url: baseSiteUrl + 'san-pham/combo-2-hu-tu-chon/'
        },
        'bo-phu-kien-cham-soc-nen': {
            title: 'Bộ Phụ Kiện Chăm Sóc Nến 3 Món',
            badge: 'Mới',
            price: 129000,
            desc: 'Bộ dụng cụ chăm sóc nến bằng thép không gỉ sơn tĩnh điện đen nhám: gồm Kéo cắt bấc, Chuông chụp tắt lửa không khói và Khay đặt.',
            img: baseThemeUrl + '/assets/images/warm-orange.png',
            url: baseSiteUrl + 'san-pham/bo-phu-kien-cham-soc-nen/'
        },
        'diem-go-dai-vintage': {
            title: 'Lọ Diêm Gỗ Dài Vintage (50 Que)',
            badge: 'Phụ Kiện Hot',
            price: 39000,
            desc: 'Lọ thủy tinh nút bần đựng 50 que diêm gỗ thông tự nhiên dài 10cm, tích hợp giấy đánh lửa dưới đáy lọ giúp thắp nến sâu an toàn.',
            img: baseThemeUrl + '/assets/images/orchid-veil.png',
            url: baseSiteUrl + 'san-pham/diem-go-dai-vintage/'
        }
    };

    let selectedMoodProduct = {
        name: 'Nến Thơm Warm Orange (100gr)',
        price: 120000,
        img: baseThemeUrl + '/assets/images/warm-orange.png'
    };

    /* ======================================================================
       1. LUXURY LIGHTING & MOTION ENGINE (Candlelight Mode, Aura, Reveal)
       ====================================================================== */

    function updateCandlelightLabels(isNight) {
        document.querySelectorAll('.candlelight-label').forEach(el => {
            el.textContent = isNight ? 'Tắt Nến (Sáng)' : 'Thắp Nến';
        });
    }

    function toggleCandlelightMode() {
        const isNight = document.body.classList.toggle('candlelight-mode');
        updateCandlelightLabels(isNight);
        try {
            localStorage.setItem('touchie_candlelight_mode', isNight ? '1' : '0');
        } catch (e) {}
    }

    function initCandlelightMode() {
        try {
            const saved = localStorage.getItem('touchie_candlelight_mode');
            if (saved === '1') {
                document.body.classList.add('candlelight-mode');
                updateCandlelightLabels(true);
            }
        } catch (e) {}
    }

    // Đổi màu quầng sáng môi trường theo mùi hương
    function setAmbientScent(scentKey) {
        const palette = scentAuraPalettes[scentKey];
        if (!palette) return;
        document.documentElement.style.setProperty('--scent-aura-primary', palette.primary);
        document.documentElement.style.setProperty('--scent-aura-secondary', palette.secondary);
    }

    // Chuyển đổi mùi hương & ánh sáng trực tiếp trên khung Hero
    function previewHeroScent(scentKey) {
        const palette = scentAuraPalettes[scentKey];
        if (!palette) return;

        setAmbientScent(scentKey);

        const imgEl       = document.getElementById('hero-showcase-img');
        const titleEl     = document.getElementById('hero-showcase-title');
        const badgeEl     = document.getElementById('hero-showcase-badge');
        const notesEl     = document.getElementById('hero-showcase-notes');
        const linkEl      = document.getElementById('hero-showcase-link');
        const titleLinkEl = document.getElementById('hero-showcase-title-link');
        const ctaEl       = document.getElementById('hero-showcase-cta');
        const prodUrl     = baseSiteUrl + 'san-pham/' + scentKey + '/';

        if (imgEl) {
            imgEl.style.opacity = '0.4';
            setTimeout(function() {
                imgEl.src = palette.img;
                imgEl.style.opacity = '1';
            }, 160);
        }
        if (titleEl) titleEl.textContent = palette.title;
        if (badgeEl) badgeEl.textContent = palette.badge;
        if (notesEl) notesEl.textContent = palette.notes;
        if (linkEl) linkEl.href = prodUrl;
        if (titleLinkEl) titleLinkEl.href = prodUrl;
        if (ctaEl) ctaEl.href = prodUrl;

        document.querySelectorAll('.hero-scent-pill').forEach(btn => {
            btn.classList.remove('border-[#C85A17]', 'bg-[#FAF7F2]', 'text-[#1C1917]');
            btn.classList.add('border-[#F2ECE4]', 'text-[#6B5344]');
        });
        if (window.event && window.event.currentTarget) {
            window.event.currentTarget.classList.remove('border-[#F2ECE4]', 'text-[#6B5344]');
            window.event.currentTarget.classList.add('border-[#C85A17]', 'bg-[#FAF7F2]', 'text-[#1C1917]');
        }
    }

    // Khởi tạo hiệu ứng cuộn Editorial Reveal & Thanh đo độ tỏa hương
    function initScrollReveal() {
        const revealEls = document.querySelectorAll('.lux-reveal');
        const meterEls  = document.querySelectorAll('.scent-meter-fill');

        if (!('IntersectionObserver' in window)) {
            revealEls.forEach(el => el.classList.add('is-visible'));
            meterEls.forEach(el => el.classList.add('is-animated'));
            return;
        }

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    if (entry.target.classList.contains('lux-reveal')) {
                        entry.target.classList.add('is-visible');
                    }
                    if (entry.target.classList.contains('scent-meter-fill')) {
                        entry.target.classList.add('is-animated');
                    }
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        revealEls.forEach(el => observer.observe(el));
        meterEls.forEach(el => observer.observe(el));
    }

    // Vầng sáng theo con trỏ chuột mượt 60 FPS
    function initCursorGlow() {
        if (!window.matchMedia || !window.matchMedia('(pointer: fine)').matches) return;
        let rafPending = false;
        let lastX = 0;
        let lastY = 0;

        window.addEventListener('pointermove', function(e) {
            lastX = e.clientX;
            lastY = e.clientY;
            if (!rafPending) {
                rafPending = true;
                window.requestAnimationFrame(function() {
                    document.documentElement.style.setProperty('--mouse-x', lastX + 'px');
                    document.documentElement.style.setProperty('--mouse-y', lastY + 'px');
                    rafPending = false;
                });
            }
        }, { passive: true });
    }

    /* ======================================================================
       2. CART, QUICK VIEW, SHOP FILTERS & CHECKOUT LOGIC
       ====================================================================== */

    function loadSavedCart() {
        try {
            const saved = localStorage.getItem('touchie_boutique_cart');
            if (saved) {
                cart = JSON.parse(saved);
            }
        } catch (e) {
            cart = [];
        }
    }

    function saveCart() {
        try {
            localStorage.setItem('touchie_boutique_cart', JSON.stringify(cart));
        } catch (e) {}
    }

    function toggleMobileNav() {
        const drawer = document.getElementById('mobile-nav-drawer');
        if (drawer) {
            drawer.classList.toggle('hidden');
        }
    }

    function openDrawer() {
        const drawer = document.getElementById('cart-drawer');
        if (drawer) {
            drawer.classList.remove('hidden');
        }
    }

    function closeDrawer() {
        const drawer = document.getElementById('cart-drawer');
        if (drawer) {
            drawer.classList.add('hidden');
        }
    }

    function addToCart(name, price, img) {
        addToCartWithQty(name, price, img, 1, false);
    }

    function addToCartWithQty(name, price, img, qty, expressVietQr) {
        const amount = Math.max(1, parseInt(qty || 1, 10));
        const existing = cart.find(i => i.name === name);
        if (existing) {
            existing.qty += amount;
        } else {
            cart.push({ name, price, qty: amount, img: img || '' });
        }
        saveCart();
        renderCart();
        openDrawer();

        if (expressVietQr) {
            const vietqrRadio = document.getElementById('pay-method-vietqr');
            if (vietqrRadio) vietqrRadio.checked = true;
            const nameInput = document.getElementById('order-name');
            if (nameInput) {
                setTimeout(function() {
                    nameInput.focus();
                }, 200);
            }
        }
    }

    function changeQty(index, delta) {
        if (!cart[index]) return;
        cart[index].qty += delta;
        if (cart[index].qty <= 0) {
            cart.splice(index, 1);
        }
        saveCart();
        renderCart();
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        saveCart();
        renderCart();
    }

    function addBundle(type) {
        if (type === 2) {
            addToCart('Combo 2 Hũ Nến Tự Chọn (Tiết kiệm 19k)', 216000, baseThemeUrl + '/assets/images/creamy-butter.png');
        } else if (type === 3) {
            addToCart('Set 3 Hũ The Signature Trio Giftset', 324000, baseThemeUrl + '/assets/images/warm-orange.png');
        }
    }

    function renderCart() {
        const badgeEl = document.getElementById('cart-count-badge');
        const badgeMobileEl = document.getElementById('cart-count-badge-mobile');
        const itemsEl = document.getElementById('cart-items');
        const totalEl = document.getElementById('cart-total');
        const progressBar = document.getElementById('shipping-progress-bar');
        const progressText = document.getElementById('shipping-progress-text');
        const shippingBadge = document.getElementById('shipping-badge');

        if (!itemsEl || !totalEl) return;

        const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
        if (badgeEl) badgeEl.textContent = totalQty;
        if (badgeMobileEl) badgeMobileEl.textContent = totalQty;

        if (cart.length === 0) {
            itemsEl.innerHTML = `
                <div class="text-center py-10 space-y-3">
                    <span class="text-3xl block">🕯️</span>
                    <p class="text-xs text-[#6B5344]">Giỏ hàng của bạn đang trống.</p>
                    <a href="${baseSiteUrl}cua-hang/" onclick="TouchieApp.closeDrawer()" class="inline-block text-[11px] uppercase tracking-wider text-[#C85A17] underline font-medium">Khám phá các mùi hương &rarr;</a>
                </div>
            `;
            totalEl.textContent = '0₫';
            if (progressBar) progressBar.style.width = '0%';
            if (progressText) progressText.innerHTML = 'Thêm 324.000₫ để nhận <b>Freeship toàn quốc</b>';
            if (shippingBadge) {
                shippingBadge.textContent = 'Chưa đạt';
                shippingBadge.className = 'font-semibold text-[#C85A17]';
            }
            return;
        }

        let total = 0;
        itemsEl.innerHTML = cart.map((item, idx) => {
            const itemTotal = item.price * item.qty;
            total += itemTotal;
            return `
                <div class="flex items-center justify-between gap-3 pb-3 border-b border-[#F2ECE4] text-xs">
                    <div class="w-12 h-12 bg-[#FAF7F2] border border-[#F2ECE4] flex-shrink-0 overflow-hidden flex items-center justify-center">
                        ${item.img ? `<img src="${item.img}" alt="${item.name}" class="w-full h-full object-cover">` : '<span class="text-lg">🕯️</span>'}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-[#1C1917] truncate">${item.name}</p>
                        <p class="text-[#6B5344] text-[11px] mt-0.5">${item.price.toLocaleString('vi-VN')}₫</p>
                        
                        <div class="flex items-center gap-2 mt-1.5">
                            <button type="button" onclick="TouchieApp.changeQty(${idx}, -1)" class="w-5 h-5 rounded border border-[#F2ECE4] bg-white text-[#1C1917] flex items-center justify-center hover:bg-[#F2ECE4] text-[11px]">-</button>
                            <span class="font-medium text-xs px-1">${item.qty}</span>
                            <button type="button" onclick="TouchieApp.changeQty(${idx}, 1)" class="w-5 h-5 rounded border border-[#F2ECE4] bg-white text-[#1C1917] flex items-center justify-center hover:bg-[#F2ECE4] text-[11px]">+</button>
                        </div>
                    </div>

                    <div class="text-right flex flex-col items-end gap-1">
                        <span class="font-semibold text-[#1C1917]">${itemTotal.toLocaleString('vi-VN')}₫</span>
                        <button type="button" onclick="TouchieApp.removeFromCart(${idx})" class="text-[#6B5344] hover:text-red-600 text-sm p-1" title="Xóa món này">&times;</button>
                    </div>
                </div>
            `;
        }).join('');

        totalEl.textContent = total.toLocaleString('vi-VN') + '₫';

        const freeshipTarget = 324000;
        const progressPercent = Math.min(100, Math.round((total / freeshipTarget) * 100));
        if (progressBar) progressBar.style.width = `${progressPercent}%`;

        if (total >= freeshipTarget) {
            if (progressText) progressText.innerHTML = '🎉 Bạn đã đủ điều kiện <b>Miễn phí vận chuyển toàn quốc!</b>';
            if (shippingBadge) {
                shippingBadge.textContent = 'Đã đạt Freeship';
                shippingBadge.className = 'font-semibold text-green-700';
            }
        } else {
            const remaining = freeshipTarget - total;
            if (progressText) progressText.innerHTML = `Thêm <b>${remaining.toLocaleString('vi-VN')}₫</b> để nhận <b>Freeship toàn quốc</b>`;
            if (shippingBadge) {
                shippingBadge.textContent = 'Còn thiếu';
                shippingBadge.className = 'font-semibold text-[#C85A17]';
            }
        }
    }

    function openQuickView(slug) {
        const data = productData[slug];
        if (!data) return;

        const modal = document.getElementById('quickview-modal');
        if (!modal) return;

        const qvTitle     = document.getElementById('qv-title');
        const qvBadge     = document.getElementById('qv-badge');
        const qvPrice     = document.getElementById('qv-price');
        const qvDesc      = document.getElementById('qv-desc');
        const qvImg       = document.getElementById('qv-img');
        const btnAdd      = document.getElementById('qv-btn-add');
        const linkDet     = document.getElementById('qv-link-detail');
        const qvImgLink   = document.getElementById('qv-img-link');
        const qvTitleLink = document.getElementById('qv-title-link');

        if (qvTitle) qvTitle.textContent = data.title;
        if (qvBadge) qvBadge.textContent = data.badge;
        if (qvPrice) qvPrice.textContent = data.price.toLocaleString('vi-VN') + '₫';
        if (qvDesc)  qvDesc.textContent = data.desc;
        if (qvImg)   qvImg.src = data.img;
        if (data.url) {
            if (linkDet)     linkDet.href = data.url;
            if (qvImgLink)   qvImgLink.href = data.url;
            if (qvTitleLink) qvTitleLink.href = data.url;
        }

        if (btnAdd) {
            btnAdd.onclick = function() {
                addToCart(data.title, data.price, data.img);
                closeQuickView();
            };
        }

        modal.classList.remove('hidden');
    }

    function closeQuickView() {
        const modal = document.getElementById('quickview-modal');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    function filterShop(filterType, value, btnEl) {
        if (filterType === 'scent') {
            activeScentFilter = value;
            document.querySelectorAll('.shop-scent-btn').forEach(b => {
                b.className = 'shop-scent-btn bg-[#FAF7F2] text-[#3D2B1F] hover:border-[#C85A17] px-3 py-1.5 rounded-sm border border-[#F2ECE4] transition-colors';
            });
            if (btnEl) {
                btnEl.className = 'shop-scent-btn active bg-[#1C1917] text-white px-3 py-1.5 rounded-sm border border-[#1C1917] transition-colors';
            }
        } else if (filterType === 'price') {
            activePriceFilter = value;
            document.querySelectorAll('.shop-price-btn').forEach(b => {
                b.className = 'shop-price-btn bg-[#FAF7F2] text-[#3D2B1F] hover:border-[#C85A17] px-3 py-1.5 rounded-sm border border-[#F2ECE4] transition-colors';
            });
            if (btnEl) {
                btnEl.className = 'shop-price-btn active bg-[#1C1917] text-white px-3 py-1.5 rounded-sm border border-[#1C1917] transition-colors';
            }
        }

        applyShopFilters();
    }

    function applyShopFilters() {
        const cards = document.querySelectorAll('.touchie-shop-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const cardScents = (card.getAttribute('data-scent') || '').split(' ');
            const cardPrice  = card.getAttribute('data-price') || '';

            const matchScent = (activeScentFilter === 'all') || cardScents.includes(activeScentFilter);
            const matchPrice = (activePriceFilter === 'all') || (cardPrice === activePriceFilter);

            if (matchScent && matchPrice) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        const emptyMsg = document.getElementById('shop-empty-filter');
        if (emptyMsg) {
            if (visibleCount === 0 && cards.length > 0) {
                emptyMsg.classList.remove('hidden');
            } else {
                emptyMsg.classList.add('hidden');
            }
        }
    }

    function resetShopFilters() {
        const firstScentBtn = document.querySelector('.shop-scent-btn');
        const firstPriceBtn = document.querySelector('.shop-price-btn');
        filterShop('scent', 'all', firstScentBtn);
        filterShop('price', 'all', firstPriceBtn);
    }

    function selectMood(type) {
        setAmbientScent(type);
        document.querySelectorAll('.mood-card').forEach(card => card.classList.remove('ring-2', 'ring-[#C85A17]', 'bg-[#F2ECE4]/30'));

        const resultBox = document.getElementById('mood-result-box');
        const icon      = document.getElementById('mood-res-icon');
        const title     = document.getElementById('mood-res-title');
        const desc      = document.getElementById('mood-res-desc');
        const price     = document.getElementById('mood-res-price');
        const resLink   = document.getElementById('mood-res-link');
        const detBtn    = document.getElementById('mood-res-detail-btn');
        const moodUrl   = baseSiteUrl + 'san-pham/' + type + '/';

        if (resLink) resLink.href = moodUrl;
        if (detBtn)  detBtn.href  = moodUrl;

        if (type === 'warm-orange') {
            const card = document.getElementById('mood-card-1');
            if (card) card.classList.add('ring-2', 'ring-[#C85A17]', 'bg-[#F2ECE4]/30');
            if (icon) icon.textContent = '🍊';
            if (title) title.textContent = 'Nến Thơm Warm Orange (100gr)';
            if (desc) desc.textContent = 'Cam vàng ngọt mọng kết hợp gỗ thông và hổ phách — tiếp thêm nguồn năng lượng tích cực và ấm áp cho ngày mới.';
            if (price) price.textContent = '120.000₫';
            selectedMoodProduct = { name: 'Nến Thơm Warm Orange (100gr)', price: 120000, img: baseThemeUrl + '/assets/images/warm-orange.png' };
        } else if (type === 'creamy-butter') {
            const card = document.getElementById('mood-card-2');
            if (card) card.classList.add('ring-2', 'ring-[#C85A17]', 'bg-[#F2ECE4]/30');
            if (icon) icon.textContent = '🧁';
            if (title) title.textContent = 'Nến Thơm Creamy Butter (100gr)';
            if (desc) desc.textContent = 'Vani béo mịn và bánh nướng tươi — ôm ấp vỗ về tâm trí, đưa bạn vào giấc ngủ êm đềm như một cái ôm ấm.';
            if (price) price.textContent = '120.000₫';
            selectedMoodProduct = { name: 'Nến Thơm Creamy Butter (100gr)', price: 120000, img: baseThemeUrl + '/assets/images/creamy-butter.png' };
        } else if (type === 'orchid-veil') {
            const card = document.getElementById('mood-card-3');
            if (card) card.classList.add('ring-2', 'ring-[#C85A17]', 'bg-[#F2ECE4]/30');
            if (icon) icon.textContent = '🪻';
            if (title) title.textContent = 'Nến Thơm Orchid Veil (100gr)';
            if (desc) desc.textContent = 'Hoa lan tím đan xen gỗ đàn hương Mysore sâu lắng — tạo không gian tĩnh tại thuần khiết để làm việc sâu hoặc thư giãn.';
            if (price) price.textContent = '120.000₫';
            selectedMoodProduct = { name: 'Nến Thơm Orchid Veil (100gr)', price: 120000, img: baseThemeUrl + '/assets/images/orchid-veil.png' };
        }

        if (resultBox) {
            resultBox.classList.remove('hidden');
        }
    }

    function addSelectedMoodToCart() {
        if (selectedMoodProduct) {
            addToCart(selectedMoodProduct.name, selectedMoodProduct.price, selectedMoodProduct.img);
        }
    }

    function scrollToScentMatcher() {
        const target = document.getElementById('scent-matcher');
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        } else {
            window.location.href = baseSiteUrl + 'quay-chon-huong/';
        }
    }

    function submitOrder() {
        if (cart.length === 0) {
            alert('Vui lòng chọn ít nhất 1 sản phẩm vào giỏ!');
            return;
        }

        const nameInput = document.getElementById('order-name');
        const phoneInput = document.getElementById('order-phone');
        const addrInput = document.getElementById('order-address');
        const noteInput = document.getElementById('order-note');

        const name = nameInput ? nameInput.value.trim() : '';
        const phone = phoneInput ? phoneInput.value.trim() : '';
        const address = addrInput ? addrInput.value.trim() : '';
        const note = noteInput ? noteInput.value.trim() : '';

        if (!name || !phone || !address) {
            alert('Vui lòng điền đầy đủ Họ tên, Số điện thoại và Địa chỉ giao hàng.');
            return;
        }

        const totalAmount = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        const itemsSummary = cart.map(item => `${item.qty}x ${item.name}`).join(', ');
        const payMethodEl = document.querySelector('input[name="pay-method"]:checked');
        const payMethod = payMethodEl ? payMethodEl.value : 'vietqr';
        const orderId = 'TC' + Math.floor(1000 + Math.random() * 9000);

        const popOrderId = document.getElementById('popup-order-id');
        const popAmount = document.getElementById('popup-amount');
        const popQrBox = document.getElementById('popup-qr-box');
        const popQrImg = document.getElementById('popup-qr-img');
        const popModal = document.getElementById('qr-popup');
        const popThankyouLink = document.getElementById('popup-thankyou-link');

        if (popOrderId) popOrderId.textContent = orderId;
        if (popAmount) popAmount.textContent = totalAmount.toLocaleString('vi-VN') + '₫';
        if (popThankyouLink) {
            popThankyouLink.href = `${baseSiteUrl}hoan-tat-don-hang/?order_id=${encodeURIComponent(orderId)}&amount=${totalAmount}&method=${encodeURIComponent(payMethod)}`;
        }

        if (payMethod === 'vietqr') {
            const bankId = 'MB';
            const accountNo = '0385315581';
            const desc = encodeURIComponent(`TOUCHIE ${orderId} ${phone}`);
            const qrUrl = `https://img.vietqr.io/image/${bankId}-${accountNo}-compact.png?amount=${totalAmount}&addInfo=${desc}&accountName=TOUCHIE%20VIETNAM`;
            if (popQrImg) popQrImg.src = qrUrl;
            if (popQrBox) popQrBox.style.display = 'block';
        } else {
            if (popQrBox) popQrBox.style.display = 'none';
        }

        if (typeof touchieData !== 'undefined' && touchieData.ajaxUrl) {
            const formData = new FormData();
            formData.append('action', 'touchie_submit_order');
            formData.append('nonce', touchieData.nonce);
            formData.append('name', name);
            formData.append('phone', phone);
            formData.append('address', address);
            formData.append('note', note);
            formData.append('method', payMethod);
            formData.append('total', totalAmount);
            formData.append('items', itemsSummary);
            formData.append('order_id', orderId);

            fetch(touchieData.ajaxUrl, {
                method: 'POST',
                body: formData
            }).catch(function(err) {});
        }

        closeDrawer();
        if (popModal) popModal.classList.remove('hidden');
    }

    function closeQrPopup() {
        const popModal = document.getElementById('qr-popup');
        if (popModal) popModal.classList.add('hidden');
        cart = [];
        saveCart();
        renderCart();
        alert('Cảm ơn bạn đã tin tưởng lựa chọn Touchie Vietnam Boutique! Chúng tôi sẽ liên hệ trong ít phút.');
    }

    function trackOrder() {
        const inputEl = document.getElementById('tracking-query-input');
        const resBox  = document.getElementById('tracking-result-box');
        const errBox  = document.getElementById('tracking-error-box');
        const btnEl   = document.getElementById('tracking-submit-btn');

        if (!inputEl) return;
        const query = inputEl.value.trim();
        if (!query) return;

        if (btnEl) btnEl.textContent = 'Đang tra cứu...';
        if (resBox) resBox.classList.add('hidden');
        if (errBox) errBox.classList.add('hidden');

        const formData = new FormData();
        formData.append('action', 'touchie_track_order');
        formData.append('query', query);
        if (typeof touchieData !== 'undefined' && touchieData.nonce) {
            formData.append('nonce', touchieData.nonce);
        }

        const ajaxEndpoint = (typeof touchieData !== 'undefined' && touchieData.ajaxUrl) ? touchieData.ajaxUrl : '/wp-admin/admin-ajax.php';

        fetch(ajaxEndpoint, {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(res => {
            if (btnEl) btnEl.textContent = 'Tra Cứu Ngay';
            if (res && res.success && res.data) {
                const d = res.data;
                document.getElementById('track-res-id').textContent = d.order_id || query;
                document.getElementById('track-res-status').textContent = d.status || 'Đang xử lý';
                document.getElementById('track-res-name').textContent = d.name || 'Khách hàng Touchie';
                document.getElementById('track-res-date').textContent = d.date || 'Hôm nay';
                document.getElementById('track-res-items').textContent = d.items || 'Nến thơm nghệ thuật Touchie Vietnam';
                document.getElementById('track-res-method').textContent = d.method || 'Chuyển khoản VietQR';
                document.getElementById('track-res-total').textContent = Number(d.total || 0).toLocaleString('vi-VN') + '₫';
                if (resBox) resBox.classList.remove('hidden');
            } else {
                if (errBox) {
                    errBox.textContent = (res && res.data && res.data.message) ? res.data.message : 'Không tìm thấy đơn hàng. Vui lòng liên hệ Zalo 0385 315 581.';
                    errBox.classList.remove('hidden');
                }
            }
        })
        .catch(() => {
            if (btnEl) btnEl.textContent = 'Tra Cứu Ngay';
        });
    }

    function submitInquiry(type) {
        const formData = new FormData();
        formData.append('action', 'touchie_submit_inquiry');
        formData.append('inquiry_type', type);
        if (typeof touchieData !== 'undefined' && touchieData.nonce) {
            formData.append('nonce', touchieData.nonce);
        }

        let feedbackEl = null;

        if (type === 'b2b') {
            formData.append('name', (document.getElementById('b2b-name') || {}).value || '');
            formData.append('phone', (document.getElementById('b2b-phone') || {}).value || '');
            formData.append('company', (document.getElementById('b2b-company') || {}).value || '');
            formData.append('quantity', (document.getElementById('b2b-qty') || {}).value || '');
            formData.append('message', (document.getElementById('b2b-message') || {}).value || '');
            feedbackEl = document.getElementById('b2b-form-feedback');
        } else {
            formData.append('name', (document.getElementById('contact-name') || {}).value || '');
            formData.append('phone', (document.getElementById('contact-phone') || {}).value || '');
            formData.append('email', (document.getElementById('contact-email') || {}).value || '');
            formData.append('message', (document.getElementById('contact-message') || {}).value || '');
            feedbackEl = document.getElementById('contact-form-feedback');
        }

        const ajaxEndpoint = (typeof touchieData !== 'undefined' && touchieData.ajaxUrl) ? touchieData.ajaxUrl : '/wp-admin/admin-ajax.php';

        fetch(ajaxEndpoint, {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(res => {
            if (feedbackEl) {
                feedbackEl.textContent = (res && res.data && res.data.message) ? res.data.message : 'Đã gửi yêu cầu thành công! Touchie Vietnam sẽ phản hồi bạn sớm nhất.';
                feedbackEl.classList.remove('hidden');
            }
        })
        .catch(() => {
            if (feedbackEl) {
                feedbackEl.textContent = 'Đã ghi nhận thông tin! Chuyên viên Touchie sẽ liên hệ với bạn ngay.';
                feedbackEl.classList.remove('hidden');
            }
        });
    }

    let channelToastTimer = null;

    function notifyPendingChannel(channelName) {
        const toastEl = document.getElementById('touchie-channel-toast');
        const titleEl = document.getElementById('channel-toast-title');
        const descEl  = document.getElementById('channel-toast-desc');

        if (titleEl) {
            titleEl.textContent = 'Kênh ' + (channelName || 'Mạng Xã Hội') + ' Đang Cập Nhật';
        }
        if (descEl) {
            descEl.textContent = 'Kênh ' + (channelName || 'này') + ' của Touchie Vietnam sẽ sớm ra mắt. Quý khách có thể kết nối ngay qua Facebook Fanpage hoặc đặt mua trực tiếp trên Gian hàng Shopee chính thức!';
        }

        if (toastEl) {
            toastEl.classList.remove('hidden');
            if (channelToastTimer) clearTimeout(channelToastTimer);
            channelToastTimer = setTimeout(function() {
                toastEl.classList.add('hidden');
            }, 6500);
        }
    }

    function closeChannelToast() {
        const toastEl = document.getElementById('touchie-channel-toast');
        if (toastEl) {
            toastEl.classList.add('hidden');
        }
        if (channelToastTimer) {
            clearTimeout(channelToastTimer);
        }
    }

    // Auto-initialize on DOM ready
    document.addEventListener('DOMContentLoaded', function() {
        initCandlelightMode();
        initScrollReveal();
        initCursorGlow();
        loadSavedCart();
        renderCart();
    });

    // Expose both namespaces and global shortcuts
    const TouchieApp = {
        toggleCandlelightMode,
        setAmbientScent,
        previewHeroScent,
        toggleMobileNav,
        openDrawer,
        closeDrawer,
        addToCart,
        addToCartWithQty,
        changeQty,
        removeFromCart,
        addBundle,
        renderCart,
        openQuickView,
        closeQuickView,
        filterShop,
        resetShopFilters,
        selectMood,
        addSelectedMoodToCart,
        scrollToScentMatcher,
        submitOrder,
        closeQrPopup,
        trackOrder,
        submitInquiry,
        notifyPendingChannel,
        closeChannelToast
    };

    window.TouchieApp = TouchieApp;
    window.toggleMobileNav = toggleMobileNav;
    window.openDrawer = openDrawer;
    window.closeDrawer = closeDrawer;
    window.addToCart = addToCart;
    window.changeQty = changeQty;
    window.removeFromCart = removeFromCart;
    window.addBundle = addBundle;
    window.renderCart = renderCart;
    window.openQuickView = openQuickView;
    window.closeQuickView = closeQuickView;
    window.selectMood = selectMood;
    window.addSelectedMoodToCart = addSelectedMoodToCart;
    window.scrollToScentMatcher = scrollToScentMatcher;
    window.submitOrder = submitOrder;
    window.closeQrPopup = closeQrPopup;

})(window, document);
