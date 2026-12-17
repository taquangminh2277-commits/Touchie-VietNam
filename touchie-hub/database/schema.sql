-- ====================================================================
-- TOUCHIE VIETNAM - OMNICHANNEL CENTRAL DATABASE SCHEMA (SUPABASE / POSTGRESQL)
-- Version: 1.0.0
-- Architecture: Winston (System Architect) & Amelia (Senior Software Engineer)
-- ====================================================================

-- 1. BẢNG KÊNH BÁN HÀNG (CHANNELS)
CREATE TABLE IF NOT EXISTS channels (
    id VARCHAR(32) PRIMARY KEY, -- 'website', 'shopee', 'tiktok', 'facebook'
    name VARCHAR(100) NOT NULL,
    platform_type VARCHAR(50) NOT NULL,
    status VARCHAR(20) DEFAULT 'active', -- 'active', 'syncing', 'error', 'paused'
    api_endpoint TEXT,
    access_token TEXT,
    refresh_token TEXT,
    token_expires_at TIMESTAMPTZ,
    last_synced_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 2. BẢNG SẢN PHẨM HỢP NHẤT (UNIFIED PRODUCTS & INVENTORY)
CREATE TABLE IF NOT EXISTS products (
    id VARCHAR(64) PRIMARY KEY, -- e.g. 'SKU-WARM-ORANGE-100G'
    sku VARCHAR(64) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    scent_category VARCHAR(100),
    base_price NUMERIC(12, 2) NOT NULL DEFAULT 120000.00,
    cost_price NUMERIC(12, 2) DEFAULT 45000.00,
    inventory_quantity INTEGER NOT NULL DEFAULT 100,
    low_stock_threshold INTEGER NOT NULL DEFAULT 30,
    image_url TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 3. BẢNG ÁNH XẠ SẢN PHẨM THEO TỪNG KÊNH (CHANNEL PRODUCT MAPPINGS)
CREATE TABLE IF NOT EXISTS channel_product_mappings (
    id SERIAL PRIMARY KEY,
    product_id VARCHAR(64) REFERENCES products(id) ON DELETE CASCADE,
    channel_id VARCHAR(32) REFERENCES channels(id) ON DELETE CASCADE,
    channel_item_id VARCHAR(128) NOT NULL, -- ID trên Shopee/TikTok/WooCommerce
    channel_sku VARCHAR(128),
    channel_price NUMERIC(12, 2),
    is_synced BOOLEAN DEFAULT TRUE,
    last_synced_at TIMESTAMPTZ DEFAULT NOW(),
    UNIQUE(channel_id, channel_item_id)
);

-- 4. BẢNG ĐƠN HÀNG HỢP NHẤT (UNIFIED ORDERS)
CREATE TABLE IF NOT EXISTS orders (
    id VARCHAR(64) PRIMARY KEY, -- Mã đơn hợp nhất, e.g. 'ORD-20261030-001'
    channel_id VARCHAR(32) REFERENCES channels(id) ON DELETE SET NULL,
    channel_order_id VARCHAR(128) NOT NULL, -- Mã đơn gốc trên Web/Shopee/TikTok/FB
    customer_name VARCHAR(150),
    customer_phone VARCHAR(30),
    customer_address TEXT,
    payment_method VARCHAR(50) DEFAULT 'cod', -- 'vietqr', 'cod', 'shopee_pay', 'tiktok_pay'
    payment_status VARCHAR(30) DEFAULT 'pending', -- 'pending', 'paid', 'refunded'
    fulfillment_status VARCHAR(30) DEFAULT 'pending', -- 'pending', 'confirmed', 'shipping', 'delivered', 'cancelled'
    subtotal NUMERIC(12, 2) NOT NULL DEFAULT 0.00,
    shipping_fee NUMERIC(12, 2) DEFAULT 0.00,
    discount_amount NUMERIC(12, 2) DEFAULT 0.00,
    total_amount NUMERIC(12, 2) NOT NULL DEFAULT 0.00,
    platform_fee NUMERIC(12, 2) DEFAULT 0.00, -- Phí sàn (Shopee ~8-12%, TikTok ~5-8%)
    net_revenue NUMERIC(12, 2) GENERATED ALWAYS AS (total_amount - platform_fee) STORED,
    note TEXT,
    raw_payload JSONB, -- Lưu payload JSON nguyên bản từ Webhook để audit
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW(),
    UNIQUE(channel_id, channel_order_id)
);

-- 5. BẢNG CHI TIẾT ĐƠN HÀNG (ORDER ITEMS)
CREATE TABLE IF NOT EXISTS order_items (
    id SERIAL PRIMARY KEY,
    order_id VARCHAR(64) REFERENCES orders(id) ON DELETE CASCADE,
    product_id VARCHAR(64) REFERENCES products(id) ON DELETE SET NULL,
    product_name VARCHAR(255) NOT NULL,
    quantity INTEGER NOT NULL DEFAULT 1,
    unit_price NUMERIC(12, 2) NOT NULL DEFAULT 0.00,
    total_price NUMERIC(12, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- 6. BẢNG THÔNG BÁO TỨC THÌ (REALTIME NOTIFICATIONS & ALERTS)
CREATE TABLE IF NOT EXISTS notifications (
    id SERIAL PRIMARY KEY,
    type VARCHAR(50) NOT NULL, -- 'new_order', 'low_stock', 'token_expiring', 'sync_error'
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    channel_id VARCHAR(32) REFERENCES channels(id) ON DELETE CASCADE,
    order_id VARCHAR(64) REFERENCES orders(id) ON DELETE CASCADE,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- 7. BẢNG TỔNG HỢP CHỈ SỐ DOANH THU HÀNG NGÀY (DAILY AGGREGATED METRICS)
CREATE TABLE IF NOT EXISTS daily_metrics (
    date DATE NOT NULL,
    channel_id VARCHAR(32) REFERENCES channels(id) ON DELETE CASCADE,
    gross_revenue NUMERIC(14, 2) DEFAULT 0.00,
    net_revenue NUMERIC(14, 2) DEFAULT 0.00,
    total_orders INTEGER DEFAULT 0,
    completed_orders INTEGER DEFAULT 0,
    cancelled_orders INTEGER DEFAULT 0,
    aov NUMERIC(12, 2) DEFAULT 0.00, -- Average Order Value (Giá trị đơn trung bình)
    PRIMARY KEY(date, channel_id)
);

-- INDEXES TĂNG TỐC ĐỘ TRUY VẤN
CREATE INDEX IF NOT EXISTS idx_orders_channel_id ON orders(channel_id);
CREATE INDEX IF NOT EXISTS idx_orders_created_at ON orders(created_at DESC);
CREATE INDEX IF NOT EXISTS idx_orders_fulfillment_status ON orders(fulfillment_status);
CREATE INDEX IF NOT EXISTS idx_order_items_order_id ON order_items(order_id);
CREATE INDEX IF NOT EXISTS idx_notifications_is_read ON notifications(is_read);
