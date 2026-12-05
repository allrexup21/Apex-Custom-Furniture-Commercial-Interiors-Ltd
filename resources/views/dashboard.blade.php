<x-app-layout>
    @php
        $user = auth()->user();
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
        $actions = array_filter([
            in_array($user->role, ['admin', 'sales']) ? ['New order', 'orders.create', 'plus-circle'] : null,
            in_array($user->role, ['admin', 'sales']) ? ['Add client', 'clients.create', 'person-plus'] : null,
            in_array($user->role, ['admin', 'accountant']) ? ['Unpaid invoices', 'invoices.index', 'receipt', ['status' => 'unpaid']] : null,
            in_array($user->role, ['admin', 'accountant']) ? ['Payments', 'payments.index', 'cash-coin'] : null,
            ['Reports', 'reports.index', 'bar-chart-line'],
        ]);
        $stats = [
            ['Orders today', $today, 'bag-check', '#b08d57'],
            ['Active orders', $active, 'gear-wide-connected', '#1f1f1f'],
            ['Unpaid invoices', $unpaidCount, 'receipt-cutoff', '#c0773a'],
            ['Outstanding balance', number_format($outstanding, 2), 'wallet2', '#5f7a61'],
        ];
    @endphp

    <div class="card border-0 text-white mb-4 lift" style="background:linear-gradient(120deg,#1f1f1f 0%,#34302a 70%,#4a3f2c 100%)">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="small text-uppercase" style="color:#b08d57;letter-spacing:.15em">{{ now()->format('l, j F Y') }}</div>
                <h3 class="fw-semibold mb-1 mt-1">{{ $greeting }}, {{ explode(' ', $user->name)[0] }}</h3>
                <div class="text-white-50">Here is how the workshop and the books look today.</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($actions as $a)
                    <a href="{{ route($a[1], $a[3] ?? []) }}" class="btn btn-sm btn-gold px-3 py-2"><i class="bi bi-{{ $a[2] }} me-1"></i>{{ $a[0] }}</a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($stats as [$title, $value, $icon, $color])
            <div class="col-6 col-xl-3">
                <div class="card lift h-100"><div class="card-body d-flex align-items-center gap-3">
                    <div style="width:52px;height:52px;border-radius:14px;background:{{ $color }}1f;color:{{ $color }};display:grid;place-items:center;font-size:1.5rem"><i class="bi bi-{{ $icon }}"></i></div>
                    <div><div class="text-muted small">{{ $title }}</div><div class="fs-3 fw-semibold lh-1 mt-1">{{ $value }}</div></div>
                </div></div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-8"><div class="card lift h-100"><div class="card-body"><h6 class="fw-semibold">Monthly revenue <span class="text-muted fw-normal small">· payments received</span></h6><div style="height:290px"><canvas id="revenueChart"></canvas></div></div></div></div>
        <div class="col-lg-4"><div class="card lift h-100"><div class="card-body"><h6 class="fw-semibold">Payments by method</h6><div style="height:290px"><canvas id="methodChart"></canvas></div></div></div></div>
        <div class="col-lg-6"><div class="card lift h-100"><div class="card-body"><h6 class="fw-semibold">Order trend <span class="text-muted fw-normal small">· new orders per month</span></h6><div style="height:260px"><canvas id="orderChart"></canvas></div></div></div></div>
        <div class="col-lg-6"><div class="card lift h-100"><div class="card-body"><h6 class="fw-semibold">Craftsman workload <span class="text-muted fw-normal small">· active orders vs capacity</span></h6><div style="height:260px"><canvas id="loadChart"></canvas></div></div></div></div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#7a7365';
        const gold = '#b08d57', charcoal = '#1f1f1f', grid = { color: '#efe9dd' };
        const months = @json($months);
        const opts = (extra = {}) => ({ responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, ...extra });

        new Chart('revenueChart', { type: 'bar', data: { labels: months, datasets: [{ data: @json($revenue), backgroundColor: gold, borderRadius: 8, maxBarThickness: 44 }] },
            options: opts({ scales: { y: { beginAtZero: true, grid }, x: { grid: { display: false } } } }) });

        new Chart('orderChart', { type: 'line', data: { labels: months, datasets: [{ data: @json($orderTrend), borderColor: charcoal, backgroundColor: 'rgba(176,141,87,.18)', fill: true, tension: .35, pointBackgroundColor: gold, pointRadius: 4 }] },
            options: opts({ scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid }, x: { grid: { display: false } } } }) });

        const methods = @json($byMethod);
        new Chart('methodChart', { type: 'doughnut', data: { labels: Object.keys(methods).map(m => m.replace('_', ' ')), datasets: [{ data: Object.values(methods), backgroundColor: ['#b08d57', '#1f1f1f', '#c9b48a', '#5f7a61'], borderWidth: 0 }] },
            options: opts({ cutout: '65%', plugins: { legend: { display: true, position: 'bottom' } } }) });

        new Chart('loadChart', { type: 'bar', data: { labels: @json($crafts->pluck('name')), datasets: [
            { label: 'Active orders', data: @json($crafts->pluck('active_orders')), backgroundColor: gold, borderRadius: 6 },
            { label: 'Capacity', data: @json($crafts->pluck('capacity')), backgroundColor: '#e3dccd', borderRadius: 6 }] },
            options: opts({ indexAxis: 'y', plugins: { legend: { display: true, position: 'bottom' } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 }, grid }, y: { grid: { display: false } } } }) });
    </script>
    @endpush
</x-app-layout>
