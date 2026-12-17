-- ====================================================================
-- TOUCHIE VIETNAM - SEED DATA FOR OMNICHANNEL APP
-- ====================================================================

-- 1. NẠP DỮ LIỆU KÊNH (CHANNELS)
INSERT INTO channels (id, name, platform_type, status, last_synced_at) VALUES
('website', 'Website Touchie.vn', 'woocommerce', 'active', NOW()),
('shopee', 'Gian Hàng Shopee Mall', 'shopee', 'active', NOW() - INTERVAL '3 minutes'),
('tiktok', 'TikTok Shop Vietnam', 'tiktok', 'active', NOW() - INTERVAL '7 minutes'),
('facebook', 'Facebook Fanpage & Inbox', 'meta', 'active', NOW() - INTERVAL '12 minutes')
ON CONFLICT (id) DO UPDATE SET status = EXCLUDED.status, last_synced_at = EXCLUDED.last_synced_at;

-- 2. NẠP DỮ LIỆU SẢN PHẨM NÒNG CỐT (PRODUCTS & INVENTORY)
INSERT INTO products (id, sku, name, scent_category, base_price, cost_price, inventory_quantity, low_stock_threshold, image_url) VALUES
('SKU-WARM-ORANGE', 'TC-WO-100G', 'Nến Thơm Warm Orange (100gr)', 'Hương Cam Chín & Gỗ Thông', 120000.00, 42000.00, 148, 30, 'https://touchie.vn/wp-content/themes/touchie-v159/assets/images/touchie-warm-orange-candle.png'),
('SKU-CREAMY-BUTTER', 'TC-CB-100G', 'Nến Thơm Creamy Butter (100gr)', 'Hương Bơ Béo & Vani Ngọt', 120000.00, 42000.00, 92, 30, 'https://touchie.vn/wp-content/themes/touchie-v159/assets/images/touchie-creamy-butter-candle.png'),
('SKU-ORCHID-VEIL', 'TC-OV-100G', 'Nến Thơm Orchid Veil (100gr)', 'Hương Hoa Lan Tím & Đàn Hương', 120000.00, 45000.00, 18, 30, 'https://touchie.vn/wp-content/themes/touchie-v159/assets/images/touchie-orchid-veil-candle.png'),
('SKU-GIFTSET-TRIO', 'TC-GS-TRIO', 'Hộp Quà Tặng 3 Hũ Trio Signature', 'Set Đủ 3 Mùi + Diêm Vintage & Thiệp', 324000.00, 120000.00, 45, 20, 'https://touchie.vn/wp-content/themes/touchie-v159/assets/images/touchie-giftset-trio-box.png')
ON CONFLICT (id) DO UPDATE SET 
    inventory_quantity = EXCLUDED.inventory_quantity,
    base_price = EXCLUDED.base_price;

-- 3. NẠP ĐƠN HÀNG HÔM NAY TỪ CÁC KÊNH (MOCK ORDERS)
INSERT INTO orders (id, channel_id, channel_order_id, customer_name, customer_phone, customer_address, payment_method, payment_status, fulfillment_status, subtotal, shipping_fee, discount_amount, total_amount, platform_fee, note, created_at) VALUES
('ORD-20261030-001', 'shopee', '261030SPX98102', 'Nguyễn Thị Hồng Hạnh', '0982345***', 'Quận 1, TP. Hồ Chí Minh', 'shopee_pay', 'paid', 'confirmed', 324000.00, 0.00, 0.00, 324000.00, 29160.00, 'Giao giờ hành chính giúp em', NOW() - INTERVAL '8 minutes'),
('ORD-20261030-002', 'website', 'TC-2089', 'Trần Bảo Anh', '0912456***', 'Cầu Giấy, Hà Nội', 'vietqr', 'paid', 'shipping', 240000.00, 20000.00, 0.00, 260000.00, 0.00, 'Viết thiệp: Chúc bạn sinh nhật an yên!', NOW() - INTERVAL '25 minutes'),
('ORD-20261030-003', 'tiktok', 'TT-892104921', 'Lê Hoàng Long', '0903889***', 'Hải Châu, Đà Nẵng', 'tiktok_pay', 'paid', 'delivered', 120000.00, 15000.00, 0.00, 135000.00, 9450.00, 'Mua trên video review nến cam', NOW() - INTERVAL '1 hour 15 minutes'),
('ORD-20261030-004', 'facebook', 'FB-MSG-4412', 'Vũ Mai Phương', '0389112***', 'Đống Đa, Hà Nội', 'cod', 'pending', 'confirmed', 324000.00, 0.00, 0.00, 324000.00, 0.00, 'Chốt qua tin nhắn tư vấn set quà', NOW() - INTERVAL '2 hours 10 minutes'),
('ORD-20261030-005', 'website', 'TC-2088', 'Đỗ Minh Trí', '0977221***', 'Hoàn Kiếm, Hà Nội', 'cod', 'pending', 'delivered', 120000.00, 20000.00, 0.00, 140000.00, 0.00, 'Giao trước 5h chiều', NOW() - INTERVAL '3 hours 40 minutes')
ON CONFLICT (id) DO NOTHING;

-- 4. CHI TIẾT SẢN PHẨM TRONG ĐƠN (ORDER ITEMS)
INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, total_price) VALUES
('ORD-20261030-001', 'SKU-GIFTSET-TRIO', 'Hộp Quà Tặng 3 Hũ Trio Signature', 1, 324000.00, 324000.00),
('ORD-20261030-002', 'SKU-WARM-ORANGE', 'Nến Thơm Warm Orange (100gr)', 2, 120000.00, 240000.00),
('ORD-20261030-003', 'SKU-CREAMY-BUTTER', 'Nến Thơm Creamy Butter (100gr)', 1, 120000.00, 120000.00),
('ORD-20261030-004', 'SKU-GIFTSET-TRIO', 'Hộp Quà Tặng 3 Hũ Trio Signature', 1, 324000.00, 324000.00),
('ORD-20261030-005', 'SKU-ORCHID-VEIL', 'Nến Thơm Orchid Veil (100gr)', 1, 120000.00, 120000.00)
ON CONFLICT DO NOTHING;

-- 5. THÔNG BÁO TỨC THÌ (NOTIFICATIONS)
INSERT INTO notifications (type, title, content, channel_id, order_id, is_read, created_at) VALUES
('new_order', 'Đơn hàng mới từ Shopee Mall!', 'Khách Nguyễn Thị Hồng Hạnh vừa đặt 1x Set Hộp Quà Trio (324.000₫)', 'shopee', 'ORD-20261030-001', false, NOW() - INTERVAL '8 minutes'),
('low_stock', 'Cảnh báo tồn kho: Nến Orchid Veil', 'Hũ Orchid Veil hiện chỉ còn 18 hũ trong kho (dưới ngưỡng an toàn 30 hũ). Vui lòng lên kế hoạch đổ sáp bổ sung.', NULL, NULL, false, NOW() - INTERVAL '45 minutes'),
('new_order', 'Đơn hàng mới từ Website!', 'Khách Trần Bảo Anh vừa thanh toán thành công 260.000₫ qua VietQR', 'website', 'ORD-20261030-002', true, NOW() - INTERVAL '25 minutes')
ON CONFLICT DO NOTHING;
