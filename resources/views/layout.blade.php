<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#12313b">
    @php
        $metaDescription = trim(strip_tags($__env->yieldContent('meta_description'))) ?: 'Consulta la carta y realiza tu pedido en Punto de Encuentro.';
        $metaTitle = trim($__env->yieldContent('title')) ?: 'Punto de Encuentro';
        $publicUrl = request()->isSecure() ? url()->current() : url()->current();
    @endphp
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $publicUrl }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_PE">
    <meta property="og:site_name" content="Punto de Encuentro">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $publicUrl }}">
    <meta property="og:image" content="{{ asset('pwa-icon.svg') }}">
    <meta name="twitter:card" content="summary">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('pwa-icon.svg') }}" type="image/svg+xml">
    <title>@yield('title', 'Punto de Encuentro')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #315849;
            --primary-2: #203d34;
            --primary-soft: #e8eee8;
            --accent: #bd7048;
            --success: #35674d;
            --danger: #a64d42;
            --dark: #242d28;
            --muted: #6f766f;
            --card: #fffefa;
            --bg-soft: #f3f0e8;
            --bs-primary: #315849;
            --bs-primary-rgb: 49, 88, 73;
            --bs-link-color: #315849;
            --bs-link-hover-color: #203d34;
        }

        * { box-sizing: border-box; }

        body {
            background: #f5f3ed;
            color: var(--dark);
            font-family: Inter, "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }

        a { text-decoration: none; }

        .navbar {
            background: var(--primary-2);
            box-shadow: 0 3px 12px rgba(48, 46, 41, 0.12);
            padding: 0.9rem 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: 0.4px;
        }

        .navbar .btn {
            font-weight: 600;
            border-radius: 12px;
            padding: 0.68rem 1rem;
        }

        .hero {
            background: #42513f;
            color: #fff;
            padding: 5.5rem 0 4.5rem;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, rgba(255,255,255,0.09), transparent 34%);
        }

        .hero .container {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: clamp(2.3rem, 5vw, 4.2rem);
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .hero p {
            font-size: 1.15rem;
            opacity: 0.95;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary-2);
            margin-bottom: 1.5rem;
        }

        .card-plato {
            border: 0;
            border-radius: 12px;
            background: var(--card);
            box-shadow: 0 5px 18px rgba(48, 46, 41, 0.07);
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }

        .card-plato:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 22px rgba(48, 46, 41, 0.12);
        }

        .card-plato-agregado {
            animation: cart-added-highlight 1.8s ease-out both;
            scroll-margin-top: 1.25rem;
        }

        .btn-plato-agregado {
            animation: cart-added-button 1.8s ease-out both;
        }

        @keyframes cart-added-highlight {
            0%, 35% {
                box-shadow: 0 0 0 3px rgba(88, 104, 79, 0.32), 0 8px 24px rgba(48, 46, 41, 0.12);
            }
            100% {
                box-shadow: 0 5px 18px rgba(48, 46, 41, 0.07);
            }
        }

        @keyframes cart-added-button {
            0%, 35% {
                background-color: #426b4f;
                transform: scale(1.04);
            }
            100% {
                background-color: var(--primary);
                transform: scale(1);
            }
        }

        .card-plato img {
            height: 220px;
            object-fit: cover;
        }

        .card-plato .card-body {
            padding: 1.2rem 1.2rem 1.15rem;
        }

        .card-plato .card-title {
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .precio {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--primary);
        }

        .btn {
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            box-shadow: none;
        }

        .btn-primary:hover {
            filter: brightness(1.04);
        }

        .btn-success {
            background: var(--success);
            border-color: var(--success);
        }

        .btn-warning {
            background: #e4bd77;
            border-color: #e4bd77;
            color: #332b20;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.76rem;
            padding: 0.52rem 0.8rem;
            border-radius: 999px;
            font-weight: 700;
        }

        .table thead th {
            background: #eeece4;
            color: var(--primary-2);
            font-weight: 700;
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid #dcd7cc;
            padding: 0.72rem 0.9rem;
            background-color: #fff;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.2rem rgba(88, 104, 79, 0.14);
            border-color: var(--primary);
        }

        footer {
            background: #302e29;
            color: rgba(255,255,255,0.85);
            padding: 2rem 0;
            margin-top: 4rem;
        }

        .summary-box {
            background: var(--card);
            border: 1px solid #e4dfd4;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(48, 46, 41, 0.06);
        }

        .orders-cards-mobile {
            display: none;
        }

        .order-mobile-card,
        .order-mobile-empty {
            background: var(--card);
            border: 1px solid #e4dfd4;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(48, 46, 41, 0.06);
            padding: 1rem;
        }

        .order-mobile-card + .order-mobile-card {
            margin-top: 0.85rem;
        }

        .order-status {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 0.35rem 0.65rem;
            font-size: 0.75rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .order-status-pending {
            background: #f4ead3;
            color: #71551e;
        }

        .order-status-preparing {
            background: #e4edf3;
            color: #365c72;
        }

        .order-status-delivered {
            background: #e3eee4;
            color: #365f3d;
        }

        .order-status-cancelled {
            background: #f4e5e1;
            color: #8a4137;
        }

        .order-customer-phone {
            display: inline-block;
            color: var(--primary-2);
            font-weight: 700;
        }

        .order-mobile-items {
            margin: 0.85rem 0 0;
            padding: 0.75rem 0 0 1.2rem;
            border-top: 1px solid #ece8df;
            color: var(--muted);
        }

        .order-mobile-items li + li {
            margin-top: 0.25rem;
        }

        .whatsapp-chat {
            position: fixed;
            z-index: 1030;
            right: 1.25rem;
            bottom: calc(1.25rem + env(safe-area-inset-bottom));
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            min-height: 52px;
            padding: 0.7rem 1rem;
            border-radius: 999px;
            background: #287c50;
            color: #fff;
            box-shadow: 0 5px 16px rgba(36, 71, 47, 0.24);
            font-weight: 700;
        }

        .whatsapp-chat:hover,
        .whatsapp-chat:focus {
            background: #206841;
            color: #fff;
        }

        .whatsapp-chat svg {
            width: 24px;
            height: 24px;
            flex: 0 0 auto;
            fill: currentColor;
        }

        .site-assistant {
            position: fixed;
            z-index: 1031;
            right: 1.25rem;
            bottom: calc(1.25rem + env(safe-area-inset-bottom));
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.65rem;
        }

        .assistant-panel {
            width: min(340px, calc(100vw - 2rem));
            overflow: hidden;
            border: 1px solid #dde5df;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 18px 48px rgba(18, 49, 59, 0.18);
        }

        .assistant-panel[hidden] {
            display: none;
        }

        .assistant-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.8rem;
            padding: 0.75rem 0.85rem;
            background: var(--primary-2);
            color: #fff;
        }

        .assistant-header strong {
            display: block;
            font-size: 0.86rem;
        }

        .assistant-header small {
            display: block;
            margin-top: 0.12rem;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.65rem;
        }

        .assistant-close {
            width: 32px;
            height: 32px;
            border: 1px solid rgba(255, 255, 255, 0.24);
            border-radius: 50%;
            background: transparent;
            color: #fff;
        }

        .assistant-messages {
            max-height: 250px;
            overflow-y: auto;
            padding: 0.85rem;
        }

        .assistant-message {
            max-width: 88%;
            margin-bottom: 0.55rem;
            padding: 0.62rem 0.72rem;
            border-radius: 12px 12px 12px 3px;
            background: #eff4f1;
            color: #34474e;
            font-size: 0.78rem;
            line-height: 1.45;
        }

        .assistant-message.is-user {
            margin-left: auto;
            border-radius: 12px 12px 3px 12px;
            background: #dfeaf4;
            color: #18354d;
        }

        .assistant-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem;
            padding: 0 0.85rem 0.75rem;
        }

        .assistant-actions button {
            border: 1px solid #d7e2dc;
            border-radius: 999px;
            background: #fff;
            color: #34564c;
            padding: 0.38rem 0.58rem;
            font-size: 0.68rem;
            font-weight: 750;
        }

        .assistant-actions button:hover,
        .assistant-actions button:focus-visible {
            border-color: #74a98e;
            background: #eef7f1;
        }

        .assistant-whatsapp-link {
            border: 1px solid #87b89d;
            border-radius: 999px;
            background: #287c50;
            color: #fff;
            padding: 0.38rem 0.58rem;
            font-size: 0.68rem;
            font-weight: 750;
        }

        .assistant-whatsapp-link:hover,
        .assistant-whatsapp-link:focus {
            background: #206841;
            color: #fff;
        }

        .assistant-input-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 0.45rem;
            padding: 0.65rem;
            border-top: 1px solid #edf1ed;
        }

        .assistant-input-row input {
            min-width: 0;
            border: 1px solid #dfe6e1;
            border-radius: 9px;
            padding: 0.58rem 0.65rem;
            font-size: 0.76rem;
        }

        .assistant-input-row button,
        .assistant-toggle {
            border: 0;
            background: var(--primary);
            color: #fff;
        }

        .assistant-input-row button {
            min-width: 38px;
            border-radius: 9px;
        }

        .assistant-toggle {
            display: inline-flex;
            min-height: 52px;
            align-items: center;
            gap: 0.65rem;
            padding: 0.7rem 1rem;
            border-radius: 999px;
            box-shadow: 0 8px 22px rgba(18, 49, 59, 0.2);
            font-size: 0.82rem;
            font-weight: 750;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 1.25rem;
        }

        button, .btn, input, select, textarea {
            touch-action: manipulation;
        }

        :focus-visible {
            outline: 3px solid rgba(193, 122, 66, 0.85);
            outline-offset: 2px;
        }

        .table-responsive {
            border-radius: 14px;
            -webkit-overflow-scrolling: touch;
        }

        .table-responsive table {
            min-width: 640px;
        }

        #nuestro-menu {
            scroll-margin-top: 1.5rem;
        }

        @media (max-width: 991.98px) {
            .navbar-collapse {
                padding-top: 0.75rem;
            }

            .navbar-nav {
                align-items: stretch !important;
                padding: 0.5rem 0 0.25rem;
            }

            .navbar-nav .nav-item,
            .navbar-nav .nav-item form,
            .navbar-nav .nav-item .btn {
                width: 100%;
            }

            .navbar-nav .btn {
                min-height: 44px;
            }

            .navbar-nav .position-relative .badge {
                left: auto !important;
                right: 0.5rem;
                top: 50% !important;
                transform: translateY(-50%) !important;
            }
        }

        @media (max-width: 767.98px) {
            body {
                font-size: 0.98rem;
            }

            .hero {
                padding: 3.4rem 0 3rem;
            }

            .hero h1 {
                font-size: clamp(2rem, 10vw, 3.1rem);
                overflow-wrap: anywhere;
            }

            .hero p {
                font-size: 1rem;
            }

            .section-title {
                font-size: 1.6rem;
            }

            .container.py-5 {
                padding-top: 2rem !important;
                padding-bottom: 2rem !important;
            }

            .card-plato {
                border-radius: 16px;
            }

            .card-plato img {
                height: 205px;
            }

            .card-plato .card-body,
            .summary-box .card-body {
                padding: 1.15rem;
            }

            .precio {
                font-size: 1.25rem;
            }

            .btn {
                min-height: 44px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .table-responsive {
                border: 1px solid #e7edf4;
            }

            .table-responsive table {
                min-width: 700px;
                margin-bottom: 0;
            }

            .mobile-stack-actions > .btn,
            .mobile-stack-actions > form,
            .mobile-stack-actions > form .btn {
                width: 100%;
            }

            .mobile-stack-actions {
                width: 100%;
            }

            .mobile-stack-actions .btn {
                min-height: 46px;
            }

            .delivery-choice {
                min-height: 84px;
            }

            .orders-table-desktop {
                display: none;
            }

            .orders-cards-mobile {
                display: block;
            }

            footer {
                padding-bottom: calc(1.25rem + env(safe-area-inset-bottom));
            }
        }

        @media (max-width: 380px) {
            .navbar-brand {
                font-size: 1.15rem;
            }

            .hero {
                padding: 2.75rem 0 2.5rem;
            }

            .card-plato img {
                height: 180px;
            }

            .whatsapp-chat {
                right: 1rem;
                width: 54px;
                height: 54px;
                min-height: 54px;
                justify-content: center;
                padding: 0;
            }

            .whatsapp-chat-label {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
            }
        }

        .navbar {
            background: var(--primary-2);
            box-shadow: 0 8px 26px rgba(23, 42, 34, 0.16);
            padding: 0.85rem 0;
        }

        .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            font-size: 1.15rem;
            letter-spacing: 0;
        }

        .brand-mark {
            display: grid;
            width: 40px;
            height: 40px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, 0.24);
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.1);
            color: #f0c59d;
            font-size: 1.15rem;
        }

        .navbar .btn {
            border-radius: 999px;
            font-size: 0.9rem;
            padding: 0.62rem 1rem;
        }

        .navbar .btn-outline-light {
            border-color: rgba(255, 255, 255, 0.26);
        }

        .navbar .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .hero {
            padding: clamp(3.5rem, 5vw, 5rem) 0;
            background:
                radial-gradient(ellipse at 82% 18%, rgba(201, 145, 96, 0.18), transparent 32%),
                linear-gradient(115deg, #1d3931 0%, #284b3e 62%, #315849 100%);
        }

        .hero::after {
            background: radial-gradient(circle at 8% 95%, rgba(255, 255, 255, 0.07), transparent 30%);
        }

        .hero-content {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(300px, 0.88fr);
            align-items: center;
            gap: clamp(2.5rem, 7vw, 6rem);
        }

        .hero-copy {
            max-width: 610px;
        }

        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            margin-bottom: 1.25rem;
            color: #e7c39f;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .hero-kicker::before {
            width: 28px;
            height: 1px;
            background: currentColor;
            content: "";
        }

        .hero h1 {
            max-width: 650px;
            margin-bottom: 1.1rem;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(2.8rem, 5.3vw, 5rem);
            font-weight: 500;
            letter-spacing: -0.045em;
            line-height: 1.04;
        }

        .hero p {
            max-width: 500px;
            margin-bottom: 1.75rem;
            color: rgba(255, 255, 255, 0.78);
            font-size: clamp(1rem, 1.4vw, 1.15rem);
            line-height: 1.75;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1rem;
        }

        .hero-note {
            color: rgba(255, 255, 255, 0.72);
            font-size: 0.88rem;
        }

        .hero .btn-warning {
            border: 0;
            border-radius: 999px;
            background: #d58c5b;
            box-shadow: 0 10px 24px rgba(15, 29, 23, 0.2);
            color: #1e3028;
            font-size: 0.95rem;
            padding: 0.9rem 1.5rem;
        }

        .hero .btn-warning:hover {
            background: #e2a071;
            color: #1e3028;
            transform: translateY(-1px);
        }

        .hero-visual {
            position: relative;
            min-height: 340px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 28px;
            background: #d7c4a8;
            box-shadow: 0 26px 65px rgba(12, 27, 21, 0.3);
            isolation: isolate;
        }

        .hero-visual-empty {
            background:
                radial-gradient(ellipse at 68% 32%, rgba(223, 177, 127, 0.62), transparent 25%),
                radial-gradient(ellipse at 35% 75%, rgba(240, 216, 184, 0.42), transparent 32%),
                linear-gradient(140deg, #947654, #435b48 72%);
        }

        .hero-visual img {
            position: absolute;
            z-index: -2;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-visual::after {
            position: absolute;
            z-index: -1;
            inset: 30% 0 0;
            background: linear-gradient(transparent, rgba(20, 35, 28, 0.8));
            content: "";
        }

        .hero-dish-caption {
            position: absolute;
            right: 1.5rem;
            bottom: 1.4rem;
            left: 1.5rem;
            color: #fff;
        }

        .hero-dish-caption small {
            display: block;
            margin-bottom: 0.25rem;
            color: #e8c39f;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .hero-dish-caption strong {
            display: block;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 1.55rem;
            font-weight: 500;
        }

        .hero-dish-caption span {
            color: rgba(255, 255, 255, 0.83);
        }

        .container.py-5 {
            padding-top: clamp(2.75rem, 5vw, 4.5rem) !important;
            padding-bottom: clamp(2.75rem, 5vw, 4.5rem) !important;
        }

        .summary-box {
            border: 1px solid #e8e4da;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(38, 48, 41, 0.055);
        }

        .summary-box .form-label {
            color: #3d4941;
            font-size: 0.88rem;
        }

        .section-title {
            color: var(--primary-2);
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(1.8rem, 3vw, 2.45rem);
            font-weight: 500;
            letter-spacing: -0.025em;
        }

        #nuestro-menu > div > span {
            color: var(--accent) !important;
            letter-spacing: 0.12em;
        }

        #nuestro-menu nav .btn {
            border-color: #d6d9d1;
            border-radius: 999px;
            background: #fffefa;
            color: var(--primary-2);
            font-weight: 650;
            padding: 0.48rem 0.85rem;
        }

        #nuestro-menu nav .btn:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        .card-plato {
            border-radius: 20px;
            background: var(--card);
            box-shadow: 0 8px 26px rgba(38, 48, 41, 0.075);
        }

        .card-plato:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 34px rgba(38, 48, 41, 0.13);
        }

        .card-plato img {
            height: 235px;
            transition: transform 0.45s ease;
        }

        .card-plato:hover img {
            transform: scale(1.035);
        }

        .card-plato .card-body {
            padding: 1.35rem;
        }

        .card-plato .card-title {
            font-size: 1.13rem;
            letter-spacing: -0.015em;
        }

        .card-plato .badge {
            border-radius: 999px;
            background: var(--primary-soft) !important;
            color: var(--primary-2) !important;
            font-size: 0.68rem;
            font-weight: 750;
            padding: 0.45rem 0.65rem;
        }

        .card-plato .card-text {
            color: #737971 !important;
            font-size: 0.92rem;
            line-height: 1.65;
        }

        .card-plato details {
            padding: 0.7rem 0.8rem;
            border-radius: 12px;
            background: #f6f5f0;
        }

        .card-plato details summary {
            color: var(--primary-2);
            cursor: pointer;
        }

        .precio {
            color: var(--primary-2);
            font-size: 1.32rem;
            letter-spacing: -0.02em;
        }

        .btn {
            border-radius: 999px;
            font-weight: 700;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: var(--primary-2);
            border-color: var(--primary-2);
        }

        .btn-outline-primary {
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-warning {
            background: #d58c5b;
            border-color: #d58c5b;
            color: #1e3028;
        }

        .form-control,
        .form-select {
            border-color: #dedfd8;
            border-radius: 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.22rem rgba(49, 88, 73, 0.13);
        }

        .table thead th {
            background: #edf0e9;
            color: var(--primary-2);
        }

        footer {
            margin-top: 2rem;
            background: #203d34;
            color: rgba(255, 255, 255, 0.74);
            font-size: 0.88rem;
            letter-spacing: 0.02em;
            padding: 2.2rem 0;
        }

        @media (max-width: 767.98px) {
            .hero {
                padding: 3.5rem 0 3rem;
            }

            .hero-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .hero h1 {
                max-width: 540px;
                font-size: clamp(2.65rem, 12vw, 4rem);
            }

            .hero-visual {
                min-height: 280px;
                border-radius: 22px;
            }

            .hero-actions {
                gap: 0.8rem;
            }

            .hero-note {
                width: 100%;
            }

            .card-plato img {
                height: 220px;
            }
        }

        :root {
            --primary: #075d75;
            --primary-2: #12313b;
            --primary-soft: #e8f0f1;
            --accent: #d99a45;
            --dark: #172a31;
            --muted: #64737a;
            --card: #fff;
            --bg-soft: #f5f7f6;
            --bs-primary: #075d75;
            --bs-primary-rgb: 7, 93, 117;
            --bs-link-color: #075d75;
            --bs-link-hover-color: #12313b;
        }

        body {
            background: #f7f8f6;
            color: var(--dark);
            font-family: "DM Sans", "Segoe UI", sans-serif;
            line-height: 1.65;
        }

        .site-header {
            position: sticky;
            z-index: 1020;
            top: 0;
            padding: 0.65rem 0;
            border-bottom: 1px solid #e8ecea;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 4px 18px rgba(19, 49, 59, 0.04);
            backdrop-filter: blur(16px);
        }

        .navbar-brand {
            gap: 0.7rem;
            color: var(--primary-2) !important;
            font-size: 1rem;
            line-height: 1.1;
        }

        .brand-mark {
            display: block;
            width: 42px;
            height: 42px;
            border: 0;
            border-radius: 50%;
            background: var(--primary-2);
            color: #f1bd72;
            font-family: "Playfair Display", Georgia, serif;
            font-size: 1.35rem;
            font-weight: 700;
            object-fit: cover;
        }

        .brand-copy {
            display: flex;
            flex-direction: column;
            gap: 0.22rem;
        }

        .brand-copy strong {
            font-size: 0.98rem;
            font-weight: 800;
            letter-spacing: -0.035em;
        }

        .brand-copy small {
            color: #75848a;
            font-size: 0.58rem;
            font-weight: 800;
            letter-spacing: 0.18em;
        }

        .site-header .navbar-nav {
            gap: 0.35rem !important;
        }

        .site-header .nav-link {
            padding: 0.65rem 0.75rem;
            color: #34474e;
            font-size: 0.88rem;
            font-weight: 650;
        }

        .site-header .nav-link:hover {
            color: var(--primary);
        }

        .admin-app-shell {
            display: grid;
            min-height: 100vh;
            grid-template-columns: 252px minmax(0, 1fr);
            background: #f2f3ed;
        }

        .admin-sidebar {
            position: sticky;
            top: 0;
            display: flex;
            height: 100vh;
            flex-direction: column;
            padding: 1.15rem 0.9rem 0.85rem;
            border-right: 1px solid #e1e6df;
            background: rgba(255, 255, 255, 0.96);
        }

        .admin-sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.45rem 0.55rem 1.15rem;
            color: var(--primary-2);
        }

        .admin-sidebar-brand img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--primary-2);
        }

        .admin-sidebar-brand span,
        .admin-user-copy {
            display: flex;
            min-width: 0;
            flex-direction: column;
        }

        .admin-sidebar-brand strong {
            font-size: 0.91rem;
            letter-spacing: -0.035em;
        }

        .admin-sidebar-brand small {
            margin-top: 0.15rem;
            color: #748078;
            font-size: 0.58rem;
            font-weight: 800;
            letter-spacing: 0.14em;
        }

        .admin-sidebar-nav {
            display: flex;
            min-height: 0;
            flex: 1;
            flex-direction: column;
            gap: 0.18rem;
            overflow-y: auto;
        }

        .admin-sidebar-label {
            margin: 0.85rem 0.65rem 0.25rem;
            color: #89918b;
            font-size: 0.6rem;
            font-weight: 800;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }

        .admin-sidebar-link {
            display: flex;
            min-height: 39px;
            align-items: center;
            padding: 0.5rem 0.72rem;
            border-radius: 10px;
            color: #4a5750;
            font-size: 0.83rem;
            font-weight: 650;
            transition: background-color 0.18s ease, color 0.18s ease;
        }

        .admin-sidebar-link:hover {
            background: #f1f4ef;
            color: var(--primary-2);
        }

        .admin-sidebar-link.active {
            background: var(--primary);
            box-shadow: 0 5px 12px rgba(49, 88, 73, 0.18);
            color: #fff;
        }

        .admin-sidebar-user {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.9rem 0.35rem 0.1rem;
            border-top: 1px solid #e8ece7;
        }

        .admin-user-avatar {
            display: grid;
            width: 36px;
            height: 36px;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary-2);
            font-size: 0.86rem;
            font-weight: 800;
        }

        .admin-user-copy {
            flex: 1;
        }

        .admin-user-copy strong {
            overflow: hidden;
            color: var(--primary-2);
            font-size: 0.76rem;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .admin-user-copy small {
            color: #7c8780;
            font-size: 0.67rem;
        }

        .admin-logout-button {
            padding: 0.35rem 0.55rem;
            border: 1px solid #dfe5df;
            border-radius: 8px;
            background: #fff;
            color: #54635a;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .admin-logout-button:hover {
            border-color: #cbd6cc;
            background: #f6f8f5;
        }

        .admin-content-column {
            min-width: 0;
            padding: 0.85rem clamp(0.75rem, 2vw, 1.8rem) 1.25rem;
        }

        .admin-topbar {
            position: sticky;
            z-index: 1020;
            top: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.1rem;
            padding: 0.75rem 1rem;
            border: 1px solid rgba(220, 227, 219, 0.9);
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 5px 18px rgba(29, 51, 40, 0.055);
            backdrop-filter: blur(12px);
        }

        .admin-topbar-greeting,
        .admin-topbar-actions {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .admin-topbar-greeting {
            min-width: 0;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.1rem;
        }

        .admin-topbar-greeting strong {
            overflow: hidden;
            max-width: 45vw;
            color: var(--primary-2);
            font-size: 0.92rem;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .admin-topbar-greeting small {
            color: #7b8580;
            font-size: 0.68rem;
        }

        .admin-session-status {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: #65756a;
            font-size: 0.72rem;
            font-weight: 650;
        }

        .admin-session-status span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #5b9669;
            box-shadow: 0 0 0 3px rgba(91, 150, 105, 0.12);
        }

        .admin-main {
            min-width: 0;
        }

        .admin-main > .container {
            width: 100%;
            max-width: 1500px;
        }

        .admin-page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.25rem;
            padding: 1rem 1.2rem;
            border: 1px solid #e3e8e1;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.9);
        }

        .admin-page-eyebrow {
            display: inline-block;
            margin-bottom: 0.35rem;
            color: #788477;
            font-size: 0.6rem;
            font-weight: 800;
            letter-spacing: 0.15em;
        }

        .admin-page-heading .section-title {
            font-size: clamp(1.5rem, 3vw, 2rem);
        }

        .delivery-coordinate-values {
            display: inline-block;
            padding: 0.4rem 0.55rem;
            border-radius: 6px;
            background: #f2f4f1;
            user-select: all;
        }

        .admin-footer {
            padding: 1rem 0.4rem 0;
            color: #858d87;
            font-size: 0.7rem;
        }

        .admin-metric-card {
            overflow: hidden;
            border: 1px solid #e5e9e3 !important;
            border-left: 3px solid var(--metric-accent, #075d75) !important;
            border-radius: 14px;
            transition: box-shadow 0.18s ease, transform 0.18s ease;
        }

        .admin-metric-sales {
            --metric-accent: #087b84;
        }

        .admin-metric-orders {
            --metric-accent: #426450;
        }

        .admin-metric-active {
            --metric-accent: #c28a31;
        }

        .admin-metric-monthly {
            --metric-accent: #567d9a;
        }

        .admin-metric-yape {
            --metric-accent: #8a671f;
        }

        .admin-metric-stock {
            --metric-accent: #b94e47;
        }

        .admin-metric-link {
            color: inherit;
            text-decoration: none;
        }

        .admin-metric-link:hover {
            box-shadow: 0 12px 24px rgba(29, 51, 40, 0.12) !important;
            color: inherit;
            transform: translateY(-2px);
        }

        .admin-insight-list {
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }

        .admin-recent-mobile-details {
            display: none;
        }

        .admin-insight-row {
            display: flex;
            min-height: 48px;
            align-items: center;
            justify-content: space-between;
            gap: 0.8rem;
            padding: 0.58rem 0.72rem;
            border: 1px solid #e8ece6;
            border-radius: 11px;
            background: #fff;
        }

        .admin-insight-copy {
            display: flex;
            min-width: 0;
            align-items: center;
            gap: 0.6rem;
        }

        .admin-insight-copy strong {
            overflow: hidden;
            color: #34463a;
            font-size: 0.82rem;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .admin-insight-copy small {
            display: block;
            color: #7d8780;
            font-size: 0.68rem;
        }

        .admin-rank,
        .admin-insight-value {
            flex: 0 0 auto;
            padding: 0.24rem 0.52rem;
            border-radius: 999px;
            background: #edf2eb;
            color: #48604d;
            font-size: 0.68rem;
            font-weight: 750;
        }

        .admin-insight-value {
            background: #fbf1db;
            color: #8a602c;
        }

        .admin-dashboard-hero {
            margin-bottom: 1.1rem;
            border-radius: 16px;
            background: linear-gradient(115deg, #203d34, #426450);
            padding: clamp(1.7rem, 3vw, 2.6rem) 0;
        }

        .site-header .btn {
            min-height: 42px;
            padding: 0.62rem 1rem;
            font-size: 0.87rem;
        }

        .site-header .btn-primary,
        .hero .btn-primary,
        .menu-search-panel .btn-primary {
            border-color: var(--primary);
            background: var(--primary);
            box-shadow: 0 6px 16px rgba(7, 93, 117, 0.16);
            color: #fff;
        }

        .site-header .btn-primary:hover,
        .hero .btn-primary:hover,
        .menu-search-panel .btn-primary:hover {
            border-color: #064b60;
            background: #064b60;
            color: #fff;
            transform: translateY(-1px);
        }

        .nav-cart {
            position: relative;
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            gap: 0.55rem;
            padding: 0.55rem 0.85rem;
            border: 1px solid #e2e8e7;
            border-radius: 999px;
            color: var(--primary-2);
            font-size: 0.87rem;
            font-weight: 700;
        }

        .nav-cart:hover {
            border-color: #b7c9cb;
            background: #f5f8f7;
            color: var(--primary);
        }

        .nav-cart svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.7;
        }

        .cart-count {
            display: grid;
            min-width: 19px;
            height: 19px;
            place-items: center;
            border-radius: 50%;
            background: var(--accent);
            color: #172a31;
            font-size: 0.69rem;
            font-weight: 800;
        }

        .mobile-cart {
            position: relative;
            display: none;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            border: 1px solid #e2e8e7;
            border-radius: 50%;
            color: var(--primary-2);
        }

        .mobile-cart svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.7;
        }

        .mobile-cart .cart-count {
            position: absolute;
            top: -3px;
            right: -4px;
        }

        .site-header .navbar-toggler {
            border-color: #dbe3e2;
            border-radius: 11px;
            padding: 0.45rem 0.65rem;
        }

        .hero {
            padding: clamp(1.8rem, 3.2vw, 2.8rem) 0 0.75rem;
            background: #f7f8f6;
            color: var(--dark);
        }

        .hero::after {
            display: none;
        }

        .hero-content {
            display: block;
        }

        .hero-copy {
            display: grid;
            max-width: none;
            grid-template-columns: minmax(0, 1fr) minmax(210px, 0.42fr);
            column-gap: clamp(1.5rem, 5vw, 4.5rem);
            align-items: end;
        }

        .hero-kicker {
            grid-column: 1 / -1;
            margin-bottom: 0.85rem;
            color: var(--primary);
            font-size: 0.68rem;
            letter-spacing: 0.16em;
        }

        .hero-kicker::before {
            width: 22px;
        }

        .hero h1 {
            max-width: 800px;
            grid-column: 1;
            margin: 0;
            color: var(--primary-2);
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(3rem, 6.1vw, 5.4rem);
            font-weight: 600;
            letter-spacing: -0.055em;
            line-height: 0.99;
        }

        .hero h1 em {
            color: var(--primary);
            font-weight: 500;
        }

        .hero p {
            max-width: 610px;
            grid-column: 1;
            margin: 1.1rem 0 0;
            color: #5b6b70;
            font-size: 1rem;
            line-height: 1.7;
        }

        .hero-actions {
            grid-column: 2;
            grid-row: 2 / span 2;
            align-self: end;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.9rem;
            padding-bottom: 0.15rem;
        }

        .hero .btn-primary {
            display: inline-flex;
            min-height: 48px;
            align-items: center;
            gap: 0.65rem;
            border-radius: 999px;
            padding: 0.78rem 1.25rem;
            font-size: 0.9rem;
        }

        .hero-location-link {
            color: #53676d;
            font-size: 0.87rem;
            font-weight: 700;
        }

        .hero-location-link:hover {
            color: var(--primary);
        }

        .hero-visual {
            min-height: 0;
            height: clamp(280px, 29vw, 380px);
            margin-top: clamp(1.4rem, 2.5vw, 2rem);
            border: 0;
            border-radius: 20px;
            background: #d8e0de;
            box-shadow: 0 20px 55px rgba(18, 49, 59, 0.15);
        }

        .hero-visual img {
            z-index: 0;
            object-position: center 54%;
        }

        .hero-visual::after {
            z-index: 1;
            inset: 30% 0 0;
            background: linear-gradient(180deg, transparent 0%, rgba(12, 31, 37, 0.76) 100%);
        }

        .hero-dish-caption {
            z-index: 2;
            right: clamp(1.15rem, 3vw, 2.2rem);
            bottom: clamp(1.15rem, 3vw, 2rem);
            left: clamp(1.15rem, 3vw, 2.2rem);
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 1rem;
        }

        .hero-dish-caption small {
            color: #f2c887;
            font-size: 0.64rem;
            letter-spacing: 0.16em;
        }

        .hero-dish-caption strong {
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(1.45rem, 3vw, 2rem);
        }

        .hero-dish-link {
            display: inline-flex;
            min-width: 48px;
            min-height: 48px;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            padding: 0.7rem 0.95rem;
            border: 1px solid rgba(255, 255, 255, 0.55);
            border-radius: 999px;
            color: #fff;
            font-weight: 750;
        }

        .hero-dish-link:hover {
            background: #fff;
            color: var(--primary-2);
        }

        .hero-visual-index {
            position: absolute;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            top: 1.25rem;
            left: 1.35rem;
            padding: 0.45rem 0.65rem;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 999px;
            background: rgba(18, 49, 59, 0.48);
            color: #fff;
            font-size: 0.64rem;
            font-weight: 800;
            letter-spacing: 0.16em;
        }

        .hero-visual-index img {
            position: relative;
            z-index: 2;
            display: block;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            flex: 0 0 22px;
            object-fit: cover;
        }

        .hero-visual-index span {
            color: rgba(255, 255, 255, 0.56);
        }

        .container.py-5 {
            padding-top: clamp(1rem, 2vw, 1.8rem) !important;
            padding-bottom: clamp(3rem, 5vw, 4.5rem) !important;
        }

        .shopper-page-heading {
            max-width: 720px;
            margin: 0 0 1.75rem;
        }

        .shopper-page-eyebrow {
            display: block;
            margin-bottom: 0.55rem;
            color: var(--accent);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.14em;
        }

        .shopper-page-heading h1 {
            margin: 0;
            color: var(--primary-2);
            font-family: var(--font-display);
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            letter-spacing: -0.045em;
        }

        .shopper-page-heading p {
            margin: 0.55rem 0 0;
            color: #647276;
        }

        .checkout-section-title {
            padding-bottom: 0.7rem;
            border-bottom: 1px solid #e8ecea;
            color: var(--primary-2);
        }

        .delivery-location-help {
            padding: 1rem;
            border: 1px solid #dfe9e5;
            border-radius: 14px;
            background: #f7faf8;
        }

        .delivery-manual-location {
            padding: 0.9rem 1rem;
            border: 1px solid #e7ecea;
            border-radius: 12px;
            background: #fff;
        }

        .delivery-manual-location summary {
            color: var(--primary-2);
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 700;
        }

        .checkout-privacy-note {
            padding: 0.9rem 1rem;
            border: 1px solid #dfe8df;
            border-radius: 12px;
            background: #f7faf6;
            color: #516056;
            font-size: 0.82rem;
        }

        .checkout-privacy-note strong {
            display: block;
            margin-bottom: 0.25rem;
            color: var(--primary-2);
        }

        .empty-cart-panel {
            padding: clamp(2rem, 6vw, 4rem) 1.25rem;
            border: 1px solid #e7ece9;
            border-radius: 20px;
            background: linear-gradient(145deg, #fff 20%, #f7f8f4);
            text-align: center;
        }

        .empty-cart-mark {
            display: grid;
            width: 52px;
            height: 52px;
            margin: 0 auto 1rem;
            place-items: center;
            border-radius: 50%;
            background: #e7eee9;
            color: var(--primary-2);
            font-size: 1.8rem;
        }

        .empty-cart-panel h2 {
            color: var(--primary-2);
            font-family: var(--font-display);
            font-size: clamp(1.45rem, 3vw, 2rem);
        }

        .empty-cart-panel p {
            margin: 0 0 1.25rem;
            color: #647276;
        }

        .menu-intro-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 0.8rem 1.5rem;
            margin: 0 0 clamp(2.2rem, 4vw, 3.4rem);
            padding: 0.82rem 0;
            border-top: 1px solid #e3e8e6;
            border-bottom: 1px solid #e3e8e6;
            color: #51646a;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .menu-intro-row span {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
        }

        .menu-intro-row i {
            color: var(--accent);
            font-size: 0.95rem;
            font-style: normal;
        }

        .menu-intro-row a {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            color: var(--primary-2);
            font-weight: 700;
        }

        .menu-intro-row a:hover {
            color: var(--accent);
        }

        .location-hero {
            padding: clamp(2.5rem, 6vw, 5rem) 0;
            background: linear-gradient(125deg, #f8f6f0, #eaf0eb);
        }

        .location-hero h1 {
            max-width: 760px;
            margin: 0.7rem 0 0;
            color: var(--primary-2);
            font-family: var(--font-display);
            font-size: clamp(2.6rem, 6vw, 5rem);
            font-weight: 700;
            letter-spacing: -0.055em;
            line-height: 1;
        }

        .location-hero h1 em {
            color: #387180;
            font-weight: 600;
        }

        .location-hero p {
            max-width: 570px;
            margin: 1rem 0 0;
            color: #627276;
        }

        .location-info-card,
        .location-map-card,
        .location-map-empty {
            overflow: hidden;
            border: 1px solid #e6ebe7;
            border-radius: 20px;
            background: #fffefa;
            box-shadow: 0 16px 40px rgba(32, 61, 52, 0.06);
        }

        .location-info-card {
            padding: clamp(1.3rem, 3vw, 2rem);
        }

        .location-info-section + .location-info-section {
            margin-top: 1.6rem;
            padding-top: 1.6rem;
            border-top: 1px solid #e8ece8;
        }

        .location-eyebrow {
            display: block;
            margin-bottom: 0.45rem;
            color: var(--accent);
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.13em;
        }

        .location-info-section h2,
        .location-map-heading h2,
        .location-map-empty h2 {
            margin: 0 0 0.65rem;
            color: var(--primary-2);
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 700;
        }

        .location-info-section address {
            margin: 0 0 1rem;
            color: #4c5d5e;
            font-size: 1.02rem;
            font-style: normal;
        }

        .location-unconfigured,
        .location-info-section p,
        .location-map-empty p {
            color: #68777b;
        }

        .location-hours {
            margin: 0;
        }

        .location-hours > div {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.45rem 0;
            border-bottom: 1px solid #edf0ed;
            font-size: 0.9rem;
        }

        .location-hours > div:last-child {
            border-bottom: 0;
        }

        .location-hours dt {
            color: #596a6d;
            font-weight: 500;
        }

        .location-hours dd {
            margin: 0;
            color: var(--primary-2);
            font-weight: 700;
            text-align: right;
        }

        .location-order-info p {
            margin-bottom: 1rem;
        }

        .location-whatsapp-link {
            display: block;
            margin-top: 0.85rem;
            color: var(--primary-2);
            font-size: 0.9rem;
            font-weight: 700;
        }

        .location-map-card {
            display: flex;
            flex-direction: column;
            padding: clamp(1.2rem, 2.5vw, 1.7rem);
        }

        .location-map-card iframe {
            flex: 1;
            min-height: 420px;
            border: 0;
            border-radius: 14px;
            background: #eef1ed;
        }

        .location-map-empty {
            display: flex;
            min-height: 420px;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            padding: clamp(2rem, 6vw, 4rem);
            background: radial-gradient(circle at 85% 20%, #edf2eb, #fffefa 56%);
        }

        .location-map-mark {
            display: grid;
            width: 52px;
            height: 52px;
            margin-bottom: 1.5rem;
            place-items: center;
            border-radius: 50%;
            background: #e7eee9;
            color: var(--primary-2);
            font-size: 2rem;
        }

        .location-map-empty p {
            max-width: 420px;
            margin-bottom: 1.2rem;
        }

        .menu-heading {
            margin-bottom: 1.7rem !important;
            scroll-margin-top: 105px;
        }

        .menu-eyebrow,
        #nuestro-menu > div > span {
            display: inline-block;
            margin-bottom: 0.55rem;
            color: var(--primary) !important;
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.16em;
        }

        .section-title {
            margin-bottom: 0.35rem;
            color: var(--primary-2);
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(2rem, 3.5vw, 2.8rem);
            font-weight: 600;
            letter-spacing: -0.04em;
        }

        .category-links .btn {
            padding: 0.55rem 0.9rem;
            border-color: #dce5e3;
            border-radius: 999px;
            background: #fff;
            color: #435b62;
            font-size: 0.76rem;
            font-weight: 700;
        }

        .category-links .btn:hover {
            border-color: var(--primary);
            background: var(--primary);
            color: #fff;
        }

        .menu-search-panel {
            margin-bottom: clamp(2.5rem, 5vw, 4rem) !important;
            border: 1px solid #e3e9e7;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 10px 32px rgba(18, 49, 59, 0.045);
        }

        .menu-search-panel .form-control,
        .menu-search-panel .form-select {
            min-height: 48px;
            background-color: #fbfcfb;
        }

        .menu-search-panel .btn {
            min-height: 48px;
            border-radius: 11px;
            font-size: 0.86rem;
        }

        .category-count {
            color: #7b898d;
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.14em;
        }

        .card-plato {
            border: 1px solid #e8ecea;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(18, 49, 59, 0.055);
        }

        .card-plato:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 34px rgba(18, 49, 59, 0.12);
        }

        .card-plato-image {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: #e8eeeb;
        }

        .card-plato-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform 0.45s ease;
        }

        .card-plato:hover .card-plato-image img {
            transform: scale(1.035);
        }

        .card-plato-image-label {
            position: absolute;
            bottom: 0.75rem;
            left: 0.75rem;
            padding: 0.35rem 0.55rem;
            border-radius: 999px;
            background: rgba(18, 49, 59, 0.84);
            color: #fff;
            font-size: 0.62rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .card-plato .card-body {
            padding: 1.25rem;
        }

        .dish-card-title-row {
            min-height: 2rem;
            margin-bottom: 0.55rem;
        }

        .card-plato .card-title {
            color: var(--primary-2);
            font-size: 1.08rem;
            font-weight: 750;
            line-height: 1.3;
        }

        .card-plato .badge {
            background: #edf3f2 !important;
            color: #32616c !important;
        }

        .card-plato .card-text {
            color: #68777b !important;
            font-size: 0.87rem;
        }

        .dish-stock {
            margin-top: -0.55rem;
            color: #53766b;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .dish-order-form {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            margin-top: auto;
        }

        .dish-options {
            padding: 0.65rem 0.8rem;
            border: 1px solid #e7ece9;
            border-radius: 10px;
            background: #f8faf9;
        }

        .dish-options summary {
            color: #425f65;
            cursor: pointer;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .dish-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            padding-top: 0.8rem;
            border-top: 1px solid #edf0ef;
        }

        .card-plato .btn {
            min-height: 40px;
            border-radius: 999px;
            padding: 0.5rem 0.9rem;
            font-size: 0.78rem;
            white-space: nowrap;
        }

        .precio {
            color: var(--primary-2);
            font-size: 1.28rem;
            font-weight: 800;
        }

        .container.py-5 > section[id^="categoria-"] {
            scroll-margin-top: 100px;
        }

        .summary-box {
            border-color: #e4e9e7;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 12px 35px rgba(18, 49, 59, 0.055);
        }

        .btn {
            border-radius: 999px;
            font-weight: 700;
            transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
        }

        .btn-primary {
            border-color: var(--primary);
            background: var(--primary);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            border-color: #064b60;
            background: #064b60;
        }

        .btn-outline-primary {
            border-color: #aac3c7;
            color: var(--primary);
        }

        .btn-outline-primary:hover {
            border-color: var(--primary);
            background: var(--primary);
        }

        .form-control,
        .form-select {
            min-height: 46px;
            border-color: #dce4e2;
            border-radius: 11px;
            color: var(--dark);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6e9da6;
            box-shadow: 0 0 0 0.2rem rgba(7, 93, 117, 0.12);
        }

        .table {
            --bs-table-bg: #fff;
            color: var(--dark);
        }

        .table thead th {
            background: #eef3f2;
            color: var(--primary-2);
            font-size: 0.78rem;
        }

        footer {
            margin-top: 0;
            padding: 3rem 0 1.25rem;
            background: #12313b;
            color: rgba(255, 255, 255, 0.76);
            font-size: 0.88rem;
        }

        .footer-main {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 2rem;
            padding-bottom: 2rem;
        }

        .footer-brand {
            color: #fff;
            font-family: "Playfair Display", Georgia, serif;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .footer-tagline {
            max-width: 330px;
            margin: 0.45rem 0 0;
            color: rgba(255, 255, 255, 0.63);
            font-size: 0.82rem;
        }

        .footer-contact-data {
            display: grid;
            gap: 0.35rem;
            max-width: 360px;
            margin-top: 0.9rem;
            color: rgba(255, 255, 255, 0.72);
            font-size: 0.78rem;
        }

        .footer-contact-data strong {
            color: #fff;
            font-weight: 650;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem 1.4rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.86);
            font-size: 0.82rem;
            font-weight: 650;
        }

        .footer-links a:hover {
            color: #f1bd72;
        }

        .footer-bottom {
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            color: rgba(255, 255, 255, 0.57);
            font-size: 0.73rem;
        }

        .whatsapp-chat {
            min-height: 48px;
            padding: 0.62rem 0.9rem;
            box-shadow: 0 8px 22px rgba(18, 49, 59, 0.2);
            font-size: 0.82rem;
        }

        @media (min-width: 1400px) {
            .container {
                max-width: 1280px;
            }
        }

        @media (max-width: 991.98px) {
            .admin-app-shell {
                display: block;
            }

            .admin-sidebar {
                position: static;
                height: auto;
                padding: 0.55rem 0.8rem;
                border-right: 0;
                border-bottom: 1px solid #e1e6df;
            }

            .admin-sidebar-brand,
            .admin-sidebar-user {
                display: none;
            }

            .admin-sidebar-nav {
                flex-direction: row;
                gap: 0.35rem;
                overflow-x: auto;
                scrollbar-width: thin;
            }

            .admin-sidebar-label {
                display: none;
            }

            .admin-sidebar-link {
                min-height: 36px;
                flex: 0 0 auto;
                padding: 0.45rem 0.68rem;
                white-space: nowrap;
            }

            .admin-content-column {
                padding: 0.75rem;
            }

            .admin-topbar {
                top: 0.4rem;
            }

            .mobile-cart {
                display: inline-flex;
            }

            .site-header .navbar-toggler {
                margin-left: 0.6rem;
            }

            .site-header .navbar-collapse .nav-cart {
                display: none;
            }

            .site-header .navbar-collapse {
                padding-top: 0.8rem;
            }

            .site-header .navbar-nav {
                align-items: stretch !important;
                gap: 0.25rem !important;
            }

            .site-header .nav-item,
            .site-header .nav-item form,
            .site-header .nav-item .btn,
            .site-header .nav-cart {
                width: 100%;
            }

            .site-header .nav-link {
                padding: 0.7rem 0.35rem;
            }

            .site-header .nav-cart {
                justify-content: center;
            }
        }

        @media (max-width: 767.98px) {
            .admin-topbar {
                margin-bottom: 0.75rem;
                padding: 0.6rem 0.75rem;
            }

            .admin-session-status {
                display: none;
            }

            .admin-dashboard-hero {
                padding: 1.35rem 0;
            }

            .hero {
                padding-top: 1.55rem;
            }

            .hero-copy {
                grid-template-columns: 1fr;
                row-gap: 0;
            }

            .hero-kicker,
            .hero h1,
            .hero p,
            .hero-actions {
                grid-column: 1;
                grid-row: auto;
            }

            .hero h1 {
                max-width: 650px;
                font-size: clamp(2.65rem, 11vw, 4.1rem);
                line-height: 1.03;
            }

            .hero p {
                margin-top: 0.9rem;
                font-size: 0.94rem;
            }

            .hero-actions {
                flex-direction: row;
                flex-wrap: wrap;
                align-items: center;
                margin-top: 1.25rem;
            }

            .hero-visual {
                height: clamp(210px, 52vw, 280px);
                margin-top: 1.25rem;
                border-radius: 15px;
            }

            .menu-intro-row {
                justify-content: flex-start;
                gap: 0.65rem 1.1rem;
                margin-bottom: 2.15rem;
                font-size: 0.73rem;
            }

            .menu-heading {
                align-items: flex-start !important;
            }

            .category-links {
                width: 100%;
            }

            .menu-search-panel .row {
                display: grid;
                grid-template-columns: minmax(0, 1fr) auto;
                gap: 0.7rem;
                margin: 0;
            }

            .menu-search-panel .row > [class*="col-"] {
                width: auto;
                padding: 0;
            }

            .menu-search-panel .row > .col-md-6 {
                grid-column: 1 / -1;
            }

            .menu-search-panel .row > .col-md-4 {
                grid-column: 1;
            }

            .menu-search-panel .row > .col-md-2 {
                grid-column: 2;
                align-self: end;
            }

            .menu-search-panel .form-label {
                margin-bottom: 0.35rem;
                font-size: 0.78rem;
            }

            .menu-search-panel .card-body {
                padding: 1rem !important;
            }

            .card-plato-image {
                aspect-ratio: 16 / 9;
            }

            .footer-main {
                flex-direction: column;
                gap: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .site-assistant {
                right: 0.75rem;
                bottom: calc(0.75rem + env(safe-area-inset-bottom));
            }

            .assistant-toggle {
                width: 52px;
                min-height: 52px;
                justify-content: center;
                padding: 0;
            }

            .assistant-toggle span:last-child {
                display: none;
            }

            .assistant-panel {
                width: calc(100vw - 1.5rem);
                max-height: calc(100vh - 6rem);
            }

            .hero-actions {
                align-items: flex-start;
                flex-direction: column;
            }

            .hero-dish-caption {
                align-items: flex-start;
                flex-direction: column;
                gap: 0.7rem;
            }

            .hero-dish-link {
                min-height: 40px;
                padding: 0.45rem 0.8rem;
                font-size: 0.82rem;
            }

            .whatsapp-chat {
                position: static;
                width: fit-content;
                height: auto;
                min-height: 44px;
                margin: 0.4rem 0 0;
                justify-content: center;
                padding: 0.6rem 0.9rem;
            }

            .whatsapp-chat-label {
                display: inline;
            }
        }

        @media (min-width: 768px) {
            .hero-content {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr);
                align-items: center;
                gap: clamp(2rem, 4vw, 3.8rem);
            }

            .hero-copy {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
            }

            .hero-kicker {
                margin-bottom: 1.1rem;
            }

            .hero h1 {
                max-width: 14ch;
                font-size: clamp(2.8rem, 4vw, 4rem);
                line-height: 1.04;
            }

            .hero p {
                max-width: 33rem;
                margin-top: 1rem;
            }

            .hero-actions {
                display: flex;
                flex-direction: row;
                flex-wrap: wrap;
                align-items: center;
                gap: 0.9rem 1.15rem;
                margin-top: 1.45rem;
                padding-bottom: 0;
            }

            .hero-visual {
                grid-column: 2;
                grid-row: 1;
                height: clamp(300px, 31vw, 400px);
                margin-top: 0;
                border-radius: 24px;
            }
        }

        .admin-dashboard-hero {
            padding: clamp(1.25rem, 2.5vw, 2rem) 0;
            background: linear-gradient(115deg, #203d34, #426450);
            color: #fff;
        }

        .admin-dashboard-hero h1 {
            max-width: 760px;
            margin-bottom: 0.55rem;
            color: #fff;
            font-family: inherit;
            font-size: clamp(1.7rem, 2.6vw, 2.35rem);
            font-weight: 750;
            letter-spacing: -0.035em;
            line-height: 1.15;
        }

        .admin-dashboard-hero p {
            color: rgba(255, 255, 255, 0.84);
        }

        .admin-dashboard-hero #ordersPollingStatus {
            color: rgba(255, 255, 255, 0.74) !important;
        }

        .admin-dashboard-hero #toggleOrderSound {
            border-color: rgba(255, 255, 255, 0.72);
            color: #fff;
        }

        @media (max-width: 767.98px) {
            .admin-page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .admin-page-heading > .btn {
                white-space: nowrap;
            }
        }

        .admin-page-body {
            background:
                radial-gradient(ellipse at 12% 0%, rgba(226, 202, 168, 0.34), transparent 38%),
                linear-gradient(135deg, #f3efe6, #faf8f2 58%, #e8e2d6) fixed !important;
        }

        .admin-app-shell {
            --admin-ink: #203d34;
            --admin-green: #315849;
            --admin-copper: #b96f43;
            --admin-muted: #7b827a;
            width: min(97vw, 1440px);
            min-height: calc(100vh - 1.5rem);
            grid-template-columns: 224px minmax(0, 1fr);
            gap: 0.85rem;
            margin: 0.75rem auto;
            padding: 0.6rem;
            border: 1px solid rgba(255, 255, 255, 0.86);
            border-radius: 22px;
            background: rgba(235, 230, 219, 0.72);
            box-shadow: 0 22px 60px rgba(52, 48, 37, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }

        .admin-sidebar {
            top: 0.75rem;
            align-self: start;
            height: calc(100vh - 1.5rem);
            padding: 0.95rem 0.75rem 0.7rem;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 16px;
            background: linear-gradient(165deg, #24483a, #18372e 64%, #142f27);
            box-shadow: 0 8px 24px rgba(34, 52, 42, 0.18);
        }

        .admin-sidebar-brand {
            margin-bottom: 0.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            color: #fffaf0;
        }

        .admin-sidebar-brand img {
            width: 36px;
            height: 36px;
            border: 2px solid rgba(255, 255, 255, 0.28);
        }

        .admin-sidebar-brand strong {
            font-size: 0.79rem;
            letter-spacing: -0.04em;
            white-space: nowrap;
        }

        .admin-sidebar-brand small,
        .admin-sidebar-label {
            color: #d3a875;
        }

        .admin-sidebar-link {
            border-radius: 9px;
            color: #d4dfd8;
        }

        .admin-sidebar-link:hover {
            background: rgba(255, 255, 255, 0.09);
            color: #fffaf0;
        }

        .admin-sidebar-link.active {
            border-left: 3px solid #dfa86e;
            background: rgba(255, 255, 255, 0.13);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.06);
            color: #fff;
        }

        .admin-sidebar-user {
            border-color: rgba(255, 255, 255, 0.16);
        }

        .admin-user-avatar {
            background: #dfaa70;
            color: #263d32;
        }

        .admin-user-copy strong {
            color: #fffaf0;
        }

        .admin-user-copy small {
            color: #c4d0c8;
        }

        .admin-logout-button {
            border-color: rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.08);
            color: #f2eade;
        }

        .admin-logout-button:hover {
            border-color: rgba(255, 255, 255, 0.42);
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
        }

        .admin-content-column {
            padding: 0.2rem clamp(0.35rem, 0.9vw, 0.8rem) 0.8rem;
        }

        .admin-topbar {
            border-color: rgba(255, 255, 255, 0.92);
            background: rgba(255, 253, 248, 0.92);
            box-shadow: 0 6px 20px rgba(57, 48, 34, 0.07);
        }

        .admin-topbar-greeting strong,
        .admin-page-heading .section-title {
            color: var(--admin-ink);
        }

        .admin-topbar-greeting small,
        .admin-session-status {
            color: var(--admin-muted);
        }

        .admin-topbar-search {
            width: clamp(210px, 24vw, 330px);
        }

        .admin-topbar-search input {
            width: 100%;
            min-height: 38px;
            padding: 0.55rem 0.85rem;
            border: 1px solid #e4ddd0;
            border-radius: 10px;
            outline: 0;
            background: #fffefa;
            color: #3e5145;
            font-size: 0.78rem;
            box-shadow: 0 3px 12px rgba(61, 52, 37, 0.04);
        }

        .admin-topbar-search input:focus {
            border-color: #b96f43;
            box-shadow: 0 0 0 0.16rem rgba(185, 111, 67, 0.18);
        }

        .admin-app-shell a:focus-visible,
        .admin-app-shell button:focus-visible,
        .admin-app-shell input:focus-visible,
        .admin-app-shell select:focus-visible,
        .admin-app-shell [tabindex]:focus-visible {
            outline: 3px solid #c27b4b !important;
            outline-offset: 3px;
        }

        .admin-skip-link {
            position: fixed;
            z-index: 9999;
            top: 0.5rem;
            left: 0.5rem;
            padding: 0.65rem 0.85rem;
            border-radius: 8px;
            background: #fff;
            color: #203d34;
            font-weight: 800;
            transform: translateY(-150%);
            box-shadow: 0 5px 18px rgba(32, 61, 52, 0.2);
        }

        .admin-skip-link:focus {
            transform: translateY(0);
        }

        .admin-page-heading {
            border-color: rgba(255, 255, 255, 0.94);
            border-radius: 15px;
            background: linear-gradient(120deg, rgba(255, 253, 248, 0.96), rgba(246, 239, 226, 0.92));
            box-shadow: 0 5px 18px rgba(57, 48, 34, 0.06);
        }

        .admin-page-eyebrow {
            color: #a96843;
        }

        .admin-app-shell .section-title {
            color: var(--admin-ink);
            font-family: "DM Sans", "Segoe UI", sans-serif;
            font-weight: 750;
            letter-spacing: -0.035em;
        }

        .admin-dashboard-hero {
            min-height: 0;
            padding: 1.15rem 0;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 17px;
            background:
                radial-gradient(ellipse at 88% 0%, rgba(221, 167, 107, 0.22), transparent 37%),
                linear-gradient(115deg, #1d3c31, #315849 68%, #3b604b);
            box-shadow: 0 10px 24px rgba(32, 61, 52, 0.14);
            color: #fffaf0;
        }

        .admin-dashboard-eyebrow {
            display: block;
            margin-bottom: 0.18rem;
            color: #e3b77f;
            font-size: 0.58rem;
            font-weight: 850;
            letter-spacing: 0.14em;
        }

        .admin-dashboard-hero h1 {
            margin-bottom: 0.25rem;
            color: #fffaf0;
            font-size: clamp(1.45rem, 2.2vw, 2rem);
        }

        .admin-dashboard-hero p,
        .admin-dashboard-hero #ordersPollingStatus {
            color: rgba(255, 250, 240, 0.76) !important;
        }

        .admin-dashboard-heading-actions {
            margin-top: 0.15rem;
        }

        .admin-refresh-button {
            min-height: 36px;
            padding: 0.48rem 0.75rem;
            border: 0;
            border-radius: 9px;
            background: #c27b4b;
            box-shadow: 0 5px 12px rgba(12, 31, 24, 0.22);
            font-size: 0.75rem;
        }

        .admin-dashboard-hero > .container > .badge {
            border: 1px solid rgba(227, 183, 127, 0.44);
            background: rgba(255, 255, 255, 0.12) !important;
            color: #fff3dc !important;
        }

        .admin-dashboard-hero #toggleOrderSound {
            border-color: rgba(255, 255, 255, 0.36);
            background: rgba(255, 255, 255, 0.1);
            color: #fffaf0;
        }

        .admin-app-shell .card {
            border: 1px solid rgba(255, 255, 255, 0.94) !important;
            border-radius: 15px !important;
            background: rgba(255, 253, 248, 0.92);
            box-shadow: 0 6px 18px rgba(57, 48, 34, 0.06) !important;
        }

        .admin-app-shell .admin-metric-card {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.96) !important;
            border-radius: 16px !important;
            background: linear-gradient(145deg, #fffefa, #f4efe5);
            box-shadow: 0 7px 19px rgba(57, 48, 34, 0.07) !important;
        }

        .admin-metric-card::after {
            position: absolute;
            right: 0.9rem;
            bottom: 0.7rem;
            left: 0.9rem;
            height: 4px;
            border-radius: 99px;
            background: var(--metric-accent, #b96f43);
            content: "";
            opacity: 0.82;
        }

        .admin-metric-sales {
            background: linear-gradient(145deg, #3e6855, #203d34) !important;
            color: #fff;
        }

        .admin-metric-sales .text-primary,
        .admin-metric-sales .text-muted {
            color: #fff !important;
        }

        .admin-metric-sales .text-muted {
            opacity: 1;
        }

        .admin-metric-sales::after {
            background: #dfaa70;
        }

        .admin-metric-orders {
            --metric-accent: #52745c;
        }

        .admin-metric-active {
            --metric-accent: #d29a55;
        }

        .admin-metric-monthly {
            --metric-accent: #708d7a;
        }

        .admin-metric-yape {
            --metric-accent: #b96f43;
        }

        .admin-metric-stock {
            --metric-accent: #b8584e;
        }

        .admin-app-shell .text-warning,
        .admin-app-shell .btn-outline-warning {
            color: #765000 !important;
        }

        .admin-app-shell .btn-outline-warning {
            border-color: #b18432;
        }

        .admin-metric-card .card-body {
            padding-bottom: 1.4rem !important;
        }

        .admin-notice-center {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.55rem;
        }

        .admin-notice-center a {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            min-height: 48px;
            padding: 0.55rem 0.75rem;
            border: 1px solid #e7dfd1;
            border-radius: 11px;
            background: rgba(255, 253, 248, 0.9);
            color: #4a594d;
        }

        .admin-notice-center a strong {
            display: grid;
            min-width: 30px;
            height: 30px;
            place-items: center;
            border-radius: 8px;
            background: #e9eee6;
            color: #315849;
        }

        .admin-notice-center a.is-warning strong {
            background: #fff2d2;
            color: #765000;
        }

        .admin-notice-center a.is-danger strong {
            background: #fbe2df;
            color: #9a3f38;
        }

        .admin-insight-row {
            border-color: rgba(255, 255, 255, 0.96);
            background: rgba(255, 253, 248, 0.92);
            box-shadow: 0 2px 8px rgba(57, 48, 34, 0.04);
        }

        .admin-insight-copy strong {
            color: #2e4436;
        }

        .admin-rank {
            background: #e9eee6;
            color: #3f624a;
        }

        .admin-app-shell .form-control,
        .admin-app-shell .form-select {
            border-color: #e2dbce;
            border-radius: 10px;
            background-color: rgba(255, 254, 250, 0.94);
            color: #34483a;
        }

        .admin-app-shell .form-control:focus,
        .admin-app-shell .form-select:focus {
            border-color: #b96f43;
            box-shadow: 0 0 0 0.2rem rgba(185, 111, 67, 0.15);
        }

        .admin-app-shell .table {
            --bs-table-border-color: #e9e2d6;
            --bs-table-color: #4b5a4f;
        }

        .admin-app-shell .table thead th {
            background: #f1ecdf;
            color: #354b3c;
            font-size: 0.76rem;
            font-weight: 750;
        }

        .admin-app-shell .table tbody tr:hover {
            --bs-table-bg: #faf6ed;
        }

        .admin-app-shell .btn-primary {
            --bs-btn-bg: #315849;
            --bs-btn-border-color: #315849;
            --bs-btn-hover-bg: #203d34;
            --bs-btn-hover-border-color: #203d34;
            --bs-btn-active-bg: #203d34;
            --bs-btn-active-border-color: #203d34;
            --bs-btn-focus-shadow-rgb: 49, 88, 73;
        }

        .admin-app-shell .btn-outline-primary {
            --bs-btn-color: #315849;
            --bs-btn-border-color: #9aab9c;
            --bs-btn-hover-bg: #315849;
            --bs-btn-hover-border-color: #315849;
            --bs-btn-active-bg: #203d34;
            --bs-btn-active-border-color: #203d34;
            --bs-btn-focus-shadow-rgb: 49, 88, 73;
        }

        .admin-app-shell nav[role="navigation"] {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            color: #7b827a;
            font-size: 0.8rem;
        }

        .admin-app-shell nav[role="navigation"] > div:first-child {
            display: none;
        }

        .admin-app-shell nav[role="navigation"] > div:nth-child(2) {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .admin-app-shell nav[role="navigation"] p {
            margin: 0;
        }

        .admin-app-shell nav[role="navigation"] [class*="inline-flex"] {
            display: inline-flex;
            align-items: center;
            gap: 0.2rem;
        }

        .admin-app-shell nav[role="navigation"] a,
        .admin-app-shell nav[role="navigation"] [aria-disabled="true"] > span,
        .admin-app-shell nav[role="navigation"] [aria-current="page"] > span {
            display: inline-flex;
            min-width: 38px;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            padding: 0.4rem 0.62rem;
            border: 1px solid #e2dbce;
            border-radius: 8px;
            background: #fffefa;
            color: #315849;
            text-decoration: none;
        }

        .admin-app-shell nav[role="navigation"] [aria-current="page"] > span {
            border-color: #315849;
            background: #315849;
            color: #fff;
        }

        .admin-app-shell nav[role="navigation"] [aria-disabled="true"] > span {
            color: #9ca39b;
        }

        .admin-app-shell nav[role="navigation"] a:hover {
            border-color: #9aab9c;
            background: #f1f4ef;
        }

        .admin-app-shell nav[role="navigation"] svg {
            display: block;
            width: 1rem !important;
            max-width: 1rem;
            height: 1rem !important;
        }

        .admin-app-shell nav[role="navigation"] a:focus-visible {
            outline: 3px solid #c27b4b;
            outline-offset: 2px;
        }

        @media (min-width: 1400px) {
            .admin-metrics {
                display: grid;
                grid-template-columns: repeat(6, minmax(0, 1fr));
                gap: 0.65rem;
                margin: 0;
            }

            .admin-metrics > [class*="col-"] {
                width: auto;
                padding: 0;
            }

            .admin-metric-card {
                min-height: 118px;
            }

            .admin-metric-card .card-body {
                padding: 0.75rem !important;
            }

            .admin-metric-card .text-muted.small {
                padding-right: 1.7rem;
                font-size: 0.68rem !important;
            }
        }

        @media (max-width: 991.98px) {
            .admin-app-shell {
                width: 100%;
                min-height: 100vh;
                margin: 0;
                padding: 0;
                border: 0;
                border-radius: 0;
                background: transparent;
                box-shadow: none;
            }

            .admin-topbar-search {
                display: none;
            }

            .admin-sidebar {
                top: auto;
                height: auto;
                padding: 0.55rem 0.8rem;
                border: 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.16);
                border-radius: 0;
                background: #1d3c31;
                box-shadow: 0 3px 12px rgba(34, 52, 42, 0.12);
            }

            .admin-content-column {
                padding: 0.75rem;
            }
        }

        @media (max-width: 575.98px) {
            .admin-notice-center {
                grid-template-columns: 1fr;
            }

            .admin-app-shell nav[role="navigation"] > div:first-child {
                display: flex;
                width: 100%;
                justify-content: space-between;
                gap: 0.75rem;
            }

            .admin-app-shell nav[role="navigation"] > div:nth-child(2) {
                display: none;
            }

            .admin-recent-mobile-details {
                display: block;
                max-width: 130px;
                margin-top: 0.15rem;
                color: #6a7b91;
                font-size: 0.62rem;
                font-weight: 600;
                line-height: 1.25;
            }

            .admin-metric-card .fs-4 {
                font-size: 1.18rem !important;
                overflow-wrap: anywhere;
            }

            .admin-metric-card .card-body {
                min-width: 0;
                padding: 0.75rem !important;
            }

            .admin-recent-orders > .d-flex {
                align-items: flex-start !important;
            }

            .admin-recent-orders > .d-flex > a {
                width: 100%;
            }

            .admin-app-shell .table-responsive table {
                min-width: 0;
            }

            .admin-recent-client,
            .admin-recent-date {
                display: none;
            }

            .admin-app-shell .table th,
            .admin-app-shell .table td {
                padding: 0.62rem 0.45rem;
                font-size: 0.72rem;
            }

            .admin-app-shell .table td:last-child,
            .admin-app-shell .table th:last-child {
                width: 76px;
                text-align: center;
            }

            .admin-app-shell .table td:last-child .btn {
                width: 100%;
                min-height: 34px;
                padding: 0.38rem 0.25rem;
                font-size: 0.68rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body @if (request()->routeIs('admin.*') || request()->routeIs('platos.*')) class="admin-page-body" @endif>
    @if (request()->routeIs('admin.*') || request()->routeIs('platos.*'))
        <a class="admin-skip-link" href="#contenido-principal">Ir al contenido principal</a>
    @endif
    @php
        $isAdminNavigation = request()->routeIs('admin.*') || request()->routeIs('platos.*');
        $isAdministrator = auth()->check() && (auth()->user()->is_admin || auth()->user()->role === 'admin');
        $isKitchenAccount = auth()->check() && auth()->user()->role === 'cocina';
    @endphp
    @unless ($isAdminNavigation)
    <nav class="site-header navbar navbar-expand-lg">
        <div class="container">
            @php $cantidadCarrito = collect(session('carrito', []))->sum('cantidad'); @endphp
            <a class="navbar-brand" href="{{ $isAdminNavigation ? ($isAdministrator ? route('admin.dashboard') : route('admin.cocina')) : route('menu') }}">
                <img class="brand-mark" src="{{ asset('pwa-icon.svg') }}" alt="">
                <span class="brand-copy">
                    <strong>Punto de Encuentro</strong>
                    <small>{{ $isAdminNavigation ? ($isKitchenAccount ? 'COMANDA DE COCINA' : 'PANEL ADMINISTRADOR') : 'COCINA PERUANA · ATE' }}</small>
                </span>
            </a>
            @unless ($isAdminNavigation)
                <a class="mobile-cart" href="{{ route('carrito.ver') }}" aria-label="Mi pedido, {{ $cantidadCarrito }} productos">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 2-1.6L21 8H6"></path>
                        <circle cx="10" cy="19" r="1.2"></circle>
                        <circle cx="18" cy="19" r="1.2"></circle>
                    </svg>
                    @if ($cantidadCarrito > 0)
                        <span class="cart-count">{{ $cantidadCarrito }}</span>
                    @endif
                </a>
            @endunless
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Abrir menú de navegación">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @unless ($isAdminNavigation)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('menu') }}#nuestro-menu">La carta</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('ubicacion') }}">Ubicación</a>
                    </li>
                    <li class="nav-item">
                        <button class="btn btn-light" id="installApp" type="button" hidden>Instalar app</button>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary" href="{{ route('menu') }}#nuestro-menu">Pedir ahora <span aria-hidden="true">↗</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-cart" href="{{ route('carrito.ver') }}" aria-label="Ver mi pedido">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 2-1.6L21 8H6"></path>
                                <circle cx="10" cy="19" r="1.2"></circle>
                                <circle cx="18" cy="19" r="1.2"></circle>
                            </svg>
                            <span>Mi pedido</span>
                            @if ($cantidadCarrito > 0)
                                <span class="cart-count">{{ $cantidadCarrito }}</span>
                            @endif
                        </a>
                    </li>
                    @endunless
                    @auth
                        @if ($isAdministrator)
                            @if ($isAdminNavigation)
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>Panel</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.pedidos*') ? 'active' : '' }}" href="{{ route('admin.pedidos') }}" @if (request()->routeIs('admin.pedidos*')) aria-current="page" @endif>Pedidos</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.cocina') ? 'active' : '' }}" href="{{ route('admin.cocina') }}" @if (request()->routeIs('admin.cocina')) aria-current="page" @endif>Cocina</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.pagos') ? 'active' : '' }}" href="{{ route('admin.pagos') }}" @if (request()->routeIs('admin.pagos')) aria-current="page" @endif>Pagos Yape</a>
                                </li>
                                <li class="nav-item dropdown">
                                    <button class="nav-link dropdown-toggle {{ request()->routeIs('admin.reportes', 'admin.promociones', 'admin.usuarios', 'admin.inventario', 'admin.delivery-zones', 'admin.configuracion', 'admin.actividad', 'platos.*') ? 'active' : '' }}" type="button" data-bs-toggle="dropdown" aria-expanded="false">Gestión</button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="{{ route('platos.index') }}">Platos y menú</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.inventario') }}">Inventario</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.promociones') }}">Promociones</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.delivery-zones') }}">Zonas de delivery</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.reportes') }}">Reportes</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.usuarios') }}">Usuarios y roles</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.actividad') }}">Actividad administrativa</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.configuracion') }}">Configuración</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a class="btn btn-outline-primary" href="{{ route('menu') }}">Ver tienda</a>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.dashboard') }}">Panel administrador</a>
                                </li>
                            @endif
                        @elseif ($isKitchenAccount)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.cocina') }}">Comanda de cocina</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('profile.edit') }}">Mi perfil</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary">Cerrar sesión</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Ingresar</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    @endunless

    @if ($isAdminNavigation)
        <div class="admin-app-shell">
            <aside class="admin-sidebar" aria-label="Navegación administrativa">
                <a class="admin-sidebar-brand" href="{{ $isAdministrator ? route('admin.dashboard') : route('admin.cocina') }}">
                    <img src="{{ asset('pwa-icon.svg') }}" alt="">
                    <span>
                        <strong>Punto de Encuentro</strong>
                        <small>{{ $isKitchenAccount ? 'COMANDA DE COCINA' : 'PANEL ADMINISTRADOR' }}</small>
                    </span>
                </a>
                <nav class="admin-sidebar-nav" aria-label="Módulos del panel">
                    @if ($isAdministrator)
                        <span class="admin-sidebar-label">Resumen</span>
                        <a class="admin-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>Vista general</a>
                        <a class="admin-sidebar-link {{ request()->routeIs('admin.reportes') ? 'active' : '' }}" href="{{ route('admin.reportes') }}" @if (request()->routeIs('admin.reportes')) aria-current="page" @endif>Reportes</a>

                        <span class="admin-sidebar-label">Operación</span>
                        <a class="admin-sidebar-link {{ request()->routeIs('admin.pedidos*') ? 'active' : '' }}" href="{{ route('admin.pedidos') }}" @if (request()->routeIs('admin.pedidos*')) aria-current="page" @endif>Pedidos</a>
                        <a class="admin-sidebar-link {{ request()->routeIs('admin.cocina') ? 'active' : '' }}" href="{{ route('admin.cocina') }}" @if (request()->routeIs('admin.cocina')) aria-current="page" @endif>Cocina</a>
                        <a class="admin-sidebar-link {{ request()->routeIs('admin.pagos') ? 'active' : '' }}" href="{{ route('admin.pagos') }}" @if (request()->routeIs('admin.pagos')) aria-current="page" @endif>Pagos Yape</a>

                        <span class="admin-sidebar-label">Catálogo</span>
                        <a class="admin-sidebar-link {{ request()->routeIs('platos.*') ? 'active' : '' }}" href="{{ route('platos.index') }}" @if (request()->routeIs('platos.*')) aria-current="page" @endif>Platos y menú</a>
                        <a class="admin-sidebar-link {{ request()->routeIs('admin.inventario') ? 'active' : '' }}" href="{{ route('admin.inventario') }}" @if (request()->routeIs('admin.inventario')) aria-current="page" @endif>Inventario</a>

                        <span class="admin-sidebar-label">Herramientas</span>
                        <a class="admin-sidebar-link {{ request()->routeIs('admin.promociones') ? 'active' : '' }}" href="{{ route('admin.promociones') }}" @if (request()->routeIs('admin.promociones')) aria-current="page" @endif>Promociones</a>
                        <a class="admin-sidebar-link {{ request()->routeIs('admin.delivery-zones') ? 'active' : '' }}" href="{{ route('admin.delivery-zones') }}" @if (request()->routeIs('admin.delivery-zones')) aria-current="page" @endif>Zonas de delivery</a>
                        <a class="admin-sidebar-link {{ request()->routeIs('admin.usuarios') ? 'active' : '' }}" href="{{ route('admin.usuarios') }}" @if (request()->routeIs('admin.usuarios')) aria-current="page" @endif>Usuarios y roles</a>
                        <a class="admin-sidebar-link {{ request()->routeIs('admin.actividad') ? 'active' : '' }}" href="{{ route('admin.actividad') }}" @if (request()->routeIs('admin.actividad')) aria-current="page" @endif>Actividad</a>
                        <a class="admin-sidebar-link {{ request()->routeIs('admin.configuracion') ? 'active' : '' }}" href="{{ route('admin.configuracion') }}" @if (request()->routeIs('admin.configuracion')) aria-current="page" @endif>Configuración</a>
                    @elseif ($isKitchenAccount)
                        <span class="admin-sidebar-label">Operación</span>
                        <a class="admin-sidebar-link active" href="{{ route('admin.cocina') }}" aria-current="page">Comanda de cocina</a>
                    @endif
                </nav>
                <div class="admin-sidebar-user">
                    <span class="admin-user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="admin-user-copy">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ $isKitchenAccount ? 'Equipo de cocina' : 'Administrador' }}</small>
                    </span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="admin-logout-button" type="submit" aria-label="Cerrar sesión">Salir</button>
                    </form>
                </div>
            </aside>
            <div class="admin-content-column">
                <header class="admin-topbar">
                    <div class="admin-topbar-greeting">
                        <strong>Hola, {{ auth()->user()->name }}</strong>
                        <small>Punto de Encuentro · {{ now()->format('d/m/Y') }}</small>
                    </div>
                    <div class="admin-topbar-actions">
                        <span class="admin-session-status"><span aria-hidden="true"></span> Sesión activa</span>
                        <form class="admin-topbar-search" action="{{ route('admin.pedidos') }}" method="GET" role="search">
                            <label class="visually-hidden" for="adminQuickSearch">Buscar pedido, cliente o teléfono</label>
                            <input id="adminQuickSearch" name="buscar" type="search" placeholder="Buscar pedido o cliente…" autocomplete="off">
                        </form>
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('menu') }}">Ver tienda <span aria-hidden="true">↗</span></a>
                    </div>
                </header>
    @endif

    <main id="contenido-principal" class="{{ $isAdminNavigation ? 'admin-main' : '' }}" @if ($isAdminNavigation) tabindex="-1" @endif>
        @if (session('success') || session('error') || session('warning') || $errors->any())
            <div class="container py-3">
                @if (session('success'))
                    <div class="alert alert-success mb-0">{{ session('success') }}</div>
                @elseif (session('error'))
                    <div class="alert alert-danger mb-0">{{ session('error') }}</div>
                @elseif (session('warning'))
                    <div class="alert alert-warning mb-0">{{ session('warning') }}</div>
                @elseif ($errors->any())
                    <div class="alert alert-danger mb-0">
                        <strong>Revisa los datos ingresados.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    @if ($isAdminNavigation)
                <div class="admin-footer">Panel de gestión · Punto de Encuentro</div>
            </div>
        </div>
    @endif

    @unless ($isAdminNavigation)
        <footer>
            <div class="container">
                <div class="footer-main">
                    <div>
                        <a class="footer-brand" href="{{ route('menu') }}">Punto de Encuentro</a>
                        <p class="footer-tagline">Sabores peruanos preparados al momento para disfrutar alrededor de la mesa.</p>
                        @if ($restaurantAddress || $restaurantTodayHours)
                            <div class="footer-contact-data">
                                @if ($restaurantAddress)
                                    <span><strong>Dirección:</strong> {{ $restaurantAddress }}</span>
                                @endif
                                @if ($restaurantTodayHours)
                                    <span><strong>Hoy:</strong> {{ $restaurantTodayHours }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                    <nav class="footer-links" aria-label="Enlaces del pie de página">
                        <a href="{{ route('menu') }}#nuestro-menu">La carta</a>
                        <a href="{{ route('ubicacion') }}">Ubicación</a>
                        <a href="{{ route('carrito.ver') }}">Mi pedido</a>
                        <a href="{{ route('privacidad') }}">Privacidad</a>
                    </nav>
                </div>
                <div class="footer-bottom">
                    © {{ date('Y') }} Punto de Encuentro · Todos los derechos reservados
                </div>
            </div>
        </footer>
    @endunless

    @unless ($isAdminNavigation)
        <div class="site-assistant" aria-label="Asistente de Punto de Encuentro">
            <section class="assistant-panel" id="siteAssistantPanel" aria-label="Chat automático" hidden>
                <header class="assistant-header">
                    <div>
                        <strong>Punto de Encuentro</strong>
                        <small>Asistente automático · respuestas rápidas</small>
                    </div>
                    <button type="button" class="assistant-close" id="closeSiteAssistant" aria-label="Cerrar asistente">×</button>
                </header>
                <div class="assistant-messages" id="assistantMessages" aria-live="polite">
                    <div class="assistant-message">Hola. ¿Qué necesitas saber: carta, horario, ubicación, pedidos o pago?</div>
                </div>
                <div class="assistant-actions" aria-label="Opciones rápidas">
                    <button type="button" data-assistant-query="ver carta">Ver carta</button>
                    <button type="button" data-assistant-query="horario">Horario</button>
                    <button type="button" data-assistant-query="ubicación">Ubicación</button>
                    <button type="button" data-assistant-query="hacer pedido">Hacer pedido</button>
                    @if ($restaurantWhatsappNumber !== '')
                        <a
                            class="assistant-whatsapp-link"
                            href="https://wa.me/{{ $restaurantWhatsappNumber }}?text={{ rawurlencode('Hola, necesito ayuda con Punto de Encuentro.') }}"
                            target="_blank"
                            rel="noopener noreferrer">
                            Hablar por WhatsApp
                        </a>
                    @endif
                </div>
                <form class="assistant-input-row" id="assistantForm">
                    <label class="visually-hidden" for="assistantInput">Escribe tu consulta</label>
                    <input id="assistantInput" type="text" maxlength="180" autocomplete="off" placeholder="Escribe tu consulta…">
                    <button type="submit" aria-label="Enviar consulta">→</button>
                </form>
            </section>
            <button type="button" class="assistant-toggle" id="toggleSiteAssistant" aria-expanded="false" aria-controls="siteAssistantPanel">
                <span aria-hidden="true">💬</span>
                <span>¿Te ayudo?</span>
            </button>
        </div>
    @endunless

    @stack('scripts')
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register(@json(asset('service-worker.js'))).catch(error => {
                    console.error('No se pudo registrar el modo instalable:', error);
                });
            });
        }
        let pendingInstallPrompt;
        window.addEventListener('beforeinstallprompt', event => {
            event.preventDefault();
            pendingInstallPrompt = event;
            const button = document.getElementById('installApp');
            if (button) button.hidden = false;
        });
        document.getElementById('installApp')?.addEventListener('click', async event => {
            if (!pendingInstallPrompt) return;
            pendingInstallPrompt.prompt();
            await pendingInstallPrompt.userChoice;
            pendingInstallPrompt = null;
            event.currentTarget.hidden = true;
        });

        (() => {
            const panel = document.getElementById('siteAssistantPanel');
            const toggle = document.getElementById('toggleSiteAssistant');
            const close = document.getElementById('closeSiteAssistant');
            if (!panel || !toggle) return;

            const messages = document.getElementById('assistantMessages');
            const form = document.getElementById('assistantForm');
            const input = document.getElementById('assistantInput');
            const menuUrl = @json(route('menu'));
            const locationUrl = @json(route('ubicacion'));
            const cartUrl = @json(route('carrito.ver'));
            const checkoutUrl = @json(route('checkout'));
            const whatsappNumber = @json($restaurantWhatsappNumber);
            const todayHours = @json($restaurantTodayHours);
            const address = @json($restaurantAddress);

            const setPanel = (open) => {
                panel.hidden = !open;
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) input?.focus();
            };

            toggle.addEventListener('click', () => setPanel(panel.hidden));
            close?.addEventListener('click', () => {
                setPanel(false);
                toggle.focus();
            });

            const appendMessage = (text, user = false) => {
                const message = document.createElement('div');
                message.className = 'assistant-message' + (user ? ' is-user' : '');
                message.textContent = text;
                messages.appendChild(message);
                messages.scrollTop = messages.scrollHeight;
            };

            const answerQuery = (rawQuery) => {
                const query = rawQuery.trim().toLower();
                if (!query) return;

                appendMessage(rawQuery.trim(), true);

                if (/(carta|menú|menu|plato|comida)/.test(query)) {
                    appendMessage('Puedes revisar la carta disponible, precios y disponibilidad aquí.');
                    appendMessage('Abrir carta: ' + menuUrl);
                } else if (/(horario|abierto|atención|atienden|hora)/.test(query)) {
                    appendMessage(todayHours ? 'Hoy atendemos: ' + todayHours + '.' : 'Consulta el horario semanal en la página de ubicación.');
                    appendMessage('Ver horarios: ' + locationUrl);
                } else if (/(ubicaci|direcci|dónde|donde|como llego|llego)/.test(query)) {
                    appendMessage(address ? 'Estamos en: ' + address + '.' : 'Revisa la ubicación y las zonas de atención.');
                    appendMessage('Ver ubicación: ' + locationUrl);
                } else if (/(pedir|pedido|hacer pedido|comprar|carrito|checkout)/.test(query)) {
                    appendMessage('Para pedir: agrega un plato al carrito y continúa al checkout.');
                    appendMessage('Ir al carrito: ' + cartUrl);
                    appendMessage('Continuar al checkout: ' + checkoutUrl);
                } else if (/(pago|yape|comprobante)/.test(query)) {
                    appendMessage('Puedes pagar con Yape desde el checkout y subir el comprobante. La revisión la realiza el local.');
                    appendMessage('Ir al checkout: ' + checkoutUrl);
                } else if (whatsappNumber) {
                    const text = encodeURIComponent('Hola, necesito ayuda con la carta de Punto de Encuentro.');
                    appendMessage('Este asistente no puede confirmar todo por ti. Puedes continuar por WhatsApp.');
                    appendMessage('Abrir WhatsApp: https:' + '//wa.me/' + whatsappNumber + '?text=' + text);
                } else {
                    appendMessage('Puedo ayudarte con carta, horario, ubicación, pedidos y pagos. ¿Qué opción necesitas?');
                }
            };

            form?.addEventListener('submit', (event) => {
                event.preventDefault();
                answerQuery(input.value);
                input.value = '';
                input.focus();
            });

            document.querySelectorAll('[data-assistant-query]').forEach((button) => {
                button.addEventListener('click', () => answerQuery(button.dataset.assistantQuery));
            });
        })();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
