<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Apex Furniture</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%231f1f1f'/%3E%3Ctext x='16' y='23' font-size='20' font-family='Arial' font-weight='700' text-anchor='middle' fill='%23b08d57'%3EA%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root{--charcoal:#1f1f1f;--ink:#2b2b2b;--gold:#b08d57;--gold-dark:#8f7040;--beige:#f5f0e8;--line:#e8e1d4}
        body{font-family:'Inter',system-ui,sans-serif;background:var(--beige);color:var(--ink)}
        a{color:var(--gold-dark);text-decoration:none;transition:color .2s}a:hover{color:var(--charcoal)}
        .avatar{width:34px;height:34px;flex:none;border-radius:50%;background:var(--gold);color:var(--charcoal);font-weight:700;display:grid;place-items:center}
        #sidebar{position:fixed;inset:0 auto 0 0;width:252px;background:var(--charcoal);border-right:2px solid var(--gold);display:flex;flex-direction:column;padding:1rem .75rem;z-index:1040;overflow-y:auto;overflow-x:hidden;transition:width .25s ease,transform .25s ease}
        #sidebar .brand{display:flex;align-items:center;gap:.75rem;padding:.4rem .5rem 1.2rem;color:#fff;font-weight:600;white-space:nowrap}
        .mark{width:34px;height:34px;flex:none;border-radius:9px;background:var(--gold);color:var(--charcoal);display:grid;place-items:center;font-weight:700}
        .side-link{display:flex;align-items:center;gap:.8rem;width:100%;padding:.6rem .75rem;margin-bottom:2px;border:0;background:none;border-radius:10px;color:#cfc9bd;font-size:.88rem;font-weight:500;white-space:nowrap;text-align:left;transition:all .2s}
        .side-link i{font-size:1.1rem;flex:none;width:22px;text-align:center}
        .side-link:hover{color:#fff;background:rgba(255,255,255,.08)}
        .side-link.active{color:var(--gold);background:rgba(176,141,87,.14)}
        .side-foot{margin-top:auto;padding-top:1rem;border-top:1px solid rgba(255,255,255,.1)}
        .who{display:flex;align-items:center;gap:.7rem;padding:.4rem .5rem;margin-bottom:.4rem;white-space:nowrap}
        #main{margin-left:252px;min-height:100vh;transition:margin-left .25s ease}
        .topbar{display:flex;align-items:center;gap:.9rem;padding:.7rem 2rem;position:sticky;top:0;z-index:1030;background:rgba(245,240,232,.92);backdrop-filter:blur(6px);border-bottom:1px solid var(--line)}
        .content{padding:1.5rem 2rem 3rem;max-width:1500px}
        body.collapsed #sidebar{width:76px}
        body.collapsed #main{margin-left:76px}
        body.collapsed .label{display:none}
        body.collapsed .brand,body.collapsed .side-link,body.collapsed .who{justify-content:center}
        #scrim{display:none}
        @media(max-width:991px){
            #sidebar{transform:translateX(-100%);width:252px!important}
            body.open #sidebar{transform:none}
            #main{margin-left:0!important}
            body.open #scrim{display:block;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:1035}
            body.collapsed .label{display:inline}
            body.collapsed .brand,body.collapsed .side-link,body.collapsed .who{justify-content:flex-start}
            .topbar,.content{padding-left:1rem;padding-right:1rem}
        }
        .card{border:1px solid var(--line);border-radius:14px;box-shadow:0 2px 10px rgba(31,31,31,.05)}
        .lift{transition:transform .2s,box-shadow .2s}.lift:hover{transform:translateY(-3px);box-shadow:0 12px 26px rgba(31,31,31,.12)}
        .btn{border-radius:10px;font-weight:500;transition:all .2s}
        .btn-primary{--bs-btn-bg:var(--charcoal);--bs-btn-border-color:var(--charcoal);--bs-btn-hover-bg:var(--gold);--bs-btn-hover-border-color:var(--gold);--bs-btn-active-bg:var(--gold-dark);--bs-btn-active-border-color:var(--gold-dark)}
        .btn-outline-primary{--bs-btn-color:var(--charcoal);--bs-btn-border-color:var(--charcoal);--bs-btn-hover-bg:var(--charcoal);--bs-btn-hover-border-color:var(--charcoal);--bs-btn-active-bg:var(--charcoal)}
        .btn-gold{background:var(--gold);color:#fff;border:0}.btn-gold:hover{background:var(--gold-dark);color:#fff}
        .form-control,.form-select{border-radius:10px;border-color:var(--line)}
        .form-control:focus,.form-select:focus{border-color:var(--gold);box-shadow:0 0 0 .2rem rgba(176,141,87,.2)}
        .table{--bs-table-bg:#fff;border-collapse:separate;border-spacing:0;border-radius:14px;overflow:hidden;border:1px solid var(--line);box-shadow:0 2px 10px rgba(31,31,31,.05)}
        .table th{background:#faf7f1;font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;color:#7a7365;font-weight:600}
        .table tbody tr{transition:background .15s}.table tbody tr:hover>*{background:#fbf8f2}
        .badge.text-bg-secondary{background:var(--charcoal)!important}
        .page-link{color:var(--charcoal)}.active>.page-link{background:var(--charcoal);border-color:var(--charcoal)}
        .page-title{font-weight:600;letter-spacing:-.01em}
        .page{animation:fade .35s ease}@keyframes fade{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}
    </style>
</head>
<body>
@php
    $role = auth()->user()->role;
    $links = [
        ['Dashboard', 'dashboard', '*', 'speedometer2'], ['Orders', 'orders.index', '*', 'box-seam'],
        ['Clients', 'clients.index', 'admin,sales', 'people'], ['Workload', 'workload', 'admin,sales', 'hammer'],
        ['Invoices', 'invoices.index', 'admin,accountant,client', 'receipt'], ['Payments', 'payments.index', 'admin,accountant', 'cash-coin'],
        ['Reports', 'reports.index', 'admin,sales,accountant', 'bar-chart-line'], ['Products', 'products.index', 'admin', 'grid'],
        ['Categories', 'categories.index', 'admin', 'tags'], ['Materials', 'materials.index', 'admin', 'boxes'],
        ['Staff', 'users.index', 'admin', 'person-badge'],
    ];
@endphp
<script>try{if(localStorage.getItem('sb')==='1'&&innerWidth>991)document.body.classList.add('collapsed')}catch(e){}</script>
<aside id="sidebar">
    <a class="brand" href="{{ route('dashboard') }}" title="Apex Furniture">
        <span class="mark">A</span><span class="label" style="letter-spacing:.14em;font-size:.95rem">APEX FURNITURE</span>
    </a>
    <nav>
        @foreach ($links as [$label, $route, $roles, $icon])
            @if ($roles === '*' || in_array($role, explode(',', $roles)))
                <a class="side-link {{ request()->routeIs(explode('.', $route)[0].'*') ? 'active' : '' }}" href="{{ route($route) }}" title="{{ $label }}"><i class="bi bi-{{ $icon }}"></i><span class="label">{{ $label }}</span></a>
            @endif
        @endforeach
    </nav>
    <div class="side-foot">
        <div class="who" title="{{ auth()->user()->name }}">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="label lh-1"><div class="text-white small fw-semibold">{{ auth()->user()->name }}</div><div class="text-uppercase" style="color:var(--gold);font-size:.62rem;letter-spacing:.1em">{{ $role }}</div></div>
        </div>
        <form method="post" action="{{ route('logout') }}">@csrf
            <button class="side-link" title="Log out"><i class="bi bi-box-arrow-right"></i><span class="label">Log out</span></button>
        </form>
    </div>
</aside>
<div id="scrim"></div>
<div id="main">
    <header class="topbar">
        <button id="toggle" class="btn btn-sm btn-light border" title="Fold / unfold menu"><i class="bi bi-layout-sidebar-inset"></i></button>
        <span class="text-muted small d-none d-md-inline">Apex Custom Furniture &amp; Commercial Interiors Ltd</span>
    </header>
    <div class="content page">
        @isset($header)<h4 class="page-title mb-3">{{ $header }}</h4>@endisset
        @if (session('ok'))<div class="alert alert-success border-0 shadow-sm"><i class="bi bi-check-circle me-1"></i>{{ session('ok') }}</div>@endif
        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        {{ $slot }}
    </div>
</div>
<script>
    const body = document.body, narrow = matchMedia('(max-width:991px)');
    document.getElementById('toggle').onclick = () => {
        if (narrow.matches) return body.classList.toggle('open');
        body.classList.toggle('collapsed');
        try { localStorage.setItem('sb', body.classList.contains('collapsed') ? '1' : '0'); } catch (e) {}
    };
    document.getElementById('scrim').onclick = () => body.classList.remove('open');
</script>
@stack('scripts')
</body>
</html>
