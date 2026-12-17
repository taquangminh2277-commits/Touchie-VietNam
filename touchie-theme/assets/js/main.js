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
            badge: '🍊 Mùi hương được thương nhất',
            notes: 'Cam Chín • Gỗ Ấm • Hổ Phách',
            img: baseThemeUrl + '/assets/images/warm-orange.webp'
        },
        'creamy-butter': {
            primary: 'rgba(235, 190, 115, 0.32)',
            secondary: 'rgba(217, 130, 43, 0.15)',
            title: 'Creamy Butter',
            badge: '🧁 Ngọt ngào êm ái',
            notes: 'Bơ Tươi • Vani • Hạnh Nhân',
            img: baseThemeUrl + '/assets/images/creamy-butter.webp'
        },
        'orchid-veil': {
            primary: 'rgba(142, 124, 147, 0.30)',
            secondary: 'rgba(197, 168, 128, 0.15)',
            title: 'Orchid Veil',
            badge: '🪻 Thanh yên dịu mát',
            notes: 'Sương Mai • Hoa Phong Lan • Gỗ Đàn Hương',
            img: baseThemeUrl + '/assets/images/orchid-veil.webp'
        }
    };

    // Danh mục dữ liệu đầy đủ 7 sản phẩm cho QuickView
    const productData = {
        'warm-orange': {
            title: 'Nến Thơm Warm Orange (100gr)',
            badge: '🍊 Được thương nhất',
            price: 120000,
            desc: 'Sự kết hợp ấm áp giữa hương cam chín mọng, gỗ ấm mộc mạc và hổ phách dịu nhẹ — mang lại cảm giác thư thái, cân bằng và làm mới không gian sống của bạn.',
            img: baseThemeUrl + '/assets/images/warm-orange.webp',
            url: baseSiteUrl + 'san-pham/warm-orange/'
        },
        'creamy-butter': {
            title: 'Nến Thơm Creamy Butter (100gr)',
            badge: '🧁 Ngọt ngào êm ái',
            price: 120000,
            desc: 'Hòa quyện ngọt ngào giữa bơ tươi béo ngậy, vani êm dịu và hạnh nhân bùi thơm — mang lại cảm giác vỗ về, ấm áp như được cuộn tròn trong chiếc chăn êm.',
            img: baseThemeUrl + '/assets/images/creamy-butter.webp',
            url: baseSiteUrl + 'san-pham/creamy-butter/'
        },
        'orchid-veil': {
            title: 'Nến Thơm Orchid Veil (100gr)',
            badge: '🪻 Thanh yên dịu mát',
            price: 120000,
            desc: 'Nốt sương mai thanh mát kết hợp cùng hoa phong lan dịu dàng trên nền gỗ đàn hương trầm ấm — giúp không gian trở nên yên ả, tinh tế và thanh lọc tâm trí.',
            img: baseThemeUrl + '/assets/images/orchid-veil.webp',
            url: baseSiteUrl + 'san-pham/orchid-veil/'
        },
        'giftset-trio': {
            title: 'Hộp Quà 3 Hũ Thương Mến (Trio Giftset)',
            badge: '🎁 Tặng thiệp & Freeship',
            price: 324000,
            desc: 'Hộp quà cao cấp gồm trọn bộ 3 mùi hương nến thơm Touchie (Cam ấm, Bơ béo, Lan gỗ), tặng kèm lọ diêm gỗ dài vintage và thiệp thảo mộc viết tay — món quà tinh tế trao gửi cảm xúc trọn vẹn.',
            img: baseThemeUrl + '/assets/images/warm-orange.webp',
            url: baseSiteUrl + 'san-pham/giftset-trio/'
        },
        'combo-2-hu-tu-chon': {
            title: 'Combo Đôi Bạn Thân (2 Hũ Tự Chọn)',
            badge: '💛 Tiết kiệm 24k',
            price: 216000,
            desc: 'Một hũ để bàn làm việc, một hũ để góc đầu giường — hoặc rủ người bạn thân cùng chia sẻ 2 mùi hương yêu thích với giá thật hạt dẻ.',
            img: baseThemeUrl + '/assets/images/creamy-butter.webp',
            url: baseSiteUrl + 'san-pham/combo-2-hu-tu-chon/'
        },
        'bo-phu-kien-cham-soc-nen': {
            title: 'Bộ Chăm Nến Ngoan 3 Món (Đen Nhám)',
            badge: '✨ Phụ kiện xinh',
            price: 129000,
            desc: 'Trọn bộ kéo tỉa bấc, chuông chụp tắt nến không khói và khay đựng nhỏ xinh giúp hũ nến của bạn luôn sạch tinh tươm.',
            img: baseThemeUrl + '/assets/images/warm-orange.webp',
            url: baseSiteUrl + 'san-pham/bo-phu-kien-cham-soc-nen/'
        },
        'diem-go-dai-vintage': {
            title: 'Lọ Diêm Gỗ Dài Xinh Xắn (50 Que)',
            badge: '🔥 Ai cũng thích',
            price: 39000,
            desc: 'Lọ thủy tinh nút bần đựng 50 que diêm gỗ thông dài 10cm, có sẵn mặt quẹt dưới đáy lọ để bạn thắp nến sâu thật dễ và an toàn.',
            img: baseThemeUrl + '/assets/images/orchid-veil.webp',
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
        const isXmas = document.body.classList.contains('touchie-xmas');
        document.querySelectorAll('.touchie-flame-badge').forEach(el => {
            el.textContent = isNight ? '☀️' : '🕯️';
        });
        document.querySelectorAll('.candlelight-label').forEach(el => {
            if (isXmas) {
                el.textContent = isNight ? 'Bật Sáng Ban Ngày' : 'Đêm Nến Giáng Sinh';
            } else {
                el.textContent = isNight ? 'Bật đèn sáng lại' : 'Thắp nến nhỏ';
            }
        });
    }

    function toggleCandlelightMode() {
        const isNight = document.body.classList.toggle('candlelight-mode');
        const isXmas = document.body.classList.contains('touchie-xmas');
        if (isXmas) {
            document.body.classList.toggle('touchie-xmas-night', isNight);
        }
        updateCandlelightLabels(isNight);
        try {
            if (isXmas) {
                localStorage.setItem('touchie_xmas_night_mode', isNight ? '1' : '0');
            } else {
                localStorage.setItem('touchie_candlelight_mode', isNight ? '1' : '0');
            }
        } catch (e) {}
    }

    function initCandlelightMode() {
        const isXmas = document.body.classList.contains('touchie-xmas');
        if (isXmas) {
            let isNight = document.body.classList.contains('touchie-xmas-night');
            try {
                const savedXmas = localStorage.getItem('touchie_xmas_night_mode');
                if (savedXmas === '0') isNight = false;
                else if (savedXmas === '1') isNight = true;
            } catch (e) {}
            document.body.classList.toggle('candlelight-mode', isNight);
            document.body.classList.toggle('touchie-xmas-night', isNight);
            updateCandlelightLabels(isNight);
            return;
        }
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

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, function(ch) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[ch];
        });
    }

    function addToCart(name, price, img) {
        addToCartWithQty(name, price, img, 1, false);
    }

    function addToCartWithQty(name, price, img, qty, expressVietQr) {
        const amount = Math.max(1, parseInt(qty || 1, 10));
        const unitPrice = Math.max(0, parseInt(price || 0, 10));
        const existing = cart.find(i => i.name === name);
        if (existing) {
            existing.qty += amount;
        } else {
            cart.push({ name: String(name || ''), price: unitPrice, qty: amount, img: img || '' });
        }
        saveCart();
        renderCart();
        openDrawer();

        if (expressVietQr) {
            const vietqrRadio = document.getElementById('pay-method-vietqr') || document.querySelector('input[value="vietqr"]');
            if (vietqrRadio) vietqrRadio.checked = true;
            const nameInput = document.getElementById('cust-name') || document.getElementById('order-name');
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
            addToCart('Combo 2 Hũ Nến Tự Chọn (Tiết kiệm 24k)', 216000, baseThemeUrl + '/assets/images/creamy-butter.webp');
        } else if (type === 3) {
            addToCart('Set 3 Hũ The Signature Trio Giftset', 324000, baseThemeUrl + '/assets/images/warm-orange.webp');
        }
    }

    function renderCart() {
        const badgeEl = document.getElementById('cart-count-badge');
        const badgeMobileEl = document.getElementById('cart-count-badge-mobile');
        const itemsEl = document.getElementById('cart-items');
        const subtotalEl = document.getElementById('cart-subtotal');
        const shippingEl = document.getElementById('cart-shipping');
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
                    <p class="text-xs text-[#6B5344]">Giỏ hàng của quý khách hiện đang trống.</p>
                    <a href="${baseSiteUrl}cua-hang/" onclick="TouchieApp.closeDrawer()" class="inline-block text-xs tracking-wide text-[#C85A17] underline font-semibold">Khám phá bộ sưu tập mùi hương &rarr;</a>
                </div>
            `;
            if (subtotalEl) subtotalEl.textContent = '0₫';
            if (shippingEl) shippingEl.textContent = 'Miễn phí từ 324k';
            totalEl.textContent = '0₫';
            if (progressBar) progressBar.style.width = '0%';
            if (progressText) progressText.innerHTML = 'Chọn thêm 324.000₫ để tụi mình <b>Freeship toàn quốc</b> cho bạn nhé!';
            if (shippingBadge) {
                shippingBadge.textContent = 'Sắp đạt';
                shippingBadge.className = 'font-semibold text-[#C85A17]';
            }
            return;
        }

        let total = 0;
        itemsEl.innerHTML = cart.map((item, idx) => {
            const safeName = escapeHtml(item.name);
            const safeImg = escapeHtml(item.img);
            const itemPrice = Number(item.price) || 0;
            const itemQty = Number(item.qty) || 1;
            const itemTotal = itemPrice * itemQty;
            total += itemTotal;
            return `
                <div class="flex items-center justify-between gap-3 pb-3 border-b border-[#F2ECE4] text-xs">
                    <div class="w-12 h-12 bg-[#FAF7F2] border border-[#F2ECE4] rounded-xl flex-shrink-0 overflow-hidden flex items-center justify-center">
                        ${safeImg ? `<img src="${safeImg}" alt="${safeName}" class="w-full h-full object-cover">` : '<span class="text-lg">🕯️</span>'}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-[#1C1917] truncate">${safeName}</p>
                        <p class="text-[#6B5344] text-[11px] mt-0.5">${itemPrice.toLocaleString('vi-VN')}₫</p>
                        
                        <div class="flex items-center gap-2 mt-1.5">
                            <button type="button" onclick="TouchieApp.changeQty(${idx}, -1)" class="w-5 h-5 rounded-full border border-[#F2ECE4] bg-white text-[#1C1917] flex items-center justify-center hover:bg-[#F2ECE4] text-[11px]">-</button>
                            <span class="font-semibold text-xs px-1">${itemQty}</span>
                            <button type="button" onclick="TouchieApp.changeQty(${idx}, 1)" class="w-5 h-5 rounded-full border border-[#F2ECE4] bg-white text-[#1C1917] flex items-center justify-center hover:bg-[#F2ECE4] text-[11px]">+</button>
                        </div>
                    </div>

                    <div class="text-right flex flex-col items-end gap-1">
                        <span class="font-semibold text-[#1C1917]">${itemTotal.toLocaleString('vi-VN')}₫</span>
                        <button type="button" onclick="TouchieApp.removeFromCart(${idx})" class="text-[#6B5344] hover:text-red-600 text-sm p-1" title="Bỏ món này ra">&times;</button>
                    </div>
                </div>
            `;
        }).join('');

        const freeshipTarget = 324000;
        if (subtotalEl) subtotalEl.textContent = total.toLocaleString('vi-VN') + '₫';
        if (shippingEl) {
            shippingEl.textContent = (total >= freeshipTarget) ? 'Miễn phí (0₫)' : 'Miễn phí từ 324k';
        }
        totalEl.textContent = total.toLocaleString('vi-VN') + '₫';

        const progressPercent = Math.min(100, Math.round((total / freeshipTarget) * 100));
        if (progressBar) progressBar.style.width = `${progressPercent}%`;

        if (total >= freeshipTarget) {
            if (progressText) progressText.innerHTML = 'Đơn hàng của quý khách đã được <b>Miễn phí vận chuyển toàn quốc</b>.';
            if (shippingBadge) {
                shippingBadge.textContent = 'Được Freeship';
                shippingBadge.className = 'font-semibold text-green-700';
            }
        } else {
            const remaining = freeshipTarget - total;
            if (progressText) progressText.innerHTML = `Mua thêm <b>${remaining.toLocaleString('vi-VN')}₫</b> để được <b>Miễn phí vận chuyển toàn quốc</b>.`;
            if (shippingBadge) {
                shippingBadge.textContent = 'Sắp đạt';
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
            if (desc) desc.textContent = 'Thơm mùi cam chín mọng vừa bóc vỏ, quyện nốt gỗ ấm mộc mạc và hổ phách dịu êm — xua tan mệt mỏi và nạp lại năng lượng ấm áp cho bạn!';
            if (price) price.textContent = '120.000₫';
            selectedMoodProduct = { name: 'Nến Thơm Warm Orange (100gr)', price: 120000, img: baseThemeUrl + '/assets/images/warm-orange.webp' };
        } else if (type === 'creamy-butter') {
            const card = document.getElementById('mood-card-2');
            if (card) card.classList.add('ring-2', 'ring-[#C85A17]', 'bg-[#F2ECE4]/30');
            if (icon) icon.textContent = '🧁';
            if (title) title.textContent = 'Nến Thơm Creamy Butter (100gr)';
            if (desc) desc.textContent = 'Thơm ngậy vị bơ tươi và kem béo bồng bềnh, điểm xuyết hạnh nhân nướng giòn tan — ôm ấp tâm trí và ru bạn vào giấc ngủ thật sâu.';
            if (price) price.textContent = '120.000₫';
            selectedMoodProduct = { name: 'Nến Thơm Creamy Butter (100gr)', price: 120000, img: baseThemeUrl + '/assets/images/creamy-butter.webp' };
        } else if (type === 'orchid-veil') {
            const card = document.getElementById('mood-card-3');
            if (card) card.classList.add('ring-2', 'ring-[#C85A17]', 'bg-[#F2ECE4]/30');
            if (icon) icon.textContent = '🪻';
            if (title) title.textContent = 'Nến Thơm Orchid Veil (100gr)';
            if (desc) desc.textContent = 'Trong trẻo mùi sương mai sớm cùng hoa lan tím và gỗ đàn hương tĩnh lặng — tạo góc nhỏ bình yên để bạn đọc sách hay làm việc.';
            if (price) price.textContent = '120.000₫';
            selectedMoodProduct = { name: 'Nến Thơm Orchid Veil (100gr)', price: 120000, img: baseThemeUrl + '/assets/images/orchid-veil.webp' };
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
        const target = document.getElementById('products');
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        } else {
            window.location.href = baseSiteUrl + 'cua-hang/';
        }
    }

    let isSubmittingOrder = false;

    function finalizeOrderSuccess(finalOrderId, totalAmount, payMethod, phone) {
        const popOrderId = document.getElementById('popup-order-id');
        const popAmount = document.getElementById('popup-amount');
        const popQrBox = document.getElementById('popup-qr-box');
        const popQrImg = document.getElementById('popup-qr-img');
        const popModal = document.getElementById('qr-popup');
        const popThankyouLink = document.getElementById('popup-thankyou-link');

        if (popOrderId) popOrderId.textContent = finalOrderId;
        if (popAmount) popAmount.textContent = totalAmount.toLocaleString('vi-VN') + '₫';
        if (popThankyouLink) {
            popThankyouLink.href = `${baseSiteUrl}hoan-tat-don-hang/?order_id=${encodeURIComponent(finalOrderId)}&amount=${totalAmount}&method=${encodeURIComponent(payMethod)}`;
        }

        if (payMethod === 'vietqr') {
            const bankId = (typeof touchieData !== 'undefined' && touchieData.bankId) ? touchieData.bankId : 'ACB';
            const accountNo = (typeof touchieData !== 'undefined' && touchieData.bankAccount) ? touchieData.bankAccount : '27258741';
            const accountHolder = (typeof touchieData !== 'undefined' && touchieData.bankHolder) ? encodeURIComponent(touchieData.bankHolder) : 'DOAN%20NGOC%20MINH%20CHAU';
            const desc = encodeURIComponent(`TOUCHIE ${finalOrderId} ${phone}`);
            const qrUrl = `https://img.vietqr.io/image/${bankId}-${accountNo}-compact.png?amount=${totalAmount}&addInfo=${desc}&accountName=${accountHolder}`;
            if (popQrImg) popQrImg.src = qrUrl;
            if (popQrBox) popQrBox.style.display = 'block';
        } else {
            if (popQrBox) popQrBox.style.display = 'none';
        }

        cart = [];
        saveCart();
        renderCart();

        const formEl = document.getElementById('drawer-checkout-form');
        if (formEl && typeof formEl.reset === 'function') {
            formEl.reset();
        }

        closeDrawer();
        if (popModal) popModal.classList.remove('hidden');
    }

    function submitOrder(event) {
        if (event && typeof event.preventDefault === 'function') {
            event.preventDefault();
        }

        if (isSubmittingOrder) return;

        if (cart.length === 0) {
            alert('Vui lòng chọn ít nhất 1 sản phẩm vào giỏ hàng!');
            return;
        }

        const nameInput = document.getElementById('cust-name') || document.getElementById('order-name');
        const phoneInput = document.getElementById('cust-phone') || document.getElementById('order-phone');
        const addrInput = document.getElementById('cust-address') || document.getElementById('order-address');
        const noteInput = document.getElementById('cust-note') || document.getElementById('order-note');

        const name = nameInput ? nameInput.value.trim() : '';
        const phone = phoneInput ? phoneInput.value.trim() : '';
        const address = addrInput ? addrInput.value.trim() : '';
        const note = noteInput ? noteInput.value.trim() : '';

        if (!name || !phone || !address) {
            alert('Vui lòng điền đầy đủ Họ tên, Số điện thoại và Địa chỉ giao hàng.');
            return;
        }

        const cleanPhone = phone.replace(/\D+/g, '');
        if (cleanPhone.length < 9 || cleanPhone.length > 12) {
            alert('Số điện thoại chưa đúng định dạng (9 - 12 chữ số). Vui lòng kiểm tra lại.');
            if (phoneInput) phoneInput.focus();
            return;
        }

        const totalAmount = cart.reduce((sum, item) => sum + ((Number(item.price) || 0) * (Number(item.qty) || 1)), 0);
        if (totalAmount < 10000) {
            alert('Giá trị đơn hàng không hợp lệ. Bạn tải lại trang giúp tụi mình nhé!');
            return;
        }

        const itemsSummary = cart.map(item => `${item.qty}x ${item.name}`).join(', ');
        const payMethodEl = document.querySelector('input[name="payment-method"]:checked, input[name="pay-method"]:checked');
        const payMethod = payMethodEl ? payMethodEl.value : 'cod';
        const clientOrderId = 'TC' + Math.floor(100000 + Math.random() * 900000);

        const submitBtn = document.getElementById('btn-checkout-submit');
        const originalBtnText = submitBtn ? submitBtn.textContent : '💌 Gửi Đơn Hàng Ngay';
        isSubmittingOrder = true;
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = '⏳ Đang xử lý đơn hàng...';
        }

        const ajaxEndpoint = (typeof touchieData !== 'undefined' && touchieData.ajaxUrl) ? touchieData.ajaxUrl : '/wp-admin/admin-ajax.php';
        const formData = new FormData();
        formData.append('action', 'touchie_submit_order');
        if (typeof touchieData !== 'undefined' && touchieData.nonce) {
            formData.append('nonce', touchieData.nonce);
        }
        formData.append('name', name);
        formData.append('phone', phone);
        formData.append('address', address);
        formData.append('note', note);
        formData.append('method', payMethod);
        formData.append('total', totalAmount);
        formData.append('items', itemsSummary);
        formData.append('order_id', clientOrderId);

        fetch(ajaxEndpoint, {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(res => {
            isSubmittingOrder = false;
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalBtnText;
            }
            if (res && res.success === false && res.data && res.data.message) {
                alert(res.data.message);
                return;
            }
            const confirmedId = (res && res.data && res.data.order_id) ? res.data.order_id : clientOrderId;
            finalizeOrderSuccess(confirmedId, totalAmount, payMethod, cleanPhone);
        })
        .catch(() => {
            isSubmittingOrder = false;
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalBtnText;
            }
            alert('⚠️ Kết nối mạng bị gián đoạn nên đơn hàng chưa thể gửi đi. Quý khách vui lòng thử bấm "Gửi Đơn Hàng Ngay" lần nữa, hoặc nhắn Zalo 0385 315 581 để tụi mình hỗ trợ ngay nhé!');
        });
    }

    function closeQrPopup() {
        const popModal = document.getElementById('qr-popup');
        if (popModal) popModal.classList.add('hidden');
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
        .then(r => {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        })
        .then(res => {
            if (btnEl) btnEl.textContent = '🔍 Xem Đơn Ngay';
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
            if (btnEl) btnEl.textContent = '🔍 Xem Đơn Ngay';
            if (errBox) {
                errBox.textContent = '⚠️ Kết nối tra cứu đang gián đoạn. Bạn vui lòng bấm thử lại sau vài giây hoặc nhắn Zalo 0385 315 581 để tụi mình kiểm tra đơn giúp bạn ngay nhé!';
                errBox.classList.remove('hidden');
            }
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
        let formEl = null;

        if (type === 'b2b') {
            formData.append('name', (document.getElementById('b2b-name') || {}).value || '');
            formData.append('phone', (document.getElementById('b2b-phone') || {}).value || '');
            formData.append('company', (document.getElementById('b2b-company') || {}).value || '');
            formData.append('quantity', (document.getElementById('b2b-qty') || {}).value || '');
            formData.append('message', (document.getElementById('b2b-message') || {}).value || '');
            feedbackEl = document.getElementById('b2b-form-feedback');
            formEl = document.getElementById('b2b-quote-form');
        } else {
            formData.append('name', (document.getElementById('contact-name') || {}).value || '');
            formData.append('phone', (document.getElementById('contact-phone') || {}).value || '');
            formData.append('email', (document.getElementById('contact-email') || {}).value || '');
            formData.append('message', (document.getElementById('contact-message') || {}).value || '');
            feedbackEl = document.getElementById('contact-form-feedback');
            formEl = document.getElementById('contact-direct-form');
        }

        const ajaxEndpoint = (typeof touchieData !== 'undefined' && touchieData.ajaxUrl) ? touchieData.ajaxUrl : '/wp-admin/admin-ajax.php';
        const showFeedback = (msg, isError) => {
            if (!feedbackEl) return;
            feedbackEl.textContent = msg;
            feedbackEl.classList.remove('hidden', 'border-red-400', 'text-red-700', 'border-[#C85A17]');
            if (isError) {
                feedbackEl.classList.add('border-red-400', 'text-red-700');
            } else {
                feedbackEl.classList.add('border-[#C85A17]');
            }
        };

        fetch(ajaxEndpoint, {
            method: 'POST',
            body: formData
        })
        .then(r => {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        })
        .then(res => {
            if (res && res.success) {
                showFeedback((res.data && res.data.message) ? res.data.message : 'Đã gửi yêu cầu thành công! Touchie Vietnam sẽ phản hồi bạn sớm nhất.', false);
                if (formEl && typeof formEl.reset === 'function') {
                    formEl.reset();
                }
            } else {
                showFeedback((res && res.data && res.data.message) ? res.data.message : '⚠️ Yêu cầu chưa gửi được. Bạn vui lòng kiểm tra lại thông tin hoặc nhắn Zalo 0385 315 581 nhé!', true);
            }
        })
        .catch(() => {
            showFeedback('⚠️ Không thể gửi yêu cầu lúc này do gián đoạn kết nối. Bạn vui lòng thử gửi lại hoặc nhắn Zalo/Hotline 0385 315 581 để tụi mình hỗ trợ ngay nhé!', true);
        });
    }

    let channelToastTimer = null;

    function notifyPendingChannel(channelName) {
        const toastEl = document.getElementById('touchie-channel-toast');
        const titleEl = document.getElementById('channel-toast-title');
        const descEl  = document.getElementById('channel-toast-desc');

        if (titleEl) {
            titleEl.textContent = 'Kênh ' + (channelName || 'Mạng Xã Hội') + ' đang được tụi mình dọn nhà mới nè ~';
        }
        if (descEl) {
            descEl.textContent = 'Ngôi nhà nhỏ trên ' + (channelName || 'kênh này') + ' đang được tụi mình trang hoàng thêm chút nến thơm. Bạn ghé chơi Facebook Fanpage hoặc đặt nến trên Shopee cùng Touchie trước nha!';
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
        submitDrawerOrder: submitOrder,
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
    window.submitDrawerOrder = submitOrder;
    window.closeQrPopup = closeQrPopup;

})(window, document);
