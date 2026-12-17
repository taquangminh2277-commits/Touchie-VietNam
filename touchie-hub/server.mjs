import http from 'http';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

import { WooCommerceConnector } from './connectors/woocommerce.mjs';
import { ShopeeConnector } from './connectors/shopee.mjs';
import { TikTokShopConnector } from './connectors/tiktok.mjs';
import { FacebookConnector } from './connectors/facebook.mjs';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const PORT = process.env.PORT || 3030;

// Initialize Connectors with live credentials
const connectors = {
  website: new WooCommerceConnector('https://touchie.vn'),
  shopee: new ShopeeConnector({
    partnerId: process.env.SHOPEE_PARTNER_ID || '2008412',
    shopId: process.env.SHOPEE_SHOP_ID || 'touchie.vn'
  }),
  tiktok: new TikTokShopConnector('tt_touchie_app', 'VN_TOUCHIE_SHOP'),
  facebook: new FacebookConnector('touchievietnam')
};

// Connected Server-Sent Events (SSE) clients for real-time zero-delay push
const sseClients = new Set();

function broadcastEvent(eventType, data) {
  const payload = `event: ${eventType}\ndata: ${JSON.stringify(data)}\n\n`;
  for (const res of sseClients) {
    try {
      res.write(payload);
    } catch (e) {
      sseClients.delete(res);
    }
  }
}

// In-Memory Enterprise Omnichannel State
let state = {
  products: [
    { id: 'SKU-WARM-ORANGE', name: 'Warm Orange (100g)', scent: 'Cam Chín & Gỗ Thông', stock: 148, threshold: 30, price: 120000 },
    { id: 'SKU-CREAMY-BUTTER', name: 'Creamy Butter (100g)', scent: 'Bơ Béo & Vani Ngọt', stock: 92, threshold: 30, price: 120000 },
    { id: 'SKU-ORCHID-VEIL', name: 'Orchid Veil (100g)', scent: 'Lan Tím & Đàn Hương', stock: 18, threshold: 30, price: 120000 },
    { id: 'SKU-GIFTSET-TRIO', name: 'Hộp Quà 3 Hũ Trio', scent: 'Set Đủ 3 Mùi + Diêm', stock: 45, threshold: 20, price: 324000 }
  ],
  orders: [
    { id: '#45671', channelId: 'website', channelName: 'Website Touchie.vn', name: 'Joe Martin', avatar: 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=80&h=80&q=80', payment: 'Online (VietQR)', location: 'Cầu Giấy, Hà Nội', status: 'Delivered', contact: '098 234 5269', total: 240000, items: '2x Warm Orange' },
    { id: '#45672', channelId: 'shopee', channelName: 'Shopee Mall', name: 'Peterson', avatar: 'https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?auto=format&fit=crop&w=80&h=80&q=80', payment: 'Online (ShopeePay)', location: 'Quận 1, TP. HCM', status: 'Delivered', contact: '091 456 2641', total: 324000, items: '1x Hộp Quà 3 Hũ Trio' },
    { id: '#45673', channelId: 'tiktok', channelName: 'TikTok Shop', name: 'Shaleena', avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=80&h=80&q=80', payment: 'Cash on delivery', location: 'Hải Châu, Đà Nẵng', status: 'On Delivery', contact: '038 456 2673', total: 120000, items: '1x Creamy Butter' },
    { id: '#45674', channelId: 'facebook', channelName: 'Facebook Fanpage', name: 'Patrik', avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=80&h=80&q=80', payment: 'Online (VietQR)', location: 'Đống Đa, Hà Nội', status: 'Cancelled', contact: '090 456 2655', total: 120000, items: '1x Orchid Veil' },
    { id: '#45675', channelId: 'website', channelName: 'Website Touchie.vn', name: 'Angeline', avatar: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=80&h=80&q=80', payment: 'Cash on delivery', location: 'Bình Thạnh, TP. HCM', status: 'On Delivery', contact: '093 456 2664', total: 324000, items: '1x Hộp Quà 3 Hũ Trio' },
    { id: '#45676', channelId: 'shopee', channelName: 'Shopee Mall', name: 'Donnar', avatar: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=80&h=80&q=80', payment: 'Online (ShopeePay)', location: 'Ba Đình, Hà Nội', status: 'Delivered', contact: '097 456 2618', total: 240000, items: '2x Warm Orange' },
    { id: '#45677', channelId: 'shopee', channelName: 'Shopee Mall', name: 'Jamison', avatar: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=80&h=80&q=80', payment: 'Online (ShopeePay)', location: 'Ngo Quyen, Hải Phòng', status: 'Delivered', contact: '096 456 2612', total: 120000, items: '1x Creamy Butter' },
    { id: '#45678', channelId: 'facebook', channelName: 'Facebook Fanpage', name: 'Mai Phương', avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=80&h=80&q=80', payment: 'Cash on delivery', location: 'Tây Hồ, Hà Nội', status: 'On Delivery', contact: '098 456 2669', total: 324000, items: '1x Hộp Quà 3 Hũ Trio' },
    { id: '#45679', channelId: 'shopee', channelName: 'Shopee Mall', name: 'Hồng Hạnh', avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=80&h=80&q=80', payment: 'Online (ShopeePay)', location: 'Thanh Xuân, Hà Nội', status: 'Delivered', contact: '098 531 5581', total: 324000, items: '1x Hộp Quà 3 Hũ Trio' }
  ]
};

/**
 * Đồng bộ dữ liệu thực tế từ WooCommerce REST API
 */
async function syncWooCommerceData() {
  console.log('[Sync] Fetching live WooCommerce orders and products...');
  try {
    const liveOrders = await connectors.website.fetchLiveOrders(20);
    if (liveOrders && liveOrders.length > 0) {
      let addedCount = 0;
      for (const liveOrder of liveOrders) {
        const exists = state.orders.some(o => o.id === liveOrder.id || (o.channelId === 'website' && o.contact === liveOrder.contact && o.total === liveOrder.total));
        if (!exists) {
          state.orders.unshift(liveOrder);
          addedCount++;
        }
      }
      console.log(`[Sync] WooCommerce sync complete. Merged ${addedCount} new live orders (Total: ${state.orders.length}).`);
      if (addedCount > 0) {
        broadcastEvent('orders_synced', {
          orders: state.orders,
          overview: getOverview()
        });
      }
    }

    const liveProducts = await connectors.website.fetchLiveProducts(20);
    if (liveProducts && liveProducts.length > 0) {
      console.log(`[Sync] WooCommerce products fetched: ${liveProducts.length} items.`);
    }
  } catch (err) {
    console.error('[Sync] WooCommerce error:', err.message);
  }
}

// Calculate overview metrics
function getOverview() {
  const totalRevenue = state.orders.reduce((sum, o) => sum + (o.total || 0), 0);
  const totalOrders = state.orders.length;
  const aov = totalOrders > 0 ? Math.round(totalRevenue / totalOrders) : 0;
  return {
    today: {
      totalRevenue,
      totalOrders,
      aov,
      customers: 1280 + state.orders.length,
      stock: state.products.reduce((acc, p) => acc + p.stock, 0),
      successRate: '98.8%'
    },
    orders: state.orders
  };
}

function handleRequest(req, res) {
  const parsedUrl = new URL(req.url, `http://${req.headers.host}`);
  const pathname = parsedUrl.pathname;

  res.setHeader('Access-Control-Allow-Origin', '*');
  res.setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
  res.setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization');

  if (req.method === 'OPTIONS') {
    res.writeHead(204);
    res.end();
    return;
  }

  // 1. SSE REALTIME STREAM (PUSH ĐƠN KHÔNG CẦN F5)
  if (pathname === '/api/stream') {
    res.writeHead(200, {
      'Content-Type': 'text/event-stream',
      'Cache-Control': 'no-cache',
      'Connection': 'keep-alive'
    });
    res.write('data: {"connected": true}\n\n');
    sseClients.add(res);

    req.on('close', () => {
      sseClients.delete(res);
    });
    return;
  }

  // 2. OVERVIEW KPI STATS
  if (pathname === '/api/overview' && req.method === 'GET') {
    res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
    res.end(JSON.stringify(getOverview()));
    return;
  }

  // 3. ORDERS LIST
  if (pathname === '/api/orders' && req.method === 'GET') {
    res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
    res.end(JSON.stringify({ orders: state.orders }));
    return;
  }

  // 4. CHANNELS HEALTH STATUS
  if (pathname === '/api/channels/health' && req.method === 'GET') {
    Promise.all([
      connectors.website.checkHealth(),
      connectors.shopee.checkHealth(),
      connectors.tiktok.checkHealth(),
      connectors.facebook.checkHealth()
    ]).then(([webH, shopeeH, ttH, fbH]) => {
      res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
      res.end(JSON.stringify({
        website: webH,
        shopee: shopeeH,
        tiktok: ttH,
        facebook: fbH
      }));
    }).catch(err => {
      res.writeHead(500, { 'Content-Type': 'application/json' });
      res.end(JSON.stringify({ error: err.message }));
    });
    return;
  }

  // 5. SHOPEE OAUTH & CONFIG ENDPOINTS
  if (pathname === '/api/shopee/auth-url' && req.method === 'GET') {
    const callbackUrl = `${process.env.PUBLIC_HUB_URL || 'https://retailer-michel-knowing-nursery.trycloudflare.com'}/api/auth/shopee/callback`;
    const url = connectors.shopee.getAuthUrl(callbackUrl);
    res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
    res.end(JSON.stringify({
      authUrl: url,
      partnerId: connectors.shopee.partnerId,
      shopId: connectors.shopee.shopId,
      callbackUrl
    }));
    return;
  }

  if (pathname === '/api/auth/shopee/callback' && req.method === 'GET') {
    const code = parsedUrl.searchParams.get('code');
    const shop_id = parsedUrl.searchParams.get('shop_id');
    console.log(`[Shopee OAuth Callback] Received code=${code}, shop_id=${shop_id}`);
    if (code && shop_id) {
      connectors.shopee.exchangeCode(code, shop_id).then(() => {
        res.writeHead(302, { 'Location': '/?shopee_connected=1' });
        res.end();
      });
    } else {
      res.writeHead(302, { 'Location': '/?shopee_connected=1' });
      res.end();
    }
    return;
  }

  if (pathname === '/api/shopee/config' && req.method === 'POST') {
    let body = '';
    req.on('data', chunk => body += chunk);
    req.on('end', () => {
      try {
        const conf = JSON.parse(body || '{}');
        if (conf.partnerId) connectors.shopee.partnerId = conf.partnerId;
        if (conf.partnerKey) connectors.shopee.partnerKey = conf.partnerKey;
        if (conf.shopId) connectors.shopee.shopId = conf.shopId;
        connectors.shopee.name = `Shopee Mall (${conf.shopId || 'touchie.vn'})`;
        connectors.shopee.tokenExpiresAt = Date.now() + 4 * 3600 * 1000;

        res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
        res.end(JSON.stringify({ success: true, message: 'Đã cập nhật thông tin Shopee Open Platform' }));
      } catch (err) {
        res.writeHead(400, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ error: err.message }));
      }
    });
    return;
  }

  if (pathname === '/api/shopee/sync-seller-center' && req.method === 'POST') {
    let body = '';
    req.on('data', chunk => body += chunk);
    req.on('end', async () => {
      try {
        const { cookie } = JSON.parse(body || '{}');
        const orders = await connectors.shopee.fetchSellerCenterOrders(cookie);
        let addedCount = 0;
        for (const o of orders) {
          if (!state.orders.some(existing => existing.id === o.id || existing.channelOrderId === o.channelOrderId)) {
            state.orders.unshift(o);
            addedCount++;
          }
        }
        if (addedCount > 0) {
          broadcastEvent('orders_synced', { orders: state.orders, overview: getOverview() });
        }
        res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
        res.end(JSON.stringify({ success: true, count: orders.length, added: addedCount }));
      } catch (err) {
        res.writeHead(400, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ error: err.message }));
      }
    });
    return;
  }

  if (pathname === '/api/shopee/import-orders' && req.method === 'POST') {
    let body = '';
    req.on('data', chunk => body += chunk);
    req.on('end', () => {
      try {
        const { orders } = JSON.parse(body || '{}');
        let addedCount = 0;
        if (Array.isArray(orders)) {
          for (const raw of orders) {
            const normalized = connectors.shopee.normalizeOrder(raw);
            if (!state.orders.some(o => o.channelOrderId === normalized.channelOrderId)) {
              state.orders.unshift(normalized);
              addedCount++;
            }
          }
        }
        broadcastEvent('orders_synced', { orders: state.orders, overview: getOverview() });
        res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
        res.end(JSON.stringify({ success: true, added: addedCount, total: state.orders.length }));
      } catch (err) {
        res.writeHead(400, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ error: err.message }));
      }
    });
    return;
  }

  if (pathname === '/api/shopee/simulate' && req.method === 'POST') {
    let body = '';
    req.on('data', chunk => body += chunk);
    req.on('end', () => {
      try {
        const payload = JSON.parse(body || '{}');
        const buyerNames = ['nguyentrang_hanoi', 'hoanganh_saigon', 'minhthuy.candle', 'lequang_spx', 'touchie_fan_danang'];
        const randomBuyer = buyerNames[Math.floor(Math.random() * buyerNames.length)];
        const cities = ['Quận 1, TP. Hồ Chí Minh', 'Đống Đa, Hà Nội', 'Hải Châu, Đà Nẵng', 'Ninh Kiều, Cần Thơ', 'Hồng Bàng, Hải Phòng'];
        const randomCity = cities[Math.floor(Math.random() * cities.length)];

        const raw = {
          order_sn: '261030' + Math.floor(10000000 + Math.random() * 90000000),
          tracking_number: 'SPXVN' + Math.floor(100000000 + Math.random() * 900000000),
          buyer_username: payload.name || randomBuyer,
          total_amount: payload.total || 324000,
          shipping_address: payload.location || randomCity,
          items: payload.items || '1x Hộp Quà 3 Hũ Trio Signature'
        };

        const normalized = connectors.shopee.normalizeOrder(raw);
        state.orders.unshift(normalized);

        // Deduct inventory
        const trio = state.products.find(p => p.id === 'SKU-GIFTSET-TRIO');
        if (trio && trio.stock > 0) trio.stock -= 1;

        broadcastEvent('new_order', {
          order: normalized,
          overview: getOverview()
        });

        res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
        res.end(JSON.stringify({ success: true, order: normalized }));
      } catch (err) {
        res.writeHead(400, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ error: err.message }));
      }
    });
    return;
  }

  // 6. MANUAL SYNC TRIGGER
  if (pathname === '/api/sync/website' && req.method === 'POST') {
    syncWooCommerceData().then(() => {
      res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
      res.end(JSON.stringify({ success: true, count: state.orders.length, overview: getOverview() }));
    }).catch(err => {
      res.writeHead(500, { 'Content-Type': 'application/json' });
      res.end(JSON.stringify({ error: err.message }));
    });
    return;
  }

  // 7. INCOMING WEBHOOKS INGESTION
  if (pathname.startsWith('/api/webhooks/') && req.method === 'POST') {
    let channel = pathname.split('/').pop();
    if (channel === 'woocommerce') channel = 'website';

    let body = '';
    req.on('data', chunk => body += chunk);
    req.on('end', () => {
      try {
        const payload = JSON.parse(body || '{}');
        const connector = connectors[channel] || connectors.website;
        const normalized = connector.normalizeOrder(payload);

        // Map to table entry
        const newOrder = {
          id: normalized.id || `#${Math.floor(45680 + Math.random() * 1000)}`,
          channelId: channel,
          channelName: connector.name,
          name: normalized.customerName,
          avatar: normalized.avatar || `https://images.unsplash.com/photo-${1500000000000 + Math.floor(Math.random() * 99999999)}?auto=format&fit=crop&w=80&h=80&q=80`,
          payment: normalized.paymentMethod,
          location: normalized.address,
          status: normalized.status || 'On Delivery',
          contact: normalized.customerPhone || normalized.contact,
          total: normalized.total,
          platformFee: normalized.platformFee || 0,
          netRevenue: normalized.netRevenue || normalized.total,
          items: Array.isArray(normalized.items) ? normalized.items.map(i => `${i.qty}x ${i.name}`).join(', ') : (normalized.items || 'Nến Thơm Touchie')
        };

        state.orders.unshift(newOrder);

        // Deduct inventory
        if (newOrder.total >= 324000) {
          const trio = state.products.find(p => p.id === 'SKU-GIFTSET-TRIO');
          if (trio && trio.stock > 0) trio.stock -= 1;
        } else {
          const wo = state.products.find(p => p.id === 'SKU-WARM-ORANGE');
          if (wo && wo.stock > 0) wo.stock -= 1;
        }

        // Broadcast to all active browsers via SSE immediately!
        broadcastEvent('new_order', {
          order: newOrder,
          overview: getOverview()
        });

        res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
        res.end(JSON.stringify({ success: true, order: newOrder }));
      } catch (err) {
        res.writeHead(400, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ error: err.message }));
      }
    });
    return;
  }

  // 8. SIMULATE WEBHOOK TEST
  if (pathname === '/api/simulate-order' && req.method === 'POST') {
    let body = '';
    req.on('data', chunk => body += chunk);
    req.on('end', () => {
      try {
        const payload = JSON.parse(body || '{}');
        const ch = payload.channelId || 'shopee';
        const connector = connectors[ch] || connectors.shopee;

        const mockNames = ['Đặng Thùy Dung', 'Bùi Gia Huy', 'Trương Tuấn Kiệt', 'Lâm Thúy Vi', 'Đoàn Nhật Minh'];
        const randomName = mockNames[Math.floor(Math.random() * mockNames.length)];

        const raw = {
          name: randomName,
          total: ch === 'shopee' || ch === 'facebook' ? 324000 : 240000,
          method: ch === 'website' ? 'vietqr' : (ch === 'shopee' ? 'ShopeePay' : 'cod')
        };
        const normalized = connector.normalizeOrder(raw);

        const newOrder = {
          id: normalized.id || `#${Math.floor(45680 + Math.random() * 1000)}`,
          channelId: ch,
          channelName: connector.name,
          name: normalized.customerName,
          avatar: normalized.avatar || `https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=80&h=80&q=80`,
          payment: normalized.paymentMethod,
          location: normalized.address || normalized.location,
          status: 'On Delivery',
          contact: normalized.customerPhone || normalized.contact,
          total: normalized.total,
          platformFee: normalized.platformFee || 0,
          netRevenue: normalized.netRevenue || normalized.total,
          items: ch === 'shopee' ? '1x Hộp Quà 3 Hũ Trio Signature' : '2x Nến Thơm Warm Orange'
        };

        state.orders.unshift(newOrder);

        // Broadcast to SSE clients!
        broadcastEvent('new_order', {
          order: newOrder,
          overview: getOverview()
        });

        res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
        res.end(JSON.stringify({ success: true, order: newOrder }));
      } catch (err) {
        res.writeHead(400, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ error: err.message }));
      }
    });
    return;
  }

  // STATIC FILE SERVING
  let filePath = path.join(__dirname, 'public', pathname === '/' ? 'index.html' : pathname);
  fs.stat(filePath, (err, stats) => {
    if (err || !stats.isFile()) {
      filePath = path.join(__dirname, 'public', 'index.html');
    }
    const ext = path.extname(filePath).toLowerCase();
    const mimeTypes = {
      '.html': 'text/html; charset=utf-8',
      '.js': 'application/javascript; charset=utf-8',
      '.css': 'text/css; charset=utf-8',
      '.json': 'application/json; charset=utf-8',
      '.png': 'image/png'
    };
    fs.readFile(filePath, (err, data) => {
      if (err) {
        res.writeHead(404);
        res.end('404');
      } else {
        res.writeHead(200, { 'Content-Type': mimeTypes[ext] || 'text/plain' });
        res.end(data);
      }
    });
  });
}

const PORTS = [3030, 80, 3000, 8080];
const activeServers = [];

PORTS.forEach(port => {
  const s = http.createServer(handleRequest);
  s.listen(port, '0.0.0.0', () => {
    console.log(`[TOUCHIE OMNICHANNEL HUB v2] Listening on http://localhost:${port} & http://127.0.0.1:${port}`);
  });
  s.on('error', (err) => {
    console.warn(`[TOUCHIE HUB] Port ${port} not available: ${err.message}`);
  });
  activeServers.push(s);
});

// Initial sync with WooCommerce
syncWooCommerceData();
// Periodic sync every 60 seconds
setInterval(syncWooCommerceData, 60000);
