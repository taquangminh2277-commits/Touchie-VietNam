/**
 * Touchie Vietnam Boutique - Main JavaScript
 * 
 * @package Touchie_Theme
 * @version 1.0.1
 */

(function(window, document) {
    'use strict';

    // State Giỏ hàng
    let cart = [];

    // Danh mục dữ liệu QuickView
    const productData = {
        'warm-orange': {
            title: 'Warm Orange (100gr)',
            badge: 'Bestseller',
            price: 149000,
            desc: 'Hương cam vàng mọng nước chín đượm, hòa quyện hương thông Siberi thanh mát và hổ phách ấm nồng. Thích hợp xua tan áp lực và làm mới không gian.',
            img: (typeof touchieData !== 'undefined' ? touchieData.themeUrl : '') + '/assets/images/warm-orange.png'
        },
        'creamy-butter': {
            title: 'Creamy Butter (100gr)',
            badge: 'Gourmand Sweet',
            price: 149000,
            desc: 'Vị béo ngậy ngọt dịu của bơ hạt mỡ kết hợp vani Madagascar và hạnh nhân nướng. Êm ái, ấm cúng và vỗ về cảm xúc như bước vào tiệm bánh.',
            img: (typeof touchieData !== 'undefined' ? touchieData.themeUrl : '') + '/assets/images/creamy-butter.png'
        },
        'orchid-veil': {
            title: 'Orchid Veil (100gr)',
            badge: 'Floral & Sandalwood',
            price: 149000,
            desc: 'Hương phong lan dại thanh khiết, quả lê tươi mọng kết hợp gỗ đàn hương Mysore trầm lắng. Tinh tế, thanh lọc tâm trí và thích hợp cho góc thiền/làm việc.',
            img: (typeof touchieData !== 'undefined' ? touchieData.themeUrl : '') + '/assets/images/orchid-veil.png'
        }
    };

    let selectedMoodProduct = null;

    // Load Cart from localStorage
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

    // Toggle Mobile Navigation
    function toggleMobileNav() {
        const drawer = document.getElementById('mobile-nav-drawer');
        if (drawer) {
            drawer.classList.toggle('hidden');
        }
    }

    // Toggle Cart Drawer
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

    // Thêm sản phẩm vào giỏ
    function addToCart(name, price, img) {
        const existing = cart.find(i => i.name === name);
        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({ name, price, qty: 1, img: img || '' });
        }
        saveCart();
        renderCart();
        openDrawer();
    }

    // Điều chỉnh số lượng (+ / -)
    function changeQty(index, delta) {
        if (!cart[index]) return;
        cart[index].qty += delta;
        if (cart[index].qty <= 0) {
            cart.splice(index, 1);
        }
        saveCart();
        renderCart();
    }

    // Xóa khỏi giỏ
    function removeFromCart(index) {
        cart.splice(index, 1);
        saveCart();
        renderCart();
    }

    // Thêm combo nhanh
    function addBundle(type) {
        const themeUrl = typeof touchieData !== 'undefined' ? touchieData.themeUrl : '';
        if (type === 2) {
            addToCart('Combo 2 Hũ Nến Tự Chọn (Tiết kiệm 19k)', 279000, themeUrl + '/assets/images/warm-orange.png');
        } else if (type === 3) {
            addToCart('Set 3 Hũ The Signature Trio Giftset', 399000, themeUrl + '/assets/images/warm-orange.png');
        }
    }

    // Render giao diện giỏ hàng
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
                    <p class="text-xs text-boutique-mocha">Giỏ hàng của bạn đang trống.</p>
                    <a href="#collections" onclick="closeDrawer()" class="inline-block text-[11px] uppercase tracking-wider text-boutique-terracotta underline font-medium">Khám phá các mùi hương &rarr;</a>
                </div>
            `;
            totalEl.textContent = '0₫';
            if (progressBar) progressBar.style.width = '0%';
            if (progressText) progressText.innerHTML = 'Thêm 399.000₫ để nhận <b>Freeship toàn quốc</b>';
            if (shippingBadge) {
                shippingBadge.textContent = 'Chưa đạt';
                shippingBadge.className = 'font-semibold text-boutique-terracotta';
            }
            return;
        }

        let total = 0;
        itemsEl.innerHTML = cart.map((item, idx) => {
            const itemTotal = item.price * item.qty;
            total += itemTotal;
            return `
                <div class="flex items-center justify-between gap-3 pb-3 border-b border-boutique-sand text-xs">
                    <div class="w-12 h-12 bg-boutique-bg border border-boutique-sand flex-shrink-0 overflow-hidden flex items-center justify-center">
                        ${item.img ? `<img src="${item.img}" alt="${item.name}" class="w-full h-full object-cover">` : '<span class="text-lg">🕯️</span>'}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-boutique-dark truncate">${item.name}</p>
                        <p class="text-boutique-mocha text-[11px] mt-0.5">${item.price.toLocaleString('vi-VN')}₫</p>
                        
                        <div class="flex items-center gap-2 mt-1.5">
                            <button type="button" onclick="changeQty(${idx}, -1)" class="w-5 h-5 rounded border border-boutique-sand bg-white text-boutique-dark flex items-center justify-center hover:bg-boutique-sand text-[11px]">-</button>
                            <span class="font-medium text-xs px-1">${item.qty}</span>
                            <button type="button" onclick="changeQty(${idx}, 1)" class="w-5 h-5 rounded border border-boutique-sand bg-white text-boutique-dark flex items-center justify-center hover:bg-boutique-sand text-[11px]">+</button>
                        </div>
                    </div>

                    <div class="text-right flex flex-col items-end gap-1">
                        <span class="font-semibold text-boutique-dark">${itemTotal.toLocaleString('vi-VN')}₫</span>
                        <button type="button" onclick="removeFromCart(${idx})" class="text-boutique-mocha hover:text-red-600 text-sm p-1" title="Xóa món này">&times;</button>
                    </div>
                </div>
            `;
        }).join('');

        totalEl.textContent = total.toLocaleString('vi-VN') + '₫';

        // Freeship 399.000đ
        const freeshipTarget = 399000;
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
                shippingBadge.className = 'font-semibold text-boutique-terracotta';
            }
        }
    }

    // Modal Quick View
    function openQuickView(slug) {
        const data = productData[slug];
        if (!data) return;

        const modal = document.getElementById('quickview-modal');
        if (!modal) return;

        const qvTitle = document.getElementById('qv-title');
        const qvBadge = document.getElementById('qv-badge');
        const qvPrice = document.getElementById('qv-price');
        const qvDesc  = document.getElementById('qv-desc');
        const qvImg   = document.getElementById('qv-img');
        const btnAdd  = document.getElementById('qv-btn-add');

        if (qvTitle) qvTitle.textContent = data.title;
        if (qvBadge) qvBadge.textContent = data.badge;
        if (qvPrice) qvPrice.textContent = data.price.toLocaleString('vi-VN') + '₫';
        if (qvDesc)  qvDesc.textContent = data.desc;
        if (qvImg)   qvImg.src = data.img;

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

    // Interactive Mood Matcher
    function selectMood(type) {
        const themeUrl = typeof touchieData !== 'undefined' ? touchieData.themeUrl : '';
        document.querySelectorAll('.mood-card').forEach(card => card.classList.remove('ring-2', 'ring-boutique-terracotta', 'bg-boutique-sand/20'));

        const resultBox = document.getElementById('mood-result-box');
        const icon = document.getElementById('mood-res-icon');
        const title = document.getElementById('mood-res-title');
        const desc = document.getElementById('mood-res-desc');
        const price = document.getElementById('mood-res-price');

        if (type === 'warm-orange') {
            const card = document.getElementById('mood-card-1');
            if (card) card.classList.add('ring-2', 'ring-boutique-terracotta', 'bg-boutique-sand/20');
            if (icon) icon.textContent = '🍊';
            if (title) title.textContent = 'Nến Thơm Warm Orange (100gr)';
            if (desc) desc.textContent = 'Cam vàng ngọt mọng kết hợp gỗ thông và hổ phách — tiếp thêm nguồn năng lượng tích cực và ấm áp cho ngày mới.';
            if (price) price.textContent = '149.000₫';
            selectedMoodProduct = { name: 'Warm Orange (100gr)', price: 149000, img: themeUrl + '/assets/images/warm-orange.png' };
        } else if (type === 'creamy-butter') {
            const card = document.getElementById('mood-card-2');
            if (card) card.classList.add('ring-2', 'ring-boutique-terracotta', 'bg-boutique-sand/20');
            if (icon) icon.textContent = '🧁';
            if (title) title.textContent = 'Nến Thơm Creamy Butter (100gr)';
            if (desc) desc.textContent = 'Vani béo mịn và bánh nướng tươi — ôm ấp vỗ về tâm trí, đưa bạn vào giấc ngủ êm đềm như một cái ôm ấm.';
            if (price) price.textContent = '149.000₫';
            selectedMoodProduct = { name: 'Creamy Butter (100gr)', price: 149000, img: themeUrl + '/assets/images/creamy-butter.png' };
        } else if (type === 'orchid-veil') {
            const card = document.getElementById('mood-card-3');
            if (card) card.classList.add('ring-2', 'ring-boutique-terracotta', 'bg-boutique-sand/20');
            if (icon) icon.textContent = '🪻';
            if (title) title.textContent = 'Nến Thơm Orchid Veil (100gr)';
            if (desc) desc.textContent = 'Hoa lan tím đan xen gỗ đàn hương Mysore sâu lắng — tạo không gian tĩnh tại thuần khiết để làm việc sâu hoặc thư giãn.';
            if (price) price.textContent = '149.000₫';
            selectedMoodProduct = { name: 'Orchid Veil (100gr)', price: 149000, img: themeUrl + '/assets/images/orchid-veil.png' };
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
        }
    }

    // Submit Order & VietQR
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
        const payMethodEl = document.querySelector('input[name="pay-method"]:checked');
        const payMethod = payMethodEl ? payMethodEl.value : 'vietqr';
        const orderId = 'TC' + Math.floor(1000 + Math.random() * 9000);

        const popOrderId = document.getElementById('popup-order-id');
        const popAmount = document.getElementById('popup-amount');
        const popQrBox = document.getElementById('popup-qr-box');
        const popQrImg = document.getElementById('popup-qr-img');
        const popModal = document.getElementById('qr-popup');

        if (popOrderId) popOrderId.textContent = orderId;
        if (popAmount) popAmount.textContent = totalAmount.toLocaleString('vi-VN') + '₫';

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

        // Fire asynchronous background order notification to WordPress backend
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

    // Auto-initialize on DOM ready
    document.addEventListener('DOMContentLoaded', function() {
        loadSavedCart();
        renderCart();
    });

    // Expose both namespaces and global shortcuts
    const TouchieApp = {
        toggleMobileNav,
        openDrawer,
        closeDrawer,
        addToCart,
        changeQty,
        removeFromCart,
        addBundle,
        renderCart,
        openQuickView,
        closeQuickView,
        selectMood,
        addSelectedMoodToCart,
        scrollToScentMatcher,
        submitOrder,
        closeQrPopup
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
