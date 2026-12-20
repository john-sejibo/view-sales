(function () {
  'use strict';

  // ---- Theme (dark / light) ----
  var root = document.documentElement;
  var saved = null;
  try { saved = localStorage.getItem('bms-theme'); } catch (e) {}
  root.setAttribute('data-bs-theme', saved || 'light');

  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-theme-toggle]');
    if (t) {
      var next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-bs-theme', next);
      try { localStorage.setItem('bms-theme', next); } catch (err) {}
      window.dispatchEvent(new Event('themechange'));
    }
    var s = e.target.closest('[data-sidebar-toggle]');
    if (s) { document.getElementById('sidebar').classList.toggle('open'); }
    if (e.target.classList.contains('sidebar-backdrop')) { document.getElementById('sidebar').classList.remove('open'); }
    var p = e.target.closest('[data-print]');
    if (p) { window.print(); }
  });

  // ---- Confirm before dangerous actions (no inline JS: CSP-safe) ----
  document.addEventListener('submit', function (e) {
    var msg = e.target.getAttribute('data-confirm');
    if (msg && !window.confirm(msg)) { e.preventDefault(); }
  });

  // ---- Prevent double submits ----
  document.addEventListener('submit', function (e) {
    if (e.defaultPrevented) return;
    var btn = e.target.querySelector('button[type=submit]:not([data-no-lock])');
    if (btn) { setTimeout(function () { btn.disabled = true; }, 0); }
  });

  // ---- Helpers shared by pages ----
  window.BMS = {
    json: function (id) {
      var el = document.getElementById(id);
      return el ? JSON.parse(el.textContent) : null;
    },
    fmt: function (n) { return (Number(n) || 0).toLocaleString('en-US'); },
    css: function (v) { return getComputedStyle(document.documentElement).getPropertyValue(v).trim(); }
  };

  // ---- Charts (data comes from <script type="application/json"> blocks) ----
  function buildCharts() {
    if (!window.Chart) return;
    var text = BMS.css('--muted'), grid = BMS.css('--line');
    Chart.defaults.font.family = BMS.css('--font-body');
    Chart.defaults.color = text;

    var trend = BMS.json('chart-trend');
    var c1 = document.getElementById('trendChart');
    if (trend && c1) {
      var showProfit = trend.showProfit;
      var ds = [{ label: 'Sales', data: trend.sales, borderColor: '#16a34a', backgroundColor: 'rgba(22,163,74,.16)', fill: true, tension: .35, borderWidth: 2.5, pointRadius: 0, pointHoverRadius: 5 }];
      if (showProfit) ds.push({ label: 'Profit', data: trend.profit, borderColor: '#2f7de1', backgroundColor: 'transparent', tension: .35, borderWidth: 2.5, pointRadius: 0, pointHoverRadius: 5 });
      new Chart(c1, { type: 'line', data: { labels: trend.labels, datasets: ds },
        options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
          plugins: { legend: { display: showProfit, labels: { usePointStyle: true, boxWidth: 8 } }, tooltip: { callbacks: { label: function (c) { return c.dataset.label + ': TSh ' + BMS.fmt(c.parsed.y); } } } },
          scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: grid }, ticks: { callback: function (v) { return v >= 1e6 ? (v / 1e6) + 'M' : v >= 1e3 ? (v / 1e3) + 'K' : v; } } } } } });
    }

    var pay = BMS.json('chart-pay');
    var c2 = document.getElementById('payChart');
    if (pay && c2 && pay.labels.length) {
      new Chart(c2, { type: 'doughnut', data: { labels: pay.labels, datasets: [{ data: pay.values, backgroundColor: ['#16a34a', '#2f7de1', '#e5484d', '#86efac'], borderColor: BMS.css('--surface'), borderWidth: 3 }] },
        options: { maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } } } });
    }

    var rep = BMS.json('chart-report');
    var c3 = document.getElementById('reportChart');
    if (rep && c3) {
      new Chart(c3, { type: 'bar', data: { labels: rep.labels, datasets: [
          { label: 'Sales', data: rep.sales, backgroundColor: '#16a34a', borderRadius: 6 },
          { label: 'Profit', data: rep.profit, backgroundColor: '#2f7de1', borderRadius: 6 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { labels: { usePointStyle: true, boxWidth: 8 } } },
          scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: grid } } } } });
    }
  }
  document.addEventListener('DOMContentLoaded', buildCharts);

  // ---- POS (sales/create) ----
  document.addEventListener('DOMContentLoaded', function () {
    var root = document.getElementById('pos');
    if (!root) return;
    var products = BMS.json('pos-products') || [];
    var cart = {}; // id -> qty
    var byId = {}; products.forEach(function (p) { byId[p.id] = p; });

    var tiles = document.getElementById('tiles'), search = document.getElementById('posSearch');
    var lines = document.getElementById('cartLines'), hidden = document.getElementById('hiddenItems');
    var discount = document.getElementById('discount'), method = document.getElementById('payment_method');
    var paidBox = document.getElementById('paidBox'), paid = document.getElementById('amount_paid');
    var btn = document.getElementById('completeBtn');

    function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

    function renderTiles() {
      var q = search.value.trim().toLowerCase(), out = '';
      products.forEach(function (p) {
        if (q && (p.name + ' ' + p.sku).toLowerCase().indexOf(q) === -1) return;
        var left = p.stock_qty - (cart[p.id] || 0);
        out += '<button type="button" class="tile" data-add="' + p.id + '"' + (left < 1 ? ' disabled style="opacity:.45"' : '') + '>' +
          '<div class="t-name">' + esc(p.name) + '</div><div class="t-price">TSh ' + BMS.fmt(p.selling_price) + '</div>' +
          '<div class="t-stock">' + esc(p.sku) + ' &middot; ' + left + ' left</div></button>';
      });
      tiles.innerHTML = out || '<div class="text-muted p-3">No matching products.</div>';
    }

    function totals() {
      var sub = 0; Object.keys(cart).forEach(function (id) { sub += byId[id].selling_price * cart[id]; });
      var d = Math.min(Math.max(parseInt(discount.value || '0', 10) || 0, 0), sub);
      return { sub: sub, disc: d, total: sub - d };
    }

    function renderCart() {
      var ids = Object.keys(cart), html = '', hid = '';
      ids.forEach(function (id, i) {
        var p = byId[id];
        html += '<div class="cart-line"><div><div class="fw-semibold">' + esc(p.name) + '</div><div class="text-muted small">TSh ' + BMS.fmt(p.selling_price) + '</div></div>' +
          '<input type="number" class="form-control qty-input" min="1" max="' + p.stock_qty + '" value="' + cart[id] + '" data-qty="' + id + '">' +
          '<button type="button" class="btn btn-soft btn-icon" data-remove="' + id + '" aria-label="Remove"><i class="bi bi-x-lg"></i></button></div>';
        hid += '<input type="hidden" name="items[' + i + '][product_id]" value="' + id + '"><input type="hidden" name="items[' + i + '][quantity]" value="' + cart[id] + '">';
      });
      lines.innerHTML = html || '<div class="text-muted py-4 text-center">Cart is empty. Tap a product to add it.</div>';
      hidden.innerHTML = hid;
      var t = totals();
      document.getElementById('sumSub').textContent = 'TSh ' + BMS.fmt(t.sub);
      document.getElementById('sumDisc').textContent = '- TSh ' + BMS.fmt(t.disc);
      document.getElementById('sumTotal').textContent = 'TSh ' + BMS.fmt(t.total);
      btn.disabled = ids.length === 0;
      paidBox.classList.toggle('d-none', method.value !== 'credit');
      renderTiles();
    }

    root.addEventListener('click', function (e) {
      var a = e.target.closest('[data-add]');
      if (a) { var id = a.getAttribute('data-add'); if ((cart[id] || 0) < byId[id].stock_qty) { cart[id] = (cart[id] || 0) + 1; renderCart(); } }
      var r = e.target.closest('[data-remove]');
      if (r) { delete cart[r.getAttribute('data-remove')]; renderCart(); }
    });
    root.addEventListener('change', function (e) {
      var q = e.target.getAttribute && e.target.getAttribute('data-qty');
      if (q) { var v = Math.max(1, Math.min(parseInt(e.target.value, 10) || 1, byId[q].stock_qty)); cart[q] = v; renderCart(); }
    });
    search.addEventListener('input', renderTiles);
    discount.addEventListener('input', renderCart);
    method.addEventListener('change', renderCart);
    renderCart();
  });

  // ---- Purchase form rows ----
  document.addEventListener('DOMContentLoaded', function () {
    var root = document.getElementById('purchaseForm');
    if (!root) return;
    var products = BMS.json('purchase-products') || [];
    var body = document.getElementById('purchaseRows'), idx = 0;
    var opts = '<option value="">Select product...</option>' + products.map(function (p) {
      var d = document.createElement('div'); d.textContent = p.name + ' (' + p.sku + ')';
      return '<option value="' + p.id + '" data-cost="' + p.cost_price + '">' + d.innerHTML + '</option>';
    }).join('');

    function total() {
      var t = 0;
      body.querySelectorAll('tr').forEach(function (tr) {
        var q = parseInt(tr.querySelector('.q').value || '0', 10), c = parseInt(tr.querySelector('.c').value || '0', 10);
        var s = q * c; t += s; tr.querySelector('.s').textContent = BMS.fmt(s);
      });
      document.getElementById('purchaseTotal').textContent = 'TSh ' + BMS.fmt(t);
    }
    function addRow() {
      var i = idx++, tr = document.createElement('tr');
      tr.innerHTML = '<td style="min-width:240px"><select class="form-select p" name="items[' + i + '][product_id]" required>' + opts + '</select></td>' +
        '<td><input type="number" min="1" class="form-control q" name="items[' + i + '][quantity]" value="1" required></td>' +
        '<td><input type="number" min="0" class="form-control c" name="items[' + i + '][unit_cost]" value="0" required></td>' +
        '<td class="num s">0</td><td><button type="button" class="btn btn-soft btn-icon" data-del aria-label="Remove row"><i class="bi bi-x-lg"></i></button></td>';
      body.appendChild(tr);
    }
    document.getElementById('addRow').addEventListener('click', function () { addRow(); });
    body.addEventListener('input', total);
    body.addEventListener('change', function (e) {
      if (e.target.classList.contains('p')) {
        var o = e.target.selectedOptions[0]; if (o && o.dataset.cost) { e.target.closest('tr').querySelector('.c').value = o.dataset.cost; }
        total();
      }
    });
    body.addEventListener('click', function (e) {
      if (e.target.closest('[data-del]')) { e.target.closest('tr').remove(); total(); }
    });
    addRow();
  });
})();
