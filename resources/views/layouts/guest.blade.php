<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#203d34">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Punto de Encuentro') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            :root {
                color-scheme: light;
                font-family: Figtree, "Segoe UI", sans-serif;
            }

            * {
                box-sizing: border-box;
            }

            body.auth-page {
                position: relative;
                display: grid;
                min-height: 100vh;
                margin: 0;
                overflow-x: hidden;
                place-items: center;
                background:
                    radial-gradient(ellipse at 94% 7%, rgba(189, 112, 72, 0.16), transparent 27%),
                    radial-gradient(ellipse at 4% 94%, rgba(111, 143, 111, 0.14), transparent 30%),
                    #f3efe6;
                color: #23332b;
            }

            body.auth-page::before,
            body.auth-page::after {
                position: fixed;
                width: min(45vw, 560px);
                aspect-ratio: 1;
                border: 1px solid rgba(49, 88, 73, 0.1);
                border-radius: 50%;
                content: "";
                pointer-events: none;
            }

            body.auth-page::before {
                top: -25%;
                right: -12%;
            }

            body.auth-page::after {
                bottom: -34%;
                left: -18%;
            }

            .auth-back-link {
                position: fixed;
                z-index: 1;
                top: 1.4rem;
                left: 1.4rem;
                padding: 0.58rem 0.8rem;
                border: 1px solid rgba(49, 88, 73, 0.16);
                border-radius: 10px;
                color: #315849;
                font-size: 0.78rem;
                font-weight: 650;
                text-decoration: none;
                transition: background-color 0.2s ease;
            }

            .auth-back-link:hover {
                background: rgba(49, 88, 73, 0.08);
                color: #203d34;
            }

            .auth-stage {
                position: relative;
                z-index: 1;
                width: min(100% - 2rem, 980px);
                padding: 4rem 0 2rem;
            }

            .auth-card {
                display: grid;
                min-height: 560px;
                grid-template-columns: minmax(0, 0.88fr) minmax(0, 1.12fr);
                overflow: hidden;
                border: 1px solid rgba(255, 255, 255, 0.85);
                border-radius: 24px;
                background: #fffefa;
                box-shadow: 0 24px 70px rgba(45, 50, 39, 0.14);
            }

            .auth-brand-panel {
                position: relative;
                display: flex;
                min-width: 0;
                flex-direction: column;
                justify-content: space-between;
                overflow: hidden;
                padding: clamp(1.6rem, 4vw, 3rem);
                background:
                    radial-gradient(ellipse at 100% 100%, rgba(189, 112, 72, 0.35), transparent 38%),
                    linear-gradient(155deg, #315849, #203d34 72%, #172f27);
                color: #fffaf0;
            }

            .auth-brand-panel::before,
            .auth-brand-panel::after {
                position: absolute;
                width: 280px;
                aspect-ratio: 1;
                border: 1px solid rgba(255, 255, 255, 0.12);
                border-radius: 50%;
                content: "";
                pointer-events: none;
            }

            .auth-brand-panel::before {
                top: 24%;
                right: -34%;
            }

            .auth-brand-panel::after {
                right: -14%;
                bottom: -34%;
                width: 220px;
            }

            .auth-brand-message,
            .auth-brand-footer {
                position: relative;
                z-index: 1;
            }

            .auth-brand-message {
                margin: auto 0;
                padding: 2rem 0;
            }

            .auth-brand-message span {
                color: #e3b77f;
                font-size: 0.64rem;
                font-weight: 800;
                letter-spacing: 0.16em;
            }

            .auth-brand-message h2 {
                max-width: 11ch;
                margin: 0.8rem 0;
                color: #fffaf0;
                font-size: clamp(2rem, 4vw, 3rem);
                font-weight: 750;
                letter-spacing: -0.06em;
                line-height: 1.02;
            }

            .auth-brand-message p {
                max-width: 29ch;
                margin: 0;
                color: rgba(255, 250, 240, 0.74);
                font-size: 0.9rem;
                line-height: 1.65;
            }

            .auth-brand-footer {
                display: flex;
                align-items: center;
                gap: 0.55rem;
                color: rgba(255, 250, 240, 0.78);
                font-size: 0.72rem;
                font-weight: 650;
            }

            .auth-brand-footer span {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: #e3b77f;
                box-shadow: 0 0 0 4px rgba(227, 183, 127, 0.15);
            }

            .auth-content {
                display: flex;
                min-width: 0;
                flex-direction: column;
                justify-content: center;
                padding: clamp(1.6rem, 5vw, 4rem);
            }

            .auth-brand {
                display: flex;
                align-items: center;
                gap: 0.8rem;
                margin-bottom: 0;
                color: #fffaf0;
                text-decoration: none;
            }

            .auth-brand img {
                width: 52px;
                height: 52px;
                flex: 0 0 auto;
                border: 2px solid rgba(255, 255, 255, 0.24);
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.1);
            }

            .auth-brand span {
                display: flex;
                flex-direction: column;
                gap: 0.18rem;
            }

            .auth-brand strong {
                font-size: 0.98rem;
                letter-spacing: -0.035em;
            }

            .auth-brand small {
                color: #e3b77f;
                font-size: 0.59rem;
                font-weight: 800;
                letter-spacing: 0.14em;
            }

            .auth-stage > p {
                margin: 1rem 0 0;
                color: #7a8179;
                font-size: 0.74rem;
                text-align: center;
            }

            .auth-card label {
                color: #425248;
                font-size: 0.78rem;
                font-weight: 700;
            }

            .auth-heading {
                margin-bottom: 1.8rem;
            }

            .auth-eyebrow {
                color: #a96843;
                font-size: 0.61rem;
                font-weight: 800;
                letter-spacing: 0.16em;
            }

            .auth-heading h1 {
                margin: 0.5rem 0 0.35rem;
                color: #203d34;
                font-size: clamp(1.7rem, 6vw, 2rem);
                font-weight: 800;
                letter-spacing: -0.05em;
                line-height: 1.1;
            }

            .auth-heading p {
                margin: 0;
                color: #748078;
                font-size: 0.82rem;
                line-height: 1.5;
            }

            .auth-form-options {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                margin-top: 1rem;
            }

            .auth-form-options .auth-remember {
                display: inline-flex;
                align-items: center;
                gap: 0.45rem;
                margin: 0;
            }

            .auth-form-options input[type="checkbox"] {
                width: 15px;
                height: 15px;
                accent-color: #315849;
            }

            .auth-card .auth-input {
                width: 100%;
                min-height: 46px;
                margin-top: 0.35rem;
                padding: 0.65rem 0.8rem;
                border: 1px solid #d9e0d9;
                border-radius: 10px;
                background: #fff;
                box-shadow: none;
                color: #23332b;
                font: inherit;
            }

            .auth-card .auth-input:focus {
                border-color: #52755d;
                outline: 0;
                box-shadow: 0 0 0 3px rgba(49, 88, 73, 0.12);
            }

            .auth-card .auth-submit {
                justify-content: center;
                width: 100%;
                min-height: 48px;
                margin: 1.1rem 0 0;
                border: 0;
                border-radius: 10px;
                background: #315849;
                color: #fff;
                font-size: 0.82rem;
                font-weight: 800;
                letter-spacing: 0.01em;
                text-transform: none;
            }

            .auth-card .auth-submit:hover {
                background: #203d34;
            }

            .auth-card .auth-submit span {
                margin-left: 0.35rem;
            }

            .auth-card .auth-link {
                color: #315849;
                font-size: 0.76rem;
                font-weight: 650;
                text-decoration: none;
            }

            .auth-card .auth-link:hover {
                text-decoration: underline;
            }

            .auth-card .auth-remember {
                color: #66746a;
                font-size: 0.76rem;
            }

            @media (max-width: 767.98px) {
                .auth-stage {
                    width: min(100% - 1.25rem, 560px);
                    padding-top: 3.8rem;
                }

                .auth-card {
                    min-height: 0;
                    grid-template-columns: 1fr;
                    border-radius: 20px;
                }

                .auth-brand-panel {
                    padding: 1.35rem 1.5rem;
                }

                .auth-brand img {
                    width: 44px;
                    height: 44px;
                }

                .auth-brand-message {
                    padding: 1.4rem 0 0;
                }

                .auth-brand-message h2 {
                    max-width: 20ch;
                    margin: 0.45rem 0;
                    font-size: clamp(1.55rem, 6vw, 2rem);
                }

                .auth-brand-message p {
                    font-size: 0.8rem;
                }

                .auth-brand-footer {
                    display: none;
                }

                .auth-content {
                    padding: 1.6rem clamp(1.25rem, 5vw, 2.2rem);
                }
            }

            @media (max-width: 480px) {
                .auth-back-link {
                    top: 0.8rem;
                    left: 0.8rem;
                }

                .auth-stage {
                    padding-top: 3.4rem;
                }

                .auth-form-options {
                    align-items: flex-start;
                    flex-direction: column;
                }
            }
        </style>
    </head>
    <body class="auth-page antialiased">
        <a class="auth-back-link" href="{{ route('menu') }}">← Volver a la tienda</a>
        <main class="auth-stage">
            <div class="auth-card">
                <aside class="auth-brand-panel" aria-label="Punto de Encuentro">
                    <a class="auth-brand" href="{{ route('menu') }}">
                        <img src="{{ asset('pwa-icon.svg') }}" alt="">
                        <span>
                            <strong>Punto de Encuentro</strong>
                            <small>COCINA PERUANA · ATE</small>
                        </span>
                    </a>
                    <div class="auth-brand-message">
                        <span>GESTIÓN DEL RESTAURANTE</span>
                        <h2>El sabor también se organiza.</h2>
                        <p>Pedidos, cocina y menú en un solo lugar para que todo fluya.</p>
                    </div>
                    <div class="auth-brand-footer"><span aria-hidden="true"></span>Acceso privado para el equipo</div>
                </aside>
                <section class="auth-content">
                    {{ $slot }}
                </section>
            </div>
            <p>Acceso reservado al equipo de Punto de Encuentro.</p>
        </main>
    </body>
</html>
