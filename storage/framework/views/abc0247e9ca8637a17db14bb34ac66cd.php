<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Documentation - Order API</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; margin: 0; padding: 24px; background: #f5f6f8; color: #222; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .muted { color: #666; font-size: 13px; }
        .bar { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin: 16px 0; }
        button { padding: 8px 14px; border: 1px solid #2563eb; background: #2563eb; color: #fff; border-radius: 6px; cursor: pointer; font-size: 14px; }
        button.secondary { background: #fff; color: #2563eb; }
        button:disabled { opacity: .5; cursor: default; }
        .card { background: #fff; border: 1px solid #e3e5e8; border-radius: 8px; padding: 16px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 8px 10px; border-bottom: 1px solid #eee; text-align: left; vertical-align: top; }
        th { background: #fafafa; font-weight: 600; }
        td.num, th.num { text-align: right; white-space: nowrap; }
        tr.clickable { cursor: pointer; }
        tr.clickable:hover { background: #f0f6ff; }
        .status { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 12px; background: #eef2ff; color: #3730a3; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 8px 16px; font-size: 14px; }
        .grid div span { display: block; color: #666; font-size: 12px; }
        .error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 10px 12px; border-radius: 6px; font-size: 14px; }
        pre { background: #111827; color: #e5e7eb; padding: 12px; border-radius: 6px; overflow: auto; font-size: 12px; max-height: 320px; }
        #tokenInfo { font-family: monospace; font-size: 12px; color: #444; }
    </style>
</head>
<body>

<h1>Documentation — Order API</h1>
<div class="muted">
    Halaman ini menarik data dari API eksternal lewat server (login &amp; refresh token otomatis).
    Base URL: <code><?php echo e(config('services.order_api.base_url')); ?></code>
</div>

<div class="bar">
    <button id="btnLoad">Load Orders</button>
    <button id="btnToken" class="secondary">Cek Token</button>
    <button id="btnForget" class="secondary">Hapus Token (paksa login ulang)</button>
    <span id="tokenInfo"></span>
</div>

<div id="alert"></div>

<div class="card" id="listCard" style="display:none">
    <strong>List Orders</strong> <span class="muted" id="listCount"></span>
    <table id="listTable">
        <thead>
            <tr>
                <th>#</th><th>Code</th><th>Date</th><th>Supplier</th><th>Currency</th>
                <th>Status</th><th class="num">Items</th><th class="num">Grand Total</th><th></th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<div class="card" id="detailCard" style="display:none">
    <strong>Detail Order</strong> <span class="muted" id="detailCode"></span>
    <div class="grid" id="detailHeader" style="margin:12px 0"></div>
    <table id="detailTable">
        <thead>
            <tr>
                <th>#</th><th>Product</th><th class="num">Qty</th><th>UOM</th>
                <th class="num">Price</th><th class="num">Total</th><th>Note</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<div class="card">
    <strong>Raw response</strong>
    <pre id="raw">-</pre>
</div>

<script>
    const BASE = '<?php echo e(url('/documentation')); ?>';

    const $ = (s) => document.querySelector(s);
    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const fmt = (n) => Number(n ?? 0).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    function showError(msg) {
        $('#alert').innerHTML = msg ? `<div class="error">${esc(msg)}</div>` : '';
    }
    function showToken(t) {
        if (!t) return;
        $('#tokenInfo').textContent = t.has_token
            ? `token: aktif, expired ${t.expires_at} (${t.expires_in}s lagi, via ${t.obtained_by})`
            : 'token: belum ada';
    }
    function showRaw(json) {
        $('#raw').textContent = JSON.stringify(json, null, 2);
    }

    async function call(path, opts = {}) {
        const res  = await fetch(BASE + path, { headers: { 'Accept': 'application/json' }, ...opts });
        const json = await res.json().catch(() => ({ success: false, message: 'Response bukan JSON (HTTP ' + res.status + ')' }));
        showRaw(json);
        showToken(json.token);
        if (!res.ok || json.success === false) {
            throw new Error(json.message || ('HTTP ' + res.status));
        }
        return json;
    }

    async function loadOrders() {
        showError('');
        $('#btnLoad').disabled = true;
        try {
            const json = await call('/orders');
            const rows = json.data || [];
            $('#listCount').textContent = `(${rows.length} order)`;
            $('#listTable tbody').innerHTML = rows.map(o => `
                <tr class="clickable" data-id="${esc(o.id)}">
                    <td>${esc(o.id)}</td>
                    <td>${esc(o.code)}</td>
                    <td>${esc(o.trans_date)}</td>
                    <td>${esc(o.supplier)}</td>
                    <td>${esc(o.currency)}</td>
                    <td><span class="status">${esc(o.status)}</span></td>
                    <td class="num">${esc(o.total_item)}</td>
                    <td class="num">${fmt(o.grand_total)}</td>
                    <td><button class="secondary btnDetail" data-id="${esc(o.id)}">Detail</button></td>
                </tr>`).join('') || '<tr><td colspan="9" class="muted">Tidak ada data</td></tr>';
            $('#listCard').style.display = '';
            $('#detailCard').style.display = 'none';
        } catch (e) {
            showError(e.message);
        } finally {
            $('#btnLoad').disabled = false;
        }
    }

    async function loadDetail(id) {
        showError('');
        try {
            const json = await call('/orders/' + encodeURIComponent(id));
            const d = json.data || {};
            $('#detailCode').textContent = d.code || '';
            const headerFields = {
                'ID': d.id, 'Code': d.code, 'Trans Date': d.trans_date, 'Delivery Date': d.delivery_date,
                'Supplier': d.supplier, 'Currency': d.currency, 'Exchange Rate': d.exchange_rate,
                'Payment Term': d.payment_term, 'Status': d.status, 'Remarks': d.remarks,
                'Total Item': d.total_item, 'Grand Total': fmt(d.grand_total),
            };
            $('#detailHeader').innerHTML = Object.entries(headerFields)
                .map(([k, v]) => `<div><span>${esc(k)}</span>${esc(v === '' || v == null ? '-' : v)}</div>`).join('');
            $('#detailTable tbody').innerHTML = (d.items || []).map(it => `
                <tr>
                    <td>${esc(it.ordinal)}</td>
                    <td>${esc(it.product)}</td>
                    <td class="num">${esc(it.qty)}</td>
                    <td>${esc(it.uom)}</td>
                    <td class="num">${fmt(it.price)}</td>
                    <td class="num">${fmt(it.total)}</td>
                    <td>${esc(it.note)}</td>
                </tr>`).join('') || '<tr><td colspan="7" class="muted">Tidak ada item</td></tr>';
            $('#detailCard').style.display = '';
            $('#detailCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (e) {
            showError(e.message);
        }
    }

    $('#btnLoad').addEventListener('click', loadOrders);
    $('#btnToken').addEventListener('click', () => call('/token').catch(e => showError(e.message)));
    $('#btnForget').addEventListener('click', () =>
        call('/token/forget', { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' } })
            .then(() => showToken({ has_token: false }))
            .catch(e => showError(e.message))
    );
    $('#listTable').addEventListener('click', (ev) => {
        const el = ev.target.closest('[data-id]');
        if (el) loadDetail(el.dataset.id);
    });
</script>
</body>
</html>
<?php /**PATH /var/www/lestari_buying/resources/views/documentation/index.blade.php ENDPATH**/ ?>