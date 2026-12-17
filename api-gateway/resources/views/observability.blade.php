<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Gateway — Observability Dashboard</title>
    <style>
        :root {
            --bg-base: #0b1120;
            --bg-surface: #111827;
            --bg-card: #162033;
            --bg-elevated: #1e293b;
            --border-subtle: rgba(148, 163, 184, 0.14);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --accent-blue: #38bdf8;
            --accent-indigo: #818cf8;
            --accent-green: #34d399;
            --accent-amber: #fbbf24;
            --accent-red: #f87171;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif;
            background: radial-gradient(circle at top right, #172554 0%, var(--bg-base) 45%);
            color: var(--text-primary);
            min-height: 100vh;
            padding: 28px 24px 48px;
            line-height: 1.5;
        }

        .container {
            max-width: 1320px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-subtle);
        }

        .title-group h1 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .title-badge {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 3px 10px;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.15);
            color: var(--accent-blue);
            border: 1px solid rgba(56, 189, 248, 0.3);
        }

        .subtitle {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-top: 4px;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            background: var(--bg-elevated);
            color: var(--text-primary);
            border: 1px solid var(--border-subtle);
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .btn:hover {
            background: #273549;
            border-color: rgba(56, 189, 248, 0.4);
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 10px 25px -12px rgba(0, 0, 0, 0.5);
        }

        .card-label {
            font-size: 0.76rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-secondary);
            margin-bottom: 10px;
        }

        .card-value {
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        .card-meta {
            font-size: 0.78rem;
            color: var(--text-muted);
            margin-top: 6px;
        }

        .value-blue { color: var(--accent-blue); }
        .value-indigo { color: var(--accent-indigo); }
        .value-amber { color: var(--accent-amber); }
        .value-red { color: var(--accent-red); }
        .value-green { color: var(--accent-green); }

        .health-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 4px;
        }

        .health-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.82rem;
            padding: 6px 10px;
            border-radius: 8px;
            background: rgba(15, 23, 42, 0.55);
            border: 1px solid rgba(148, 163, 184, 0.08);
        }

        .health-name {
            color: var(--text-primary);
            font-weight: 500;
        }

        .health-port {
            color: var(--text-muted);
            font-size: 0.75rem;
            margin-left: 4px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        .pill-up {
            background: rgba(52, 211, 153, 0.14);
            color: var(--accent-green);
            border: 1px solid rgba(52, 211, 153, 0.35);
        }

        .pill-down {
            background: rgba(248, 113, 113, 0.14);
            color: var(--accent-red);
            border: 1px solid rgba(248, 113, 113, 0.35);
        }

        .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .section-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 12px 30px -15px rgba(0, 0, 0, 0.6);
        }

        .section-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 22px;
            border-bottom: 1px solid var(--border-subtle);
            background: rgba(15, 23, 42, 0.45);
        }

        .section-header h2 {
            font-size: 1.05rem;
            font-weight: 600;
        }

        .section-header span {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.84rem;
        }

        thead th {
            text-align: left;
            padding: 12px 16px;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-secondary);
            background: rgba(15, 23, 42, 0.3);
            border-bottom: 1px solid var(--border-subtle);
            white-space: nowrap;
        }

        tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.08);
            vertical-align: middle;
        }

        tbody tr:hover {
            background: rgba(30, 41, 59, 0.45);
        }

        .mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.8rem;
        }

        .trace-id {
            color: var(--accent-blue);
            background: rgba(56, 189, 248, 0.1);
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid rgba(56, 189, 248, 0.2);
            white-space: nowrap;
        }

        .method-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.72rem;
            font-weight: 700;
            background: rgba(129, 140, 248, 0.16);
            color: var(--accent-indigo);
            border: 1px solid rgba(129, 140, 248, 0.3);
        }

        .status-badge {
            display: inline-block;
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .status-2xx {
            background: rgba(52, 211, 153, 0.14);
            color: var(--accent-green);
            border: 1px solid rgba(52, 211, 153, 0.3);
        }

        .status-4xx {
            background: rgba(251, 191, 36, 0.14);
            color: var(--accent-amber);
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .status-5xx {
            background: rgba(248, 113, 113, 0.14);
            color: var(--accent-red);
            border: 1px solid rgba(248, 113, 113, 0.3);
        }

        .hops-flow {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
        }

        .hop-node {
            background: var(--bg-elevated);
            border: 1px solid rgba(148, 163, 184, 0.18);
            color: var(--text-primary);
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 0.75rem;
            white-space: nowrap;
        }

        .hop-arrow {
            color: var(--accent-blue);
            font-weight: 700;
            font-size: 0.85rem;
        }

        .empty-state {
            text-align: center;
            padding: 44px 20px;
            color: var(--text-secondary);
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="title-group">
                <h1>
                    API Gateway Observability
                    <span class="title-badge">Port 8000</span>
                </h1>
                <p class="subtitle">Monitoring 5 Metrik Utama &amp; Distributed Tracing (X-Trace-Id) Lintas Microservice</p>
            </div>
            <div class="actions">
                <a href="/api/metrics" target="_blank" class="btn">JSON /api/metrics</a>
                <button type="button" class="btn" onclick="window.location.reload()">Refresh Data</button>
            </div>
        </header>

        <section class="metrics-grid">
            <div class="card">
                <div class="card-label">1. Total Request Rate</div>
                <div class="card-value value-blue">{{ number_format($metrics['total_requests']) }}</div>
                <div class="card-meta">Akumulasi seluruh request masuk ke gateway</div>
            </div>

            <div class="card">
                <div class="card-label">2. Latency P95</div>
                <div class="card-value value-indigo">{{ $metrics['latency_p95_ms'] }} <span style="font-size: 1rem; font-weight: 500;">ms</span></div>
                <div class="card-meta">Persentil ke-95 dari maks. 200 request terakhir</div>
            </div>

            <div class="card">
                <div class="card-label">3. Error Rate (4xx / 5xx)</div>
                <div class="card-value {{ $metrics['error_rate_percent'] > 0 ? 'value-amber' : 'value-green' }}">
                    {{ $metrics['error_rate_percent'] }}%
                </div>
                <div class="card-meta">Total error: {{ $metrics['error_4xx_5xx_count'] }} response (&ge; 400)</div>
            </div>

            <div class="card">
                <div class="card-label">4. JWT Rejected (401)</div>
                <div class="card-value {{ $metrics['jwt_rejected_count'] > 0 ? 'value-red' : 'value-green' }}">
                    {{ number_format($metrics['jwt_rejected_count']) }}
                </div>
                <div class="card-meta">Request ditolak karena token tidak valid / expired</div>
            </div>

            <div class="card">
                <div class="card-label">5. Service Health Status</div>
                <div class="health-list">
                    @foreach($metrics['service_health'] as $serviceName => $info)
                        <div class="health-item">
                            <div>
                                <span class="health-name">{{ $serviceName }}</span>
                                <span class="health-port">:{{ $info['port'] }}</span>
                            </div>
                            <span class="pill {{ $info['status'] === 'UP' ? 'pill-up' : 'pill-down' }}">
                                <span class="dot"></span>
                                {{ $info['status'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section-card">
            <div class="section-header">
                <h2>Distributed Tracing (X-Trace-Id)</h2>
                <span>Menampilkan maksimal 15 transaksi terakhir</span>
            </div>

            <div class="table-wrap">
                @if(count($traces) > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>Trace ID</th>
                                <th>Method</th>
                                <th>Endpoint</th>
                                <th>Status</th>
                                <th>Durasi</th>
                                <th>Alur Hops Lintas Service</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($traces as $trace)
                                @php
                                    $status = (int) ($trace['status'] ?? 200);
                                    $statusClass = $status >= 500 ? 'status-5xx' : ($status >= 400 ? 'status-4xx' : 'status-2xx');
                                @endphp
                                <tr>
                                    <td class="mono" style="color: var(--text-secondary); white-space: nowrap;">
                                        {{ \Illuminate\Support\Carbon::parse($trace['timestamp'])->format('Y-m-d H:i:s') }}
                                    </td>
                                    <td>
                                        <span class="mono trace-id">{{ $trace['trace_id'] }}</span>
                                    </td>
                                    <td>
                                        <span class="method-badge">{{ $trace['method'] }}</span>
                                    </td>
                                    <td class="mono">{{ $trace['endpoint'] }}</td>
                                    <td>
                                        <span class="status-badge {{ $statusClass }}">{{ $status }}</span>
                                    </td>
                                    <td class="mono" style="white-space: nowrap;">{{ $trace['duration_ms'] }} ms</td>
                                    <td>
                                        <div class="hops-flow">
                                            @foreach(($trace['hops'] ?? []) as $index => $hop)
                                                @if($index > 0)
                                                    <span class="hop-arrow">&rarr;</span>
                                                @endif
                                                <span class="hop-node">{{ $hop }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        Belum ada trace tercatat. Kirim request ke <code>/api/produk</code>, <code>/api/pesanan</code>, atau <code>/api/pembayaran</code> melalui API Gateway.
                    </div>
                @endif
            </div>
        </section>
    </div>
</body>
</html>
