/**
 * Touchie Vietnam - WooCommerce Connector
 * Kết nối lấy dữ liệu sản phẩm & đơn hàng trực tiếp từ WooCommerce REST API (https://touchie.vn)
 */

export class WooCommerceConnector {
  constructor(baseUrl = process.env.WC_BASE_URL || 'https://touchie.vn',
              consumerKey = process.env.WC_CONSUMER_KEY || '',
              consumerSecret = process.env.WC_CONSUMER_SECRET || '') {
    this.baseUrl = baseUrl.replace(/\/$/, '');
    this.consumerKey = consumerKey;
    this.consumerSecret = consumerSecret;
    this.name = 'Website Touchie.vn';
    this.channelId = 'website';
  }

  getAuthHeader() {
    return 'Basic ' + Buffer.from(`${this.consumerKey}:${this.consumerSecret}`).toString('base64');
  }

  /**
   * Lấy danh sách đơn hàng thực tế từ WooCommerce REST API v3
   */
  async fetchLiveOrders(limit = 20) {
    try {
      const url = `${this.baseUrl}/wp-json/wc/v3/orders?per_page=${limit}&order=desc&orderby=date`;
      const res = await fetch(url, {
        headers: {
          'Authorization': this.getAuthHeader(),
          'Accept': 'application/json'
        }
      });
      if (!res.ok) {
        throw new Error(`WooCommerce API Error HTTP ${res.status}: ${res.statusText}`);
      }
      const data = await res.json();
      if (!Array.isArray(data)) return [];
      return data.map(o => this.normalizeWcOrder(o));
    } catch (err) {
      console.error('[WooCommerceConnector] fetchLiveOrders failed:', err.message);
      return [];
    }
  }

  /**
   * Lấy danh sách sản phẩm từ WooCommerce REST API v3
   */
  async fetchLiveProducts(limit = 50) {
    try {
      const url = `${this.baseUrl}/wp-json/wc/v3/products?per_page=${limit}&status=publish`;
      const res = await fetch(url, {
        headers: {
          'Authorization': this.getAuthHeader(),
          'Accept': 'application/json'
        }
      });
      if (!res.ok) {
        throw new Error(`WooCommerce API Error HTTP ${res.status}: ${res.statusText}`);
      }
      const data = await res.json();
      if (!Array.isArray(data)) return [];
      return data.map(p => ({
        id: `WC-${p.id}`,
        name: p.name,
        price: parseFloat(p.price || p.regular_price || 120000),
        stock: p.stock_quantity !== null ? p.stock_quantity : (p.stock_status === 'instock' ? 100 : 0),
        status: p.stock_status,
        permalink: p.permalink
      }));
    } catch (err) {
      console.error('[WooCommerceConnector] fetchLiveProducts failed:', err.message);
      return [];
    }
  }

  /**
   * Chuẩn hóa đơn hàng trả về từ WooCommerce REST API v3
   */
  normalizeWcOrder(wcOrder) {
    const total = parseFloat(wcOrder.total || 0);
    const billing = wcOrder.billing || {};
    const customerName = (billing.first_name || billing.last_name)
      ? `${billing.first_name || ''} ${billing.last_name || ''}`.trim()
      : 'Khách Hàng Web';
    const customerPhone = billing.phone || '098 *** 581';
    const address = billing.address_1 ? `${billing.address_1}, ${billing.city || 'Hà Nội'}` : 'Việt Nam';

    let itemsStr = 'Nến Thơm Touchie Vietnam';
    if (Array.isArray(wcOrder.line_items) && wcOrder.line_items.length > 0) {
      itemsStr = wcOrder.line_items.map(it => `${it.quantity}x ${it.name}`).join(', ');
    } else if (wcOrder.customer_note && wcOrder.customer_note.includes('SP:')) {
      const notePart = wcOrder.customer_note.split('SP:')[1];
      if (notePart) itemsStr = notePart.trim();
    }

    let status = 'On Delivery';
    if (wcOrder.status === 'completed' || wcOrder.status === 'delivered') {
      status = 'Delivered';
    } else if (wcOrder.status === 'cancelled' || wcOrder.status === 'failed') {
      status = 'Cancelled';
    } else if (wcOrder.status === 'processing') {
      status = 'On Delivery';
    }

    let paymentMethod = 'Thanh toán COD';
    if ((wcOrder.payment_method_title || '').toLowerCase().includes('vietqr') || (wcOrder.payment_method || '').includes('bacs')) {
      paymentMethod = 'Online (VietQR)';
    }

    return {
      id: `#${wcOrder.id}`,
      channelId: 'website',
      channelName: 'Website Touchie.vn',
      name: customerName,
      avatar: 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=80&h=80&q=80',
      payment: paymentMethod,
      location: address,
      status: status,
      contact: customerPhone,
      total: total,
      items: itemsStr,
      source: 'woocommerce_live',
      date: wcOrder.date_created || new Date().toISOString()
    };
  }

  /**
   * Chuẩn hóa webhook payload từ website
   */
  normalizeOrder(rawOrder) {
    const total = parseFloat(rawOrder.total || rawOrder.total_amount || 0);
    return {
      id: rawOrder.order_id ? `#${rawOrder.order_id.replace(/^TC/, '')}` : `#${Math.floor(45680 + Math.random() * 1000)}`,
      channelId: 'website',
      channelName: 'Website Touchie.vn',
      channelOrderId: String(rawOrder.order_id || 'TC-' + Date.now().toString().slice(-4)),
      customerName: rawOrder.name || rawOrder.billing?.first_name || 'Khách Hàng Web',
      customerPhone: rawOrder.phone || rawOrder.billing?.phone || '098 *** 581',
      address: rawOrder.address || (rawOrder.billing ? `${rawOrder.billing.address_1}, ${rawOrder.billing.city || 'Hà Nội'}` : 'Việt Nam'),
      items: rawOrder.items ? (typeof rawOrder.items === 'string' ? [{ name: rawOrder.items, qty: 1, price: total }] : rawOrder.items) : [{
        name: 'Nến Thơm Touchie Vietnam',
        qty: 1,
        price: total
      }],
      total: total,
      platformFee: 0,
      netRevenue: total,
      paymentMethod: (rawOrder.method || '').toLowerCase().includes('vietqr') ? 'Online (VietQR)' : 'Thanh toán COD',
      paymentStatus: (rawOrder.method || '').toLowerCase().includes('vietqr') ? 'paid' : 'pending',
      status: 'On Delivery',
      time: rawOrder.date || 'Vừa xong',
      timestamp: Date.now()
    };
  }

  /**
   * Health Check: Kiểm tra REST API xác thực và đo độ trễ
   */
  async checkHealth() {
    const start = Date.now();
    try {
      const res = await fetch(`${this.baseUrl}/wp-json/wc/v3/system_status`, {
        headers: {
          'Authorization': this.getAuthHeader(),
          'Accept': 'application/json'
        }
      });
      const latency = Date.now() - start;
      if (res.ok) {
        return {
          status: 'connected',
          latency: `${latency}ms`,
          lastSync: new Date().toLocaleTimeString('vi-VN'),
          message: 'Xác thực REST API v3 thành công • Đồng bộ 2 chiều',
          details: {
            baseUrl: this.baseUrl,
            auth: this.consumerKey ? 'Basic (configured via .env)' : 'Not configured'
          }
        };
      } else {
        return {
          status: 'warning',
          latency: `${latency}ms`,
          lastSync: new Date().toLocaleTimeString('vi-VN'),
          message: `REST API HTTP ${res.status}`
        };
      }
    } catch (err) {
      return {
        status: 'disconnected',
        latency: '0ms',
        lastSync: 'N/A',
        message: err.message
      };
    }
  }
}
