<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Policy Hub — Nexus Corp')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #FAFAFA;
            --surface:   #F3F4F6;
            --border:    #E5E7EB;
            --border-md: #D1D5DB;
            --text:      #111827;
            --muted:     #6B7280;
            --hint:      #9CA3AF;
            --success:   #16A34A;
            --success-bg:#F0FDF4;
            --success-br:#BBF7D0;
            --info:      #2563EB;
            --info-bg:   #EFF6FF;
            --radius:    8px;
            --radius-lg: 12px;
        }

        html, body {
            height: 100%;
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 14px;
            line-height: 1.6;
            overflow: hidden;
        }

        @yield('page-styles')
    </style>

    @stack('styles')
</head>
<body>
    @yield('content')
    @stack('scripts')
</body>
</html>