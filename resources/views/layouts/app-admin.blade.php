<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Policy Hub — Nexus Corp')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:         #F5F6F8;
            --surface:    #FFFFFF;
            --surface-2:  #F0F2F5;
            --border:     #E4E6EA;
            --border-md:  #CDD0D8;
            --text:       #0F1523;
            --muted:      #5C6478;
            --hint:       #9BA3B5;
            --green:      #15803D;
            --green-bg:   #F0FDF4;
            --green-br:   #BBF7D0;
            --red:        #B91C1C;
            --red-bg:     #FEF2F2;
            --red-br:     #FECACA;
            --amber:      #92400E;
            --amber-bg:   #FFFBEB;
            --amber-br:   #FDE68A;
            --blue:       #1D4ED8;
            --blue-bg:    #EFF6FF;
            --blue-br:    #BFDBFE;
            --radius:     8px;
            --radius-lg:  12px;
            --shadow:     0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.04);
        }

        html, body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 14px;
            line-height: 1.6;
        }

        /* ── Shell ── */
        .shell { display: flex; min-height: 100vh; }

        /* ── Sidebar ── */
        .sidenav {
            width: 220px; flex-shrink: 0;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; bottom: 0;
        }
        .sidenav-brand {
            display: flex; align-items: center; gap: 10px;
            padding: 18px 16px 16px;
            border-bottom: 1px solid var(--border);
        }
        .brand-sq {
            width: 28px; height: 28px; border-radius: 7px;
            background: var(--text);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .brand-sq svg { width: 13px; height: 13px; fill: #fff; }
        .brand-text strong { display: block; font-size: 13px; font-weight: 600; line-height: 1.2; }
        .brand-text span   { font-size: 11px; color: var(--hint); }

        .sidenav-nav { flex: 1; padding: 14px 10px; display: flex; flex-direction: column; gap: 2px; }
        .nav-section-label {
            font-size: 10px; font-weight: 500; color: var(--hint);
            letter-spacing: .09em; text-transform: uppercase;
            padding: 10px 8px 5px; margin-top: 6px;
        }
        .nav-link {
            display: flex; align-items: center; gap: 9px;
            padding: 7px 10px; border-radius: var(--radius);
            font-size: 13px; color: var(--muted);
            text-decoration: none; transition: all .12s;
        }
        .nav-link:hover { background: var(--surface-2); color: var(--text); }
        .nav-link.active { background: var(--surface-2); color: var(--text); font-weight: 500; }
        .nav-link .ni { font-size: 15px; width: 18px; text-align: center; }

        .sidenav-footer {
            padding: 12px 10px 16px;
            border-top: 1px solid var(--border);
        }
        .user-row {
            display: flex; align-items: center; gap: 9px;
            padding: 8px 10px; border-radius: var(--radius);
            background: var(--surface-2);
        }
        .user-av {
            width: 28px; height: 28px; border-radius: 50%;
            background: var(--blue-bg); color: var(--blue);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 600; flex-shrink: 0;
        }
        .user-info strong { display: block; font-size: 12px; font-weight: 500; }
        .user-info span   { font-size: 11px; color: var(--hint); }

        /* ── Main ── */
        .main { margin-left: 220px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

        .topbar {
            height: 52px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 28px;
            border-bottom: 1px solid var(--border);
            background: var(--surface);
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-title { font-size: 15px; font-weight: 600; }
        .topbar-right  { display: flex; align-items: center; gap: 10px; }
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 11px; font-weight: 500; padding: 3px 9px;
            border-radius: 20px; border: 1px solid;
        }
        .badge-green { color: var(--green); border-color: var(--green-br); background: var(--green-bg); }
        .badge-blue  { color: var(--blue);  border-color: var(--blue-br);  background: var(--blue-bg); }
        .badge-amber { color: var(--amber); border-color: var(--amber-br); background: var(--amber-bg); }
        .badge-red   { color: var(--red);   border-color: var(--red-br);   background: var(--red-bg); }
        .badge-dot { width: 5px; height: 5px; border-radius: 50%; background: currentColor; }

        .page-body { flex: 1; padding: 28px; }

        /* ── Flash ── */
        .flash {
            display: flex; align-items: center; gap: 10px;
            padding: 11px 14px; border-radius: var(--radius);
            font-size: 13px; margin-bottom: 20px;
            border: 1px solid;
            animation: slideDown .25s ease;
        }
        @keyframes slideDown { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }
        .flash-success { color: var(--green); border-color: var(--green-br); background: var(--green-bg); }
        .flash-error   { color: var(--red);   border-color: var(--red-br);   background: var(--red-bg); }

        /* ── Utility ── */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 14px; border-radius: var(--radius);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px; font-weight: 500;
            border: 1px solid; cursor: pointer;
            text-decoration: none; transition: all .12s;
            white-space: nowrap;
        }
        .btn-primary {
            background: var(--text); color: #fff; border-color: var(--text);
        }
        .btn-primary:hover { opacity: .85; }
        .btn-ghost {
            background: transparent; color: var(--muted); border-color: var(--border);
        }
        .btn-ghost:hover { background: var(--surface-2); color: var(--text); border-color: var(--border-md); }
        .btn-danger {
            background: transparent; color: var(--red); border-color: var(--red-br);
        }
        .btn-danger:hover { background: var(--red-bg); }
        .btn-sm { padding: 5px 10px; font-size: 12px; }

        @yield('page-styles')
    </style>

    @stack('styles')
</head>
<body>
<div class="shell">

    {{-- Sidebar --}}
    <aside class="sidenav">
        <div class="sidenav-brand">
            <div class="brand-sq">
                <svg viewBox="0 0 16 16"><path d="M8 1L14 5V11L8 15L2 11V5L8 1Z"/></svg>
            </div>
            <div class="brand-text">
                <strong>Nexus Corp</strong>
                <span>Policy Hub</span>
            </div>
        </div>

        <nav class="sidenav-nav">
            <div class="nav-section-label">Management</div>
            <a href="{{ route('rules.index') }}" class="nav-link {{ request()->routeIs('rules.*') ? 'active' : '' }}">
                <span class="ni">📋</span> Company Rules
            </a>

            <div class="nav-section-label">Employee</div>
            <a href="{{ route('rag.chat') }}" class="nav-link {{ request()->routeIs('rag.*') ? 'active' : '' }}">
                <span class="ni">💬</span> Policy Assistant
            </a>
        </nav>

        <div class="sidenav-footer">
            <div class="user-row">
                <div class="user-av">AK</div>
                <div class="user-info">
                    <strong>Ahmed Kamal</strong>
                    <span>Administrator</span>
                </div>
            </div>
        </div>
    </aside>

    {{-- Main --}}
    <div class="main">
        <div class="topbar">
            <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
            <div class="topbar-right">
                @yield('topbar-actions')
            </div>
        </div>

        <div class="page-body">
            @if(session('success'))
                <div class="flash flash-success">
                    <span>✓</span> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="flash flash-error">
                    <span>✕</span> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>