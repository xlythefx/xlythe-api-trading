<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>API playground (local only) — Trading API</title>
    <style>
        :root { --bg: #0f1419; --panel: #1a2332; --text: #e7e9ea; --muted: #8b98a5; --accent: #1d9bf0; --border: #38444d; }
        * { box-sizing: border-box; }
        body { font-family: ui-sans-serif, system-ui, sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 1.5rem; line-height: 1.5; }
        h1 { font-size: 1.25rem; margin: 0 0 0.5rem; }
        .banner { color: #fbbf24; font-size: 0.875rem; margin-bottom: 1.5rem; }
        .grid { display: grid; gap: 1rem; max-width: 100%; }
        @media (min-width: 1100px) {
            .grid.playground-layout {
                grid-template-columns: minmax(240px, 1.15fr) minmax(220px, 1fr) minmax(200px, 0.95fr);
                align-items: stretch;
                min-height: 0;
            }
            .route-map-section { grid-column: 1; max-height: calc(100vh - 10rem); overflow: auto; min-height: 0; }
            .send-section { grid-column: 2; max-height: calc(100vh - 10rem); overflow: auto; min-height: 0; display: flex; flex-direction: column; }
            .token-section { grid-column: 3; max-height: calc(100vh - 10rem); overflow: auto; min-height: 0; }
        }
        .send-section .send-response { margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border); flex: 1; min-height: 0; display: flex; flex-direction: column; }
        .send-section .send-response pre { flex: 1; min-height: 120px; max-height: min(32vh, 360px); }
        section { background: var(--panel); border: 1px solid var(--border); border-radius: 8px; padding: 1rem 1.25rem; }
        section h2 { font-size: 1rem; margin: 0 0 0.75rem; color: var(--muted); font-weight: 600; }
        .folder { font-family: ui-monospace, monospace; font-size: 0.8rem; color: var(--accent); margin-bottom: 0.5rem; }
        table { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
        th, td { text-align: left; padding: 0.35rem 0.5rem; border-bottom: 1px solid var(--border); vertical-align: top; }
        th { color: var(--muted); font-weight: 500; }
        label { display: block; font-size: 0.8rem; color: var(--muted); margin-bottom: 0.25rem; }
        input, select, button { font: inherit; }
        input[type="email"], input[type="password"], input[type="text"], select { width: 100%; padding: 0.5rem 0.65rem; border-radius: 6px; border: 1px solid var(--border); background: var(--bg); color: var(--text); }
        button { padding: 0.5rem 1rem; border-radius: 6px; border: none; background: var(--accent); color: #fff; cursor: pointer; font-weight: 600; }
        button:hover { filter: brightness(1.1); }
        button.secondary { background: #38444d; color: var(--text); }
        .row { margin-bottom: 0.75rem; }
        .actions { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 0.75rem; }
        pre { margin: 0; padding: 1rem; background: #000; border-radius: 6px; overflow: auto; font-size: 0.75rem; white-space: pre-wrap; word-break: break-word; }
        .send-response .response-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 0.5rem; }
        .send-response h3 { font-size: 0.95rem; margin: 0 0 0.5rem; color: var(--muted); font-weight: 600; }
        #btn-copy { font-size: 0.85rem; padding: 0.4rem 0.75rem; }
        #copy-hint { font-size: 0.75rem; color: var(--muted); min-height: 1.1em; }
        .status { font-size: 0.8rem; margin-bottom: 0.5rem; color: var(--muted); }
        .status.ok { color: #34d399; }
        .status.err { color: #f87171; }
        code { font-family: ui-monospace, monospace; font-size: 0.85em; }
        .catalog-filters { display: flex; flex-wrap: wrap; gap: 1rem 1.5rem; align-items: center; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border); }
        .catalog-filters label { display: inline-flex; align-items: center; gap: 0.4rem; margin: 0; font-size: 0.8rem; color: var(--muted); font-weight: 500; }
        .catalog-filters select { width: auto; min-width: 7.5rem; max-width: 12rem; }
    </style>
</head>
<body>
    <h1>API playground — Trading API</h1>
    <p class="banner">Local only (<code>APP_ENV=local</code>). Use Bearer token from login for authenticated routes.</p>

    <div class="grid playground-layout">
        <section class="route-map-section">
            <h2>Route map</h2>
            <div class="catalog-filters">
                <label for="catalogFilterMethod">Method</label>
                <select id="catalogFilterMethod">
                    <option value="all" selected>All</option>
                    <option value="GET">GET</option>
                    <option value="POST">POST</option>
                    <option value="PUT">PUT</option>
                    <option value="DELETE">DELETE</option>
                </select>
            </div>
            @foreach ($catalog as $block)
                <div class="catalog-block" style="margin-bottom: 1.25rem;">
                    <div class="folder">{{ $block['folder'] }}</div>
                    <table>
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th>Path</th>
                                <th>Handler</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($block['routes'] as $r)
                                <tr class="catalog-row" data-method="{{ $r['method'] }}">
                                    <td><code>{{ $r['method'] }}</code></td>
                                    <td><code>{{ $r['path'] }}</code></td>
                                    <td><code>{{ $r['handler'] }}</code></td>
                                    <td>{{ $r['description'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        </section>

        <section class="send-section">
            <h2>Send request</h2>
            <div class="row">
                <label for="route">Endpoint</label>
                <select id="route"></select>
            </div>
            <div class="row">
                <label for="apiPath">Request path <span style="font-weight:400;color:var(--muted)">(edit <code>{apiKey}</code> / <code>{id}</code> placeholders)</span></label>
                <input type="text" id="apiPath" autocomplete="off" spellcheck="false" placeholder="/api/...">
            </div>
            <div class="row" id="row-body">
                <label for="requestBody">JSON body (POST / PUT / PATCH)</label>
                <textarea id="requestBody" rows="6" style="width:100%; padding:0.5rem 0.65rem; border-radius:6px; border:1px solid var(--border); background:var(--bg); color:var(--text); font-family:ui-monospace,monospace; font-size:0.8rem;"></textarea>
            </div>
            <div class="actions">
                <button type="button" id="btn-send">Run request</button>
                <button type="button" class="secondary" id="btn-clear">Clear</button>
            </div>
            <div class="send-response">
                <h3>Response</h3>
                <div class="response-toolbar">
                    <span id="copy-hint" aria-live="polite"></span>
                    <button type="button" class="secondary" id="btn-copy">Copy</button>
                </div>
                <p id="status" class="status"></p>
                <pre id="out">(no response yet)</pre>
            </div>
        </section>

        <section class="token-section">
            <h2>Token</h2>
            <div class="row">
                <label for="email">Email</label>
                <input type="email" id="email" value="napaychristianpaolo@gmail.com" placeholder="user@example.com" autocomplete="username">
            </div>
            <div class="row">
                <label for="password">Password</label>
                <input type="password" id="password" value="qweqwe" placeholder="Password" autocomplete="current-password">
            </div>
            <div class="actions">
                <button type="button" id="btn-token">Login &amp; get token</button>
            </div>
            <div class="row" style="margin-top: 1rem;">
                <label for="token">Bearer token</label>
                <input type="text" id="token" placeholder="sanctum token…" autocomplete="off">
            </div>
        </section>
    </div>

    <script>
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        /** Root URL of the Laravel app (no trailing slash). Relative /api/... would hit Apache docroot and 404 under WAMP subfolders. */
        const API_BASE = @json(rtrim(url('/'), '/'));

        function resolveRequestUrl(reqPath) {
            const p = reqPath.trim();
            if (/^https?:\/\//i.test(p)) return p;
            if (!p.startsWith('/')) return API_BASE + '/' + p;
            return API_BASE + p;
        }

        const ALL_ROUTES = [
            { method: 'POST',   path: '/api/register', label: 'POST /api/register' },
            { method: 'POST',   path: '/api/login', label: 'POST /api/login' },
            { method: 'GET',    path: '/api/public/signals', label: 'GET /api/public/signals' },
            { method: 'GET',    path: '/api/public/equity', label: 'GET /api/public/equity' },
            { method: 'GET',    path: '/api/public/strategies', label: 'GET /api/public/strategies' },
            { method: 'GET',    path: '/api/admin/assets', label: 'GET /api/admin/assets' },
            { method: 'PUT',    path: '/api/admin/assets/1/status', label: 'PUT /api/admin/assets/{id}/status' },
            { method: 'GET',    path: '/api/admin/dashboard', label: 'GET /api/admin/dashboard' },
            { method: 'GET',    path: '/api/admin/analytics', label: 'GET /api/admin/analytics' },
            { method: 'GET',    path: '/api/admin/positions/closed', label: 'GET /api/admin/positions/closed' },
            { method: 'GET',    path: '/api/admin/positions/open', label: 'GET /api/admin/positions/open' },
            { method: 'GET',    path: '/api/admin/affiliate-verifications', label: 'GET /api/admin/affiliate-verifications' },
            { method: 'PUT',    path: '/api/admin/affiliate-verifications/1', label: 'PUT /api/admin/affiliate-verifications/{id}' },
            { method: 'GET',    path: '/api/admin/users', label: 'GET /api/admin/users' },
            { method: 'PUT',    path: '/api/admin/users/1', label: 'PUT /api/admin/users/{id}' },
            { method: 'PUT',    path: '/api/admin/users/1/status', label: 'PUT /api/admin/users/{id}/status' },
            { method: 'DELETE', path: '/api/admin/users/1', label: 'DELETE /api/admin/users/{id}' },
            { method: 'GET',    path: '/api/admin/config', label: 'GET /api/admin/config' },
            { method: 'PUT',    path: '/api/admin/config', label: 'PUT /api/admin/config' },
            { method: 'POST',   path: '/api/logout', label: 'POST /api/logout' },
            { method: 'GET',    path: '/api/user', label: 'GET /api/user' },
            { method: 'PUT',    path: '/api/user/profile', label: 'PUT /api/user/profile' },
            { method: 'PUT',    path: '/api/user/password', label: 'PUT /api/user/password' },
            { method: 'GET',    path: '/api/affiliate-verification', label: 'GET /api/affiliate-verification' },
            { method: 'GET',    path: '/api/binance/accounts', label: 'GET /api/binance/accounts' },
            { method: 'POST',   path: '/api/binance/accounts', label: 'POST /api/binance/accounts' },
            { method: 'PUT',    path: '/api/binance/accounts/YOUR_API_KEY', label: 'PUT /api/binance/accounts/{apiKey}' },
            { method: 'DELETE', path: '/api/binance/accounts/YOUR_API_KEY', label: 'DELETE /api/binance/accounts/{apiKey}' },
            { method: 'GET',    path: '/api/binance/positions', label: 'GET /api/binance/positions' },
            { method: 'GET',    path: '/api/binance/past-positions/daily-pnl', label: 'GET /api/binance/past-positions/daily-pnl' },
            { method: 'GET',    path: '/api/binance/past-positions', label: 'GET /api/binance/past-positions' },
            { method: 'GET',    path: '/api/binance/transactions', label: 'GET /api/binance/transactions' },
            { method: 'GET',    path: '/api/mexc/accounts', label: 'GET /api/mexc/accounts' },
            { method: 'POST',   path: '/api/mexc/accounts', label: 'POST /api/mexc/accounts' },
            { method: 'PUT',    path: '/api/mexc/accounts/YOUR_API_KEY', label: 'PUT /api/mexc/accounts/{apiKey}' },
            { method: 'DELETE', path: '/api/mexc/accounts/YOUR_API_KEY', label: 'DELETE /api/mexc/accounts/{apiKey}' },
            { method: 'GET',    path: '/api/mexc/positions', label: 'GET /api/mexc/positions' },
            { method: 'GET',    path: '/api/mexc/past-positions', label: 'GET /api/mexc/past-positions' },
            { method: 'GET',    path: '/api/bybit/accounts', label: 'GET /api/bybit/accounts' },
            { method: 'POST',   path: '/api/bybit/accounts', label: 'POST /api/bybit/accounts' },
            { method: 'PUT',    path: '/api/bybit/accounts/YOUR_API_KEY', label: 'PUT /api/bybit/accounts/{apiKey}' },
            { method: 'DELETE', path: '/api/bybit/accounts/YOUR_API_KEY', label: 'DELETE /api/bybit/accounts/{apiKey}' },
            { method: 'GET',    path: '/api/bybit/positions', label: 'GET /api/bybit/positions' },
            { method: 'GET',    path: '/api/bybit/past-positions/daily-pnl', label: 'GET /api/bybit/past-positions/daily-pnl' },
            { method: 'GET',    path: '/api/bybit/past-positions', label: 'GET /api/bybit/past-positions' },
        ];

        function pathRequiresBearer(path) {
            const base = path.split('?')[0];
            if (['/api/register', '/api/login'].includes(base)) return false;
            if (base.startsWith('/api/public/')) return false;
            if (base.startsWith('/api/admin/')) return false;
            return true;
        }

        const BODY_TEMPLATES = {
            'POST|/api/register': '{\n  "name": "Test User",\n  "email": "test@example.com",\n  "password": "secret12"\n}',
            'POST|/api/login': '{\n  "email": "test@example.com",\n  "password": "secret12"\n}',
            'PUT|/api/admin/assets/1/status': '{\n  "enabled": true\n}',
            'PUT|/api/admin/affiliate-verifications/1': '{\n  "status": "approved",\n  "admin_notes": "ok"\n}',
            'PUT|/api/admin/users/1': '{\n  "name": "Updated Name"\n}',
            'PUT|/api/admin/users/1/status': '{\n  "status": "active"\n}',
            'PUT|/api/admin/config': '{\n  "is_maintenance": false\n}',
            'PUT|/api/user/profile': '{\n  "name": "My Name",\n  "email": "me@example.com"\n}',
            'PUT|/api/user/password': '{\n  "current_password": "secret12",\n  "password": "newsecret12",\n  "password_confirmation": "newsecret12"\n}',
            'POST|/api/binance/accounts': '{\n  "api_key": "your_binance_api_key",\n  "secret_key": "your_secret",\n  "name": "My Binance",\n  "demo": true\n}',
            'PUT|/api/binance/accounts/YOUR_API_KEY': '{\n  "name": "Renamed account"\n}',
            'POST|/api/mexc/accounts': '{\n  "api_key": "mx0vgld29YjE92XBh4",\n  "secret_key": "c7d5832542e741769f5c5d447dfdbe04",\n  "name": "My MEXC",\n  "demo": true\n}',
            'PUT|/api/mexc/accounts/YOUR_API_KEY': '{\n  "name": "Renamed MEXC"\n}',
            'POST|/api/bybit/accounts': '{\n  "api_key": "your_bybit_api_key",\n  "secret_key": "your_secret",\n  "name": "My Bybit",\n  "demo": true\n}',
            'PUT|/api/bybit/accounts/YOUR_API_KEY': '{\n  "name": "Renamed Bybit"\n}',
        };

        function parseRouteOption(val) {
            const i = val.indexOf('|');
            return { method: val.slice(0, i), path: val.slice(i + 1) };
        }

        function methodNeedsBody(m) { return m === 'POST' || m === 'PUT' || m === 'PATCH'; }

        function syncBodyRow() {
            const sel = document.getElementById('route');
            if (!sel.value) return;
            const { method } = parseRouteOption(sel.value);
            document.getElementById('row-body').style.display = methodNeedsBody(method) ? 'block' : 'none';
        }

        function syncBodyTemplate() {
            const sel = document.getElementById('route');
            if (!sel.value) return;
            const { method, path } = parseRouteOption(sel.value);
            if (!methodNeedsBody(method)) return;
            const ta = document.getElementById('requestBody');
            const key = method + '|' + path;
            ta.value = BODY_TEMPLATES[key] || '';
        }

        function syncApiPathFromSelect() {
            const sel = document.getElementById('route');
            const inp = document.getElementById('apiPath');
            if (!sel || !sel.value || !inp) return;
            inp.value = parseRouteOption(sel.value).path;
        }

        function buildRouteSelect() {
            const method = document.getElementById('catalogFilterMethod').value;
            const sel = document.getElementById('route');
            sel.innerHTML = '';
            ALL_ROUTES
                .filter(r => method === 'all' || r.method === method)
                .forEach(r => {
                    const o = document.createElement('option');
                    o.value = r.method + '|' + r.path;
                    o.textContent = r.label;
                    sel.appendChild(o);
                });
            syncBodyRow();
            syncBodyTemplate();
            syncApiPathFromSelect();
        }

        function applyRouteMapFilter() {
            const method = document.getElementById('catalogFilterMethod').value;
            document.querySelectorAll('.catalog-row').forEach(row => {
                row.style.display = (method === 'all' || row.dataset.method === method) ? '' : 'none';
            });
        }

        document.getElementById('catalogFilterMethod').addEventListener('change', () => {
            applyRouteMapFilter();
            buildRouteSelect();
        });

        document.getElementById('route').addEventListener('change', () => {
            syncApiPathFromSelect();
            syncBodyRow();
            syncBodyTemplate();
        });

        buildRouteSelect();

        document.getElementById('btn-token').addEventListener('click', async () => {
            const status = document.getElementById('status');
            const out = document.getElementById('out');
            status.textContent = 'Logging in…';
            status.className = 'status';
            try {
                const res = await fetch('{{ url('/dev/api-playground/token') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        email: document.getElementById('email').value.trim(),
                        password: document.getElementById('password').value,
                    }),
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    status.textContent = res.status + ' ' + (data.message || res.statusText);
                    status.className = 'status err';
                    out.textContent = JSON.stringify(data, null, 2);
                    return;
                }
                document.getElementById('token').value = data.token || '';
                status.textContent = 'Token issued.';
                status.className = 'status ok';
                out.textContent = JSON.stringify({ token_type: data.token_type, token: '(stored above)' }, null, 2);
            } catch (e) {
                status.textContent = 'Error: ' + e.message;
                status.className = 'status err';
                out.textContent = String(e);
            }
        });

        document.getElementById('btn-send').addEventListener('click', async () => {
            const token = document.getElementById('token').value.trim();
            const status = document.getElementById('status');
            const out = document.getElementById('out');
            const sel = document.getElementById('route');
            if (!sel.value) {
                status.textContent = 'Pick an endpoint.';
                status.className = 'status err';
                return;
            }
            const { method } = parseRouteOption(sel.value);
            let reqPath = document.getElementById('apiPath').value.trim();
            if (!reqPath.startsWith('/')) {
                status.textContent = 'Path must start with /';
                status.className = 'status err';
                return;
            }

            if (pathRequiresBearer(reqPath) && !token) {
                status.textContent = 'Set a Bearer token first.';
                status.className = 'status err';
                return;
            }

            const requestUrl = resolveRequestUrl(reqPath);
            status.textContent = method + ' ' + requestUrl + ' …';
            status.className = 'status';
            try {
                const headers = { 'Accept': 'application/json' };
                if (token) headers['Authorization'] = 'Bearer ' + token;
                const opts = { method, headers };
                if (methodNeedsBody(method)) {
                    headers['Content-Type'] = 'application/json';
                    opts.body = document.getElementById('requestBody').value.trim() || '{}';
                }
                const res = await fetch(requestUrl, opts);
                const text = await res.text();
                let body;
                try { body = JSON.parse(text); } catch { body = text; }
                status.textContent = method + ' ' + requestUrl + ' → ' + res.status + ' ' + res.statusText;
                status.className = res.ok ? 'status ok' : 'status err';
                out.textContent = typeof body === 'string' ? body : JSON.stringify(body, null, 2);
            } catch (e) {
                status.textContent = 'Error: ' + e.message;
                status.className = 'status err';
                out.textContent = String(e);
            }
        });

        document.getElementById('btn-clear').addEventListener('click', () => {
            document.getElementById('out').textContent = '(cleared)';
            document.getElementById('status').textContent = '';
            document.getElementById('copy-hint').textContent = '';
        });

        document.getElementById('btn-copy').addEventListener('click', async () => {
            const out = document.getElementById('out');
            const hint = document.getElementById('copy-hint');
            const text = out ? out.textContent : '';
            if (!text || text === '(no response yet)' || text === '(cleared)') {
                hint.textContent = 'Nothing to copy.';
                return;
            }
            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(text);
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.style.position = 'fixed';
                    ta.style.left = '-9999px';
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                }
                hint.textContent = 'Copied.';
                setTimeout(() => { if (hint.textContent === 'Copied.') hint.textContent = ''; }, 2500);
            } catch (e) {
                hint.textContent = 'Copy failed: ' + e.message;
            }
        });
    </script>
</body>
</html>
