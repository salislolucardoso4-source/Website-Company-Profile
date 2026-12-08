<!DOCTYPE html>
<html lang="{{ $currentLocale ?? 'en' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', \App\Models\Setting::get('site_title', 'Lolucloud Technologies') . ' | ' . \App\Models\Setting::get('site_tagline', 'Enterprise Software, Cybersecurity & Cloud Infrastructure'))</title>

    <!-- Dynamic Favicon -->
    @if($siteFavicon = \App\Models\Setting::get('site_favicon'))
        @php $favHref = str_starts_with($siteFavicon, 'http') ? $siteFavicon : asset(ltrim($siteFavicon, '/')); @endphp
        <link rel="icon" type="image/png" href="{{ $favHref }}">
        <link rel="apple-touch-icon" href="{{ $favHref }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('uploads/branding/lolucloud-favicon.png') }}">
    @endif
    <meta name="description" content="@yield('meta_description', \App\Models\Setting::get('seo_description', 'Enterprise Software Development, Penetration Testing, Cisco/Fortinet Networking, and Managed Kubernetes Cloud.'))">
    <meta name="keywords" content="@yield('meta_keywords', \App\Models\Setting::get('seo_keywords', 'software development, cybersecurity, penetration testing, cloud hosting, timor-leste, indonesia, kubernetes, lolucloud, cs networking, salis consulting'))">

    <!-- OpenGraph / Social -->
    <meta property="og:title" content="@yield('title', 'Lolucloud Technologies')">
    <meta property="og:description" content="@yield('meta_description', 'Enterprise Software, Cybersecurity & Cloud Solutions')">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('images/og-cover.jpg') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @php
        $themePrimary   = \App\Models\Setting::get('theme_primary', '#f97316');
        $themeSecondary = \App\Models\Setting::get('theme_secondary', '#ea580c');
        $themeDark      = \App\Models\Setting::get('theme_dark', '#9a3412');
        $themeSoft      = \App\Models\Setting::get('theme_soft', '#fff7ed');
        $themeBg        = \App\Models\Setting::get('theme_bg', '#ffffff');
        $themeFooterBg  = \App\Models\Setting::get('theme_footer_bg', '#1c1917');
        $hexToRgb = function ($hex) {
            $hex = ltrim((string) $hex, '#');
            if (strlen($hex) !== 6) return '249, 115, 22';
            return hexdec(substr($hex, 0, 2)) . ', ' . hexdec(substr($hex, 2, 2)) . ', ' . hexdec(substr($hex, 4, 2));
        };
        $themePrimaryRgb   = $hexToRgb($themePrimary);
        $themeSecondaryRgb = $hexToRgb($themeSecondary);
        $themeDarkRgb      = $hexToRgb($themeDark);
    @endphp
    <style>
        :root {
            /* Dynamic Brand Colors (Managed via Admin > Appearance & Branding) */
            --primary: {{ $themePrimary }};
            --primary-light: {{ $themePrimary }};
            --primary-dark: {{ $themeSecondary }};
            --primary-royal: {{ $themeDark }};
            --theme-dark: {{ $themeDark }};
            --theme-footer-bg: {{ $themeFooterBg }};
            --primary-navy: #1c1917;
            --primary-glow: rgba({{ $themePrimaryRgb }}, 0.34);
            --secondary: {{ $themeSecondary }};
            --accent-cyber: {{ $themePrimary }};
            --accent-cloud: {{ $themePrimary }};
            --accent-ice: {{ $themeSoft }};

            /* Bootstrap 5 Primary & Info Global Overrides */
            --bs-primary: {{ $themePrimary }};
            --bs-primary-rgb: {{ $themePrimaryRgb }};
            --bs-info: {{ $themeSecondary }};
            --bs-info-rgb: {{ $themeSecondaryRgb }};
            --bs-link-color: {{ $themeSecondary }};
            --bs-link-hover-color: {{ $themeDark }};

            /* Page & Card Surfaces */
            --bg-bone-main: {{ $themeBg }};
            --bg-bone-subtle: {{ $themeSoft }};
            --bg-bone-card: #ffffff;
            --bg-bone-hover: {{ $themeSoft }};
            --border-bone: rgba({{ $themePrimaryRgb }}, 0.18);
            --border-blue: rgba({{ $themePrimaryRgb }}, 0.35);

            /* Typography */
            --text-dark: #1c1917;
            --text-navy: #1c1917;
            --text-muted: #57534e;
            --text-bone: #ffffff;
            --text-ice: {{ $themeSoft }};
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-bone-main);
            color: var(--text-dark);
            overflow-x: clip;
        }

        /* Sticky Header Wrapper (Locks both Topbar & Main Navbar on scroll) */
        .site-header-sticky {
            position: sticky;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1030;
        }

        /* Topbar */
        .top-bar {
            background: linear-gradient(90deg, #9a3412 0%, #c2410c 50%, #ea580c 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.16);
            font-size: 0.85rem;
            padding: 7px 0;
            color: #fff7ed;
        }
        .top-bar a {
            color: #ffedd5;
            text-decoration: none;
            transition: color 0.2s;
        }
        .top-bar a:hover {
            color: #ffffff;
        }

        /* Navbar (Crisp White with Vibrant Orange Accents) */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 2px solid rgba(249, 115, 22, 0.18);
            padding: 14px 0;
            box-shadow: 0 4px 20px rgba(154, 52, 18, 0.06);
            transition: all 0.3s ease;
        }
        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
            font-size: 1.45rem;
            color: #1c1917 !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .brand-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: #fff;
            box-shadow: 0 4px 16px rgba(249, 115, 22, 0.42);
        }
        .navbar-custom .navbar-toggler {
            border-color: rgba(249, 115, 22, 0.35);
            background: #fff7ed;
        }
        .navbar-custom .navbar-toggler-icon {
            filter: invert(42%) sepia(93%) saturate(1800%) hue-rotate(3deg) brightness(95%) contrast(95%);
        }
        .nav-link {
            color: #292524 !important;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 8px 12px !important;
            border-radius: 9px;
            white-space: nowrap;
            transition: all 0.2s ease;
        }
        .nav-link:hover, .nav-link.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, #f97316, #ea580c);
            box-shadow: 0 4px 14px rgba(249, 115, 22, 0.32);
        }
        .navbar-custom .dropdown-menu {
            background: #ffffff;
            border: 1px solid #fed7aa;
            border-radius: 12px;
            padding: 8px;
            box-shadow: 0 15px 35px rgba(154, 52, 18, 0.14);
            min-width: 240px;
        }
        .navbar-custom .dropdown-item {
            color: #292524;
            font-size: 0.9rem;
            font-weight: 500;
            border-radius: 8px;
            padding: 8px 14px;
            transition: all 0.2s;
        }
        .navbar-custom .dropdown-item:hover, .navbar-custom .dropdown-item.active {
            color: #ea580c;
            background: #fff7ed;
        }
        @media (min-width: 992px) {
            .navbar-custom .nav-item.dropdown:hover .dropdown-menu {
                display: block;
                animation: popupFade 0.2s ease forwards;
            }
        }

        /* Buttons */
        .btn-glow-primary {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: #fff !important;
            font-weight: 700;
            padding: 10px 24px;
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 20px var(--primary-glow);
            transition: all 0.3s ease;
        }
        .btn-glow-primary:hover {
            background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
            color: #fff !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(234, 88, 12, 0.5);
        }
        .btn-glow-outline {
            background: transparent;
            color: #f97316;
            font-weight: 700;
            padding: 10px 24px;
            border-radius: 10px;
            border: 2px solid #f97316;
            transition: all 0.3s ease;
        }
        .btn-glow-outline:hover {
            background: #f97316;
            color: #fff !important;
            border-color: #f97316;
            transform: translateY(-2px);
        }
        .hero-revolution .btn-glow-outline,
        .inner-page-hero .btn-glow-outline {
            color: #ffffff !important;
            border-color: rgba(255, 255, 255, 0.75) !important;
            background: rgba(255, 255, 255, 0.12);
        }
        .hero-revolution .btn-glow-outline:hover,
        .inner-page-hero .btn-glow-outline:hover {
            background: #ffffff !important;
            color: #ea580c !important;
            border-color: #ffffff !important;
        }

        /* Full Screen / Fluid Layout System */
        html, body {
            width: 100%;
            max-width: 100%;
            overflow-x: clip;
        }

        .container, 
        .container-fluid,
        .container-sm, 
        .container-md, 
        .container-lg, 
        .container-xl, 
        .container-xxl {
            max-width: 100% !important;
            padding-left: clamp(1.5rem, 4vw, 4.5rem) !important;
            padding-right: clamp(1.5rem, 4vw, 4.5rem) !important;
            width: 100% !important;
        }

        /* Hero Slider (Full Viewport Screen Height) */
        .hero-revolution {
            position: relative;
            min-height: calc(100vh - 45px);
            height: calc(100vh - 45px);
            overflow: hidden;
            background: linear-gradient(135deg, #7c2d12 0%, #c2410c 50%, #f97316 100%);
        }
        @media (max-width: 768px) {
            .hero-revolution {
                min-height: 88vh;
                height: auto;
                padding: 60px 0;
            }
        }
        .rev-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.8s ease-in-out, visibility 0.8s;
            display: flex;
            align-items: center;
            background-size: cover;
            background-position: center;
        }
        .rev-slide.active {
            opacity: 1;
            visibility: visible;
            z-index: 2;
        }
        .rev-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }
        .rev-content {
            position: relative;
            z-index: 3;
            max-width: 1200px;
            width: 100%;
        }
        
        /* Layered Animation in Slide */
        .rev-slide.active .rev-layer-badge {
            animation: revFadeInDown 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .rev-slide.active .rev-layer-title {
            animation: revFadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.15s forwards;
            opacity: 0;
        }
        .rev-slide.active .rev-layer-subtitle {
            animation: revFadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards;
            opacity: 0;
        }
        .rev-slide.active .rev-layer-desc {
            animation: revFadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.45s forwards;
            opacity: 0;
        }
        .rev-slide.active .rev-layer-cta {
            animation: revFadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.6s forwards;
            opacity: 0;
        }

        @keyframes revFadeInDown {
            from { opacity: 0; transform: translateY(-25px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes revFadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Slider Controls */
        .rev-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            backdrop-filter: blur(8px);
            transition: all 0.3s ease;
        }
        .rev-nav-btn:hover {
            background: var(--primary);
            border-color: var(--primary);
            box-shadow: 0 0 20px var(--primary-glow);
            transform: translateY(-50%) scale(1.08);
        }
        .rev-prev { left: 25px; }
        .rev-next { right: 25px; }

        /* Progress Timer Bar */
        .rev-progress-container {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            z-index: 10;
        }
        .rev-progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #f97316, #fb923c);
            transition: width 0.1s linear;
        }

        /* Slide Dots */
        .rev-dots-container {
            position: absolute;
            bottom: 24px;
            right: 40px;
            z-index: 10;
            display: flex;
            gap: 10px;
        }
        .rev-dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .rev-dot.active {
            background: var(--primary);
            border-color: #fff;
            transform: scale(1.2);
            box-shadow: 0 0 10px var(--primary);
        }

        /* Section Styling */
        .section-py {
            padding: 85px 0;
        }
        .badge-sub {
            display: inline-block;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #ea580c;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 6px 16px;
            border-radius: 50px;
            margin-bottom: 14px;
            text-transform: uppercase;
        }
        .section-title {
            font-size: 2.35rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #1c1917;
            margin-bottom: 16px;
        }
        .section-desc {
            color: #57534e;
            font-size: 1.05rem;
            max-width: 850px;
            margin: 0 auto;
        }

        /* Glass Cards (Crisp White with Vibrant Orange Accents) */
        .glass-card {
            background: #ffffff;
            border: 1px solid rgba(249, 115, 22, 0.16);
            border-radius: 16px;
            padding: 32px 28px;
            box-shadow: 0 6px 22px rgba(154, 52, 18, 0.05);
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            height: auto;
            color: #1c1917;
        }
        .glass-card:hover {
            transform: translateY(-6px);
            border-color: #f97316;
            box-shadow: 0 16px 36px rgba(249, 115, 22, 0.16);
        }
        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #f97316, #ea580c);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .glass-card:hover::before {
            opacity: 1;
        }

        /* Adaptive Typography Overrides for White Sections */
        .glass-card .text-white,
        .section-py .text-white,
        .tab-content .text-white {
            color: #1c1917 !important;
        }
        .glass-card .text-light,
        .section-py .text-light,
        .tab-content .text-light {
            color: #44403c !important;
        }
        .glass-card .text-muted,
        .section-py .text-muted,
        .tab-content .text-muted {
            color: #57534e !important;
        }
        .glass-card h1, .glass-card h2, .glass-card h3, .glass-card h4, .glass-card h5, .glass-card h6 {
            color: #1c1917;
        }

        /* Re-enable Crisp White text inside Orange/Dark Banners */
        .hero-revolution .text-white,
        .hero-revolution h1,
        .hero-revolution .text-light,
        .hero-revolution .text-muted,
        .banner-blue .text-white,
        .banner-blue h1, .banner-blue h2, .banner-blue h3, .banner-blue h4, .banner-blue h5,
        .banner-blue .text-light,
        .banner-blue .text-muted,
        .arch-blueprint-card .text-white,
        .arch-blueprint-card h1, .arch-blueprint-card h2, .arch-blueprint-card h3, .arch-blueprint-card h4, .arch-blueprint-card h5, .arch-blueprint-card h6,
        .sla-banner .text-white,
        .sla-banner h1, .sla-banner h2, .sla-banner h3, .sla-banner h4, .sla-banner h5, .sla-banner h6,
        .footer-custom .text-white,
        .footer-custom h5, .footer-custom h6,
        .footer-custom .text-light,
        .footer-custom .text-muted,
        .top-bar .text-white,
        .top-bar .text-muted,
        .badge.bg-primary,
        .btn-glow-primary,
        .btn-glow-primary .text-white {
            color: #ffffff !important;
        }
        .hero-revolution .rev-layer-desc,
        .hero-revolution .text-light,
        .arch-blueprint-card .text-light,
        .sla-banner .text-light {
            color: #fff7ed !important;
        }
        .footer-custom .text-muted {
            color: #d6d3d1 !important;
        }

        /* Form Controls on White */
        .form-control, .form-select {
            background-color: #ffffff !important;
            border: 1px solid #e7e5e4 !important;
            color: #1c1917 !important;
            border-radius: 10px;
            padding: 10px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #f97316 !important;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.2) !important;
            background-color: #ffffff !important;
            color: #1c1917 !important;
        }
        .form-control::placeholder {
            color: #a8a29e !important;
        }
        .form-label {
            color: #1c1917 !important;
        }

        /* Inner Page Hero (Vibrant Orange Gradient with Crisp White) */
        .inner-page-hero {
            background: linear-gradient(135deg, #9a3412 0%, #c2410c 45%, #f97316 100%) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
        }
        .inner-page-hero h1 {
            color: #ffffff !important;
        }
        .inner-page-hero p.section-desc {
            color: #fff7ed !important;
        }
        .inner-page-hero .badge-sub {
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.4);
            color: #ffffff;
        }
        .inner-page-hero .breadcrumb a {
            color: #ffedd5 !important;
        }

        /* Floating WhatsApp Button & Widget */
        .floating-whatsapp-container {
            position: fixed;
            bottom: 25px;
            left: 25px;
            z-index: 999;
        }
        .btn-whatsapp-float {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow: 0 6px 25px rgba(37, 211, 102, 0.45);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        .btn-whatsapp-float:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 8px 30px rgba(37, 211, 102, 0.65);
            color: #fff;
        }
        .whatsapp-popup {
            position: absolute;
            bottom: 75px;
            left: 0;
            width: 320px;
            background: #ffffff;
            border: 1px solid rgba(2, 132, 199, 0.25);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 15px 40px rgba(11, 37, 69, 0.18);
            display: none;
            animation: popupFade 0.3s ease;
        }
        .whatsapp-popup.show {
            display: block;
        }
        .whatsapp-popup h6 {
            color: #0b2545 !important;
        }
        .whatsapp-popup .text-muted {
            color: #64748b !important;
        }
        .wa-dept-btn {
            background: #f9f9f6;
            border: 1px solid rgba(2, 132, 199, 0.15);
            border-radius: 10px;
            padding: 10px 14px;
            color: #0b2545;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
            transition: all 0.2s;
            font-size: 0.88rem;
        }
        .wa-dept-btn:hover {
            background: #eef7ff;
            border-color: #0284c7;
            color: #0284c7;
            transform: translateX(4px);
        }
        .wa-dept-btn .fw-bold {
            color: #0b2545 !important;
        }

        /* Floating Live Chat Widget */
        .floating-chat-container {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 999;
        }
        .btn-chat-float {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 6px 25px rgba(249, 115, 22, 0.48);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        .btn-chat-float:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 30px rgba(234, 88, 12, 0.65);
            color: #fff;
        }
        .chat-unread-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            background: #ef4444;
            color: #fff;
            font-size: 0.72rem;
            font-weight: 700;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
        }

        /* Chat Window */
        .chat-window {
            position: absolute;
            bottom: 75px;
            right: 0;
            width: 380px;
            height: 520px;
            background: #ffffff;
            border: 1px solid rgba(2, 132, 199, 0.3);
            border-radius: 18px;
            box-shadow: 0 15px 50px rgba(11, 37, 69, 0.22);
            display: none;
            flex-direction: column;
            overflow: hidden;
            animation: popupFade 0.3s ease;
        }
        .chat-window.show {
            display: flex;
        }
        .chat-header {
            background: linear-gradient(135deg, #c2410c, #f97316);
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .chat-messages {
            flex: 1;
            padding: 18px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background: #fffaf5;
        }
        .chat-bubble {
            max-width: 82%;
            padding: 10px 14px;
            border-radius: 14px;
            font-size: 0.88rem;
            line-height: 1.45;
            word-break: break-word;
        }
        .chat-bubble.bot, .chat-bubble.agent {
            background: #ffffff;
            color: #1c1917;
            align-self: flex-start;
            border-bottom-left-radius: 3px;
            border: 1px solid #fed7aa;
            box-shadow: 0 2px 8px rgba(154, 52, 18, 0.05);
        }
        .chat-bubble.visitor {
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: #ffffff;
            align-self: flex-end;
            border-bottom-right-radius: 3px;
        }
        .chat-time {
            font-size: 0.68rem;
            opacity: 0.7;
            margin-top: 4px;
            text-align: right;
        }
        .chat-footer {
            padding: 12px 16px;
            background: #ffffff;
            border-top: 1px solid #fed7aa;
        }

        @keyframes popupFade {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Footer (Deep Warm Charcoal with Vibrant Orange Accent) */
        .footer-custom {
            background: #1c1917;
            border-top: 4px solid #f97316;
            padding: 70px 0 30px;
            font-size: 0.92rem;
            color: #e7e5e4;
        }
        .footer-custom h5, .footer-custom h6 {
            color: #ffffff !important;
        }
        .footer-custom p.text-muted {
            color: #d6d3d1 !important;
        }
        .footer-custom a {
            color: #e7e5e4;
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-custom a:hover {
            color: #fb923c;
        }
        .footer-custom .badge.bg-dark {
            background-color: #292524 !important;
            border-color: rgba(249, 115, 22, 0.4) !important;
            color: #ffedd5 !important;
        }
        /* Dynamic Theme Overrides for Gradients & Accents */
        .top-bar { background: linear-gradient(90deg, var(--theme-dark) 0%, var(--primary-dark) 50%, var(--primary) 100%) !important; }
        .brand-icon, .btn-glow-primary, .nav-link:hover, .nav-link.active, .btn-chat-float, .chat-bubble.visitor {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%) !important;
        }
        .btn-glow-primary:hover { background: linear-gradient(135deg, var(--primary-dark) 0%, var(--theme-dark) 100%) !important; }
        .btn-glow-outline { color: var(--primary); border-color: var(--primary); }
        .btn-glow-outline:hover { background: var(--primary); border-color: var(--primary); }
        .badge-sub { background: var(--accent-ice); border-color: var(--border-blue); color: var(--primary-dark); }
        .glass-card { border-color: var(--border-bone); }
        .glass-card:hover { border-color: var(--primary); }
        .glass-card::before { background: linear-gradient(90deg, var(--primary), var(--primary-dark)); }
        .inner-page-hero, .hero-revolution { background: linear-gradient(135deg, var(--theme-dark) 0%, var(--primary-dark) 48%, var(--primary) 100%) !important; }
        .rev-progress-bar { background: linear-gradient(90deg, var(--primary), var(--primary-dark)); }
        .chat-header { background: linear-gradient(135deg, var(--theme-dark), var(--primary)) !important; }
        .footer-custom { background: var(--theme-footer-bg) !important; border-top-color: var(--primary) !important; }
        .footer-custom a:hover { color: var(--primary) !important; }
    </style>

    @stack('styles')
</head>
<body>

    <!-- STICKY SITE HEADER (TOPBAR + MAIN NAVBAR) -->
    <header class="site-header-sticky">
    <!-- TOPBAR -->
    <div class="top-bar d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-4">
                <span><i class="bi bi-geo-alt-fill text-primary me-1"></i> 1321 Mane Mesac, Manleuana, Dili, Timor-Leste</span>
                <a href="mailto:info@lolucloud.tl" class="text-muted text-decoration-none hover-info"><i class="bi bi-envelope-fill text-primary me-1"></i> info@lolucloud.tl</a>
                <a href="tel:+67075025979" class="text-muted text-decoration-none hover-info"><i class="bi bi-telephone-fill text-primary me-1"></i> +670 7502 5979 / +670 8784 3386</a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <!-- Social Media Links -->
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ \App\Models\Setting::get('social_facebook', 'https://facebook.com') }}" target="_blank" rel="noopener noreferrer" class="d-flex align-items-center text-decoration-none" title="Facebook">
                        <i class="bi bi-facebook fs-6"></i>
                    </a>
                    <a href="{{ \App\Models\Setting::get('social_instagram', 'https://instagram.com') }}" target="_blank" rel="noopener noreferrer" class="d-flex align-items-center text-decoration-none" title="Instagram">
                        <i class="bi bi-instagram fs-6"></i>
                    </a>
                    <a href="{{ \App\Models\Setting::get('social_youtube', 'https://youtube.com') }}" target="_blank" rel="noopener noreferrer" class="d-flex align-items-center text-decoration-none" title="YouTube">
                        <i class="bi bi-youtube fs-6"></i>
                    </a>
                </div>

                <div class="vr bg-secondary opacity-50 my-1 mx-1"></div>

                <!-- Login Admin Button -->
                <a href="{{ route('admin.login') }}" class="btn btn-sm btn-outline-info py-0 px-2 d-flex align-items-center gap-1 rounded-pill" style="font-size: 0.78rem;" title="Login Admin Portal">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Login admin</span>
                </a>

                <!-- Language Switcher -->
                <div class="dropdown ms-2">
                    <button class="btn btn-sm dropdown-toggle text-white py-1 px-2 d-inline-flex align-items-center gap-2 rounded-pill" type="button" data-bs-toggle="dropdown" style="background: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.35); font-size: 0.78rem; font-weight: 600;">
                        <x-flag-icon :code="$currentLocale ?? 'en'" :width="18" :height="13" />
                        <span>{{ $supportedLocales[$currentLocale]['short'] ?? 'EN' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border" style="background: #ffffff; border-color: #fed7aa !important; border-radius: 12px; padding: 6px; min-width: 195px; z-index: 1060;">
                        @foreach($supportedLocales as $code => $info)
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between rounded-2 py-2 px-3 {{ $currentLocale == $code ? 'active fw-bold' : '' }}" href="{{ route('locale.switch', $code) }}" style="{{ $currentLocale == $code ? 'background: linear-gradient(135deg, #f97316, #ea580c); color: #ffffff;' : 'color: #1c1917;' }}">
                                    <span class="d-inline-flex align-items-center gap-2">
                                        <x-flag-icon :code="$code" :width="20" :height="14" />
                                        <span>{{ $info['name'] }}</span>
                                    </span>
                                    <small class="ms-2 fw-semibold" style="font-size: 0.72rem; {{ $currentLocale == $code ? 'color: #ffedd5;' : 'color: #78716c;' }}">{{ $info['short'] }}</small>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                @if($siteLogo = \App\Models\Setting::get('site_logo'))
                    @php $logoSrc = str_starts_with($siteLogo, 'http') ? $siteLogo : asset(ltrim($siteLogo, '/')); @endphp
                    <img src="{{ $logoSrc }}" alt="{{ \App\Models\Setting::get('site_title', 'Lolucloud') }}" style="height: 44px; width: auto; max-width: 160px; object-fit: contain;">
                    <div>
                        <div style="line-height: 1.15;">{{ \App\Models\Setting::get('site_title', 'LOLUCLOUD TECH') }}</div>
                        <div style="font-size: 0.64rem; color: #78716c; letter-spacing: 0.9px; font-weight: 600;">{{ \App\Models\Setting::get('site_tagline', 'ENTERPRISE IT & CLOUD') }}</div>
                    </div>
                @else
                    <div class="brand-icon">
                        <i class="bi bi-cpu-fill"></i>
                    </div>
                    <div>
                        <div>{{ \App\Models\Setting::get('site_title', 'LOLUCLOUD TECH') }}</div>
                        <div style="font-size: 0.65rem; color: #94a3b8; letter-spacing: 1px; font-weight: 500;">{{ \App\Models\Setting::get('site_tagline', 'ENTERPRISE IT & CLOUD') }}</div>
                    </div>
                @endif
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    @php
                        $navMenuItems = \App\Models\MenuItem::header()
                            ->parents()
                            ->with(['activeChildren'])
                            ->active()
                            ->orderBy('sort_order', 'asc')
                            ->get();
                    @endphp

                    @if($navMenuItems->isNotEmpty())
                        @foreach($navMenuItems as $navItem)
                            @if($navItem->activeChildren->isNotEmpty())
                                <!-- Main Menu with Submenus Dropdown -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle {{ $navItem->isActiveUrl() ? 'active' : '' }}" 
                                       href="{{ $navItem->getResolvedUrl() }}" 
                                       id="navDropdown{{ $navItem->id }}" 
                                       role="button" 
                                       data-bs-toggle="dropdown" 
                                       aria-expanded="false"
                                       target="{{ $navItem->target }}">
                                        @if($navItem->icon)<i class="{{ $navItem->icon }} me-1"></i>@endif
                                        <span>{{ $navItem->trans('title') }}</span>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-dark shadow border border-secondary" aria-labelledby="navDropdown{{ $navItem->id }}">
                                        @foreach($navItem->activeChildren as $childNav)
                                            <li>
                                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 {{ $childNav->isActiveUrl() ? 'active' : '' }}" 
                                                   href="{{ $childNav->getResolvedUrl() }}" 
                                                   target="{{ $childNav->target }}">
                                                    @if($childNav->icon)<i class="{{ $childNav->icon }} text-info"></i>@endif
                                                    <span>{{ $childNav->trans('title') }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @else
                                <!-- Single Main Menu -->
                                <li class="nav-item">
                                    <a class="nav-link {{ $navItem->isActiveUrl() ? 'active' : '' }}" 
                                       href="{{ $navItem->getResolvedUrl() }}" 
                                       target="{{ $navItem->target }}">
                                        @if($navItem->icon)<i class="{{ $navItem->icon }} me-1"></i>@endif
                                        <span>{{ $navItem->trans('title') }}</span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    @else
                        <!-- Fallback Navigation -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                {{ match($currentLocale) { 'tet' => 'Varanda', 'pt' => 'Início', 'id' => 'Beranda', default => 'Home' } }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                                {{ match($currentLocale) { 'tet' => 'Kona-ba Ami', 'pt' => 'Sobre Nós', 'id' => 'Tentang Kami', default => 'About' } }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">
                                {{ match($currentLocale) { 'tet' => 'Servisu Sira', 'pt' => 'Serviços', 'id' => 'Layanan', default => 'Services' } }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('portfolio.*') ? 'active' : '' }}" href="{{ route('portfolio.index') }}">
                                {{ match($currentLocale) { 'tet' => 'Estudu Kazu', 'pt' => 'Casos de Sucesso', 'id' => 'Studi Kasus', default => 'Case Studies' } }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('team.*') ? 'active' : '' }}" href="{{ route('team.index') }}">
                                {{ match($currentLocale) { 'tet' => 'Ekipa', 'pt' => 'Equipa', 'id' => 'Tim Kami', default => 'Team' } }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}" href="{{ route('contact.index') }}">
                                {{ match($currentLocale) { 'tet' => 'Kontaktu', 'pt' => 'Contato', 'id' => 'Kontak', default => 'Contact' } }}
                            </a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <!-- Mobile Language Switcher -->
                    <div class="dropdown d-md-none me-2">
                        <button class="btn btn-sm dropdown-toggle d-inline-flex align-items-center gap-1 rounded-pill" type="button" data-bs-toggle="dropdown" style="background: #fff7ed; border: 1px solid #fed7aa; color: #ea580c; font-weight: 600;">
                            <x-flag-icon :code="$currentLocale ?? 'en'" :width="18" :height="13" />
                            <span>{{ $supportedLocales[$currentLocale]['short'] ?? 'EN' }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border" style="background: #ffffff; border-color: #fed7aa !important; border-radius: 12px; padding: 6px;">
                            @foreach($supportedLocales as $code => $info)
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 px-3 {{ $currentLocale == $code ? 'active fw-bold' : '' }}" href="{{ route('locale.switch', $code) }}" style="{{ $currentLocale == $code ? 'background: linear-gradient(135deg, #f97316, #ea580c); color: #ffffff;' : 'color: #1c1917;' }}">
                                        <x-flag-icon :code="$code" :width="20" :height="14" />
                                        <span>{{ $info['name'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <a href="{{ route('contact.index') }}" class="btn btn-glow-primary btn-sm">
                        <i class="bi bi-chat-quote-fill me-1"></i>
                        {{ match($currentLocale) { 'tet' => 'Husu Konsultasaun', 'pt' => 'Solicitar Consulta', 'id' => 'Minta Konsultasi', default => 'Request Consultation' } }}
                    </a>
                </div>
            </div>
        </div>
    </nav>
    </header>

    <!-- CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FLOATING MULTI-DEPARTMENT WHATSAPP WIDGET -->
    <div class="floating-whatsapp-container">
        <div class="whatsapp-popup" id="whatsappPopup">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2 border-secondary">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-whatsapp text-success fs-4"></i>
                    <div>
                        <h6 class="mb-0 text-white fw-bold">WhatsApp Direct Support</h6>
                        <small class="text-muted" style="font-size: 0.75rem;">Choose a specialized division:</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" style="font-size: 0.75rem;" onclick="toggleWhatsAppPopup()"></button>
            </div>

            <!-- Department 1: Cloud & Hosting (Lolucloud) -->
            <a href="{{ route('chat.whatsapp', ['department' => 'cloud', 'lang' => $currentLocale]) }}" target="_blank" class="wa-dept-btn">
                <div class="rounded-circle bg-primary p-2 text-white"><i class="bi bi-cloud-arrow-up-fill"></i></div>
                <div>
                    <div class="fw-bold text-white">Cloud & Managed Hosting</div>
                    <small class="text-info" style="font-size: 0.75rem;">Lolucloud Infrastructure Team</small>
                </div>
            </a>

            <!-- Department 2: Cybersecurity (Lolucloud Cyber Defense) -->
            <a href="{{ route('chat.whatsapp', ['department' => 'security', 'lang' => $currentLocale]) }}" target="_blank" class="wa-dept-btn">
                <div class="rounded-circle p-2 text-white" style="background: #0284c7;"><i class="bi bi-shield-check"></i></div>
                <div>
                    <div class="fw-bold text-white">Cybersecurity & Pen-Testing</div>
                    <small class="text-info" style="font-size: 0.75rem;">Lolucloud 24/7 Threat Defense</small>
                </div>
            </a>

            <!-- Department 3: Software & ERP (Lolucloud Software) -->
            <a href="{{ route('chat.whatsapp', ['department' => 'software', 'lang' => $currentLocale]) }}" target="_blank" class="wa-dept-btn">
                <div class="rounded-circle p-2 text-white" style="background: #2563eb;"><i class="bi bi-code-slash"></i></div>
                <div>
                    <div class="fw-bold text-white">Software & IT Consulting</div>
                    <small class="text-info" style="font-size: 0.75rem;">Lolucloud Software Engineering</small>
                </div>
            </a>
        </div>

        <div class="btn-whatsapp-float" onclick="toggleWhatsAppPopup()" title="Chat via WhatsApp">
            <i class="bi bi-whatsapp"></i>
        </div>
    </div>

    <!-- FLOATING LIVE CHAT WIDGET -->
    <div class="floating-chat-container">
        <div class="chat-window" id="liveChatWindow">
            <div class="chat-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="brand-icon" style="width: 32px; height: 32px; font-size: 0.9rem;">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-white fw-bold" style="font-size: 0.95rem;">Lolucloud Live Chat</h6>
                        <small class="text-success" style="font-size: 0.75rem;"><i class="bi bi-circle-fill" style="font-size: 0.55rem;"></i> Online Specialists Standing By</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-1">
                    <a href="{{ route('chat.whatsapp', ['department' => 'general', 'lang' => $currentLocale]) }}" target="_blank" class="btn btn-sm btn-outline-success p-1" title="Switch to WhatsApp" style="font-size: 0.75rem;">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <button type="button" class="btn-close btn-close-white" style="font-size: 0.75rem;" onclick="toggleLiveChat()"></button>
                </div>
            </div>

            <!-- Messages Area -->
            <div class="chat-messages" id="chatMessagesContainer">
                <div class="text-center my-3 text-muted" style="font-size: 0.75rem;">
                    Connecting to encrypted session...
                </div>
            </div>

            <!-- Input Area -->
            <div class="chat-footer">
                <form id="liveChatForm" onsubmit="sendChatMessage(event)" class="d-flex gap-2">
                    <input type="text" id="chatInputMessage" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Type your inquiry..." required autocomplete="off">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </form>
                <div class="d-flex justify-content-between align-items-center mt-2" style="font-size: 0.72rem; color: #64748b;">
                    <span>Powered by Lolucloud Engine</span>
                    <a href="{{ route('contact.index') }}" class="text-info text-decoration-none">Full Inquiry Form &rarr;</a>
                </div>
            </div>
        </div>

        <div class="btn-chat-float" onclick="toggleLiveChat()" title="Start Live Chat">
            <i class="bi bi-chat-text-fill"></i>
            <span class="chat-unread-badge" id="chatBadge" style="display: none;">1</span>
        </div>
    </div>

    <!-- FOOTER -->
    @php
        $footerCol2Links = \App\Models\MenuItem::where('location', 'footer_col2')->where('is_active', true)->orderBy('sort_order', 'asc')->get();
        $footerCol3Links = \App\Models\MenuItem::where('location', 'footer_col3')->where('is_active', true)->orderBy('sort_order', 'asc')->get();
    @endphp
    <footer class="footer-custom" id="footer">
        <div class="container">
            <div class="row g-4 mb-5">
                <!-- Col 1: Brand & Overview -->
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        @if($footerLogo = \App\Models\Setting::get('site_logo'))
                            <img src="{{ str_starts_with($footerLogo, 'http') ? $footerLogo : asset(ltrim($footerLogo, '/')) }}" alt="{{ \App\Models\Setting::get('footer_col1_title', 'LOLUCLOUD TECH') }}" style="height: 42px; width: auto; object-fit: contain;">
                        @else
                            <div class="brand-icon" style="width: 36px; height: 36px; font-size: 1.1rem;">
                                <i class="bi bi-cpu-fill"></i>
                            </div>
                        @endif
                        <h5 class="mb-0 text-white fw-bold">{{ \App\Models\Setting::get('footer_col1_title', 'LOLUCLOUD TECH') }}</h5>
                    </div>
                    <p class="text-muted pe-lg-3" style="font-size: 0.9rem; line-height: 1.6;">
                        {{ \App\Models\Setting::get('footer_col1_desc', 'Premier enterprise technology powerhouse providing mission-critical Software Development, Cybersecurity & Penetration Testing, and Hyper-Scalable Managed Cloud Hosting across Southeast Asia and the Pacific.') }}
                    </p>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        @if($b1 = \App\Models\Setting::get('footer_col1_badge1', 'CS Networking Specialist'))
                            @if($b1Url = \App\Models\Setting::get('footer_col1_badge1_url'))
                                <a href="{{ $b1Url }}" class="badge bg-dark border border-secondary text-light text-decoration-none">{{ $b1 }}</a>
                            @else
                                <span class="badge bg-dark border border-secondary text-light">{{ $b1 }}</span>
                            @endif
                        @endif

                        @if($b2 = \App\Models\Setting::get('footer_col1_badge2', 'Salis IT Consulting'))
                            @if($b2Url = \App\Models\Setting::get('footer_col1_badge2_url'))
                                <a href="{{ $b2Url }}" class="badge bg-dark border border-secondary text-light text-decoration-none">{{ $b2 }}</a>
                            @else
                                <span class="badge bg-dark border border-secondary text-light">{{ $b2 }}</span>
                            @endif
                        @endif
                    </div>
                </div>

                <!-- Col 2: Core Solutions -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3 text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;">
                        {{ \App\Models\Setting::get('footer_col2_title', 'Core Capabilities') }}
                    </h6>
                    <ul class="list-unstyled d-flex flex-column gap-2" style="font-size: 0.88rem;">
                        @forelse($footerCol2Links as $fLink2)
                            <li>
                                <a href="{{ $fLink2->url }}" target="{{ $fLink2->target ?: '_self' }}">
                                    <i class="bi bi-chevron-right me-1 text-primary"></i> {{ $fLink2->trans('title') ?: $fLink2->title_en }}
                                </a>
                            </li>
                        @empty
                            <li><a href="{{ route('services.show', 'cloud-infrastructure-managed-hosting') }}"><i class="bi bi-chevron-right me-1 text-primary"></i> Kubernetes Cloud & Hosting</a></li>
                            <li><a href="{{ route('services.show', 'cybersecurity-penetration-testing') }}"><i class="bi bi-chevron-right me-1 text-primary"></i> Offensive Penetration Testing</a></li>
                            <li><a href="{{ route('services.show', 'enterprise-software-development') }}"><i class="bi bi-chevron-right me-1 text-primary"></i> Custom ERP & SaaS Engineering</a></li>
                            <li><a href="{{ route('services.show', 'enterprise-sdwan-network-engineering') }}"><i class="bi bi-chevron-right me-1 text-primary"></i> Fortinet & Cisco SD-WAN</a></li>
                            <li><a href="{{ route('services.show', 'it-governance-digital-transformation-consulting') }}"><i class="bi bi-chevron-right me-1 text-primary"></i> IT Governance (COBIT & ISO)</a></li>
                            <li><a href="{{ route('services.show', 'managed-soc-continuous-vulnerability-management') }}"><i class="bi bi-chevron-right me-1 text-primary"></i> 24/7 Managed SOC Defense</a></li>
                        @endforelse
                    </ul>
                </div>

                <!-- Col 3: Quick Links & Case Studies -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="text-white fw-bold mb-3 text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;">
                        {{ \App\Models\Setting::get('footer_col3_title', 'Company') }}
                    </h6>
                    <ul class="list-unstyled d-flex flex-column gap-2" style="font-size: 0.88rem;">
                        @forelse($footerCol3Links as $fLink3)
                            <li>
                                <a href="{{ $fLink3->url }}" target="{{ $fLink3->target ?: '_self' }}">
                                    @if(str_contains($fLink3->url, 'login') || str_contains($fLink3->url, 'admin'))
                                        <i class="bi bi-lock-fill me-1 text-warning"></i>
                                    @else
                                        <i class="bi bi-chevron-right me-1 text-primary"></i>
                                    @endif
                                    {{ $fLink3->trans('title') ?: $fLink3->title_en }}
                                </a>
                            </li>
                        @empty
                            <li><a href="{{ route('home') }}"><i class="bi bi-chevron-right me-1 text-primary"></i> Home</a></li>
                            <li><a href="{{ route('about') }}"><i class="bi bi-chevron-right me-1 text-primary"></i> About Startup</a></li>
                            <li><a href="{{ route('services.index') }}"><i class="bi bi-chevron-right me-1 text-primary"></i> All Services</a></li>
                            <li><a href="{{ route('portfolio.index') }}"><i class="bi bi-chevron-right me-1 text-primary"></i> Case Studies</a></li>
                            <li><a href="{{ route('team.index') }}"><i class="bi bi-chevron-right me-1 text-primary"></i> Team & Leadership</a></li>
                            <li><a href="{{ route('contact.index') }}"><i class="bi bi-chevron-right me-1 text-primary"></i> Contact & Quotes</a></li>
                            <li><a href="{{ route('admin.login') }}" target="_blank"><i class="bi bi-lock-fill me-1 text-warning"></i> Admin Portal</a></li>
                        @endforelse
                    </ul>
                </div>

                <!-- Col 4: Contact & Office -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3 text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;">
                        {{ \App\Models\Setting::get('footer_col4_title', 'Headquarters & Contact') }}
                    </h6>
                    <p class="text-muted mb-2" style="font-size: 0.88rem;">
                        <i class="bi bi-geo-alt-fill text-primary me-2"></i> {{ \App\Models\Setting::get('company_address', '1321 Mane Mesac, Manleuana, Dili, Timor-Leste') }}
                    </p>
                    <p class="text-muted mb-2" style="font-size: 0.88rem;">
                        <i class="bi bi-envelope-fill text-primary me-2"></i> 
                        <a href="mailto:{{ \App\Models\Setting::get('company_email', 'info@lolucloud.tl') }}" class="text-info text-decoration-none">
                            {{ \App\Models\Setting::get('company_email', 'info@lolucloud.tl') }}
                        </a>
                    </p>
                    <p class="text-muted mb-2" style="font-size: 0.88rem;">
                        <i class="bi bi-telephone-fill text-primary me-2"></i> 
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\Setting::get('company_phone', '+670 7502 5979')) }}" class="text-white text-decoration-none">
                            {{ \App\Models\Setting::get('company_phone', '+670 7502 5979') }}
                        </a>
                        @if($p2 = \App\Models\Setting::get('company_phone2', '+670 8784 3386'))
                            <span class="text-muted mx-1">/</span>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $p2) }}" class="text-white text-decoration-none">
                                {{ $p2 }}
                            </a>
                        @endif
                    </p>
                    @if($cWeb = \App\Models\Setting::get('company_website', 'lolucloud.tl'))
                        <p class="text-muted mb-3" style="font-size: 0.88rem;">
                            <i class="bi bi-globe2 text-warning me-2"></i> 
                            <a href="{{ \App\Models\Setting::get('company_website_url', 'https://lolucloud.tl/') }}" target="_blank" class="text-warning text-decoration-none">
                                {{ $cWeb }}
                            </a>
                        </p>
                    @endif
                    <div class="d-flex gap-2">
                        @if($fb = \App\Models\Setting::get('social_facebook', 'https://facebook.com'))
                            <a href="{{ $fb }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary text-white" title="Facebook"><i class="bi bi-facebook"></i></a>
                        @endif
                        @if($ig = \App\Models\Setting::get('social_instagram', 'https://instagram.com'))
                            <a href="{{ $ig }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary text-white" title="Instagram"><i class="bi bi-instagram"></i></a>
                        @endif
                        @if($yt = \App\Models\Setting::get('social_youtube', 'https://youtube.com'))
                            <a href="{{ $yt }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary text-white" title="YouTube"><i class="bi bi-youtube"></i></a>
                        @endif
                        @if($li = \App\Models\Setting::get('social_linkedin'))
                            <a href="{{ $li }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary text-white" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        @endif
                    </div>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <small class="text-muted">
                        {{ \App\Models\Setting::get('footer_copyright', '© ' . date('Y') . ' Lolucloud Technologies Alliance. All rights reserved.') }}
                    </small>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <small class="text-muted">
                        {{ \App\Models\Setting::get('footer_sla_text', 'ISO 27001 Ready • Tier-3 Cloud Architecture • 99.99% SLA Uptime') }}
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- LIVE CHAT & WHATSAPP INTERACTION JS -->
    <script>
        // WhatsApp Popup Toggle
        function toggleWhatsAppPopup() {
            const popup = document.getElementById('whatsappPopup');
            popup.classList.toggle('show');
            if (popup.classList.contains('show')) {
                // close live chat if open
                document.getElementById('liveChatWindow').classList.remove('show');
            }
        }

        // Live Chat Toggle & Session Init (Auto-load in background)
        let chatSessionToken = localStorage.getItem('lolucloud_chat_token') || '';
        let chatInterval = null;
        let lastFrontChatMsgCount = 0;
        let hasFrontChatInit = false;

        // Auto unlock AudioContext on first visitor interaction
        document.addEventListener('click', function unlockAudio() {
            try {
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                if (AudioContext) {
                    const ctx = new AudioContext();
                    if (ctx.state === 'suspended') ctx.resume();
                }
            } catch(e) {}
        }, { once: true });

        function toggleLiveChat() {
            const win = document.getElementById('liveChatWindow');
            win.classList.toggle('show');

            if (win.classList.contains('show')) {
                document.getElementById('whatsappPopup').classList.remove('show');
                const badge = document.getElementById('chatBadge');
                if (badge) {
                    badge.style.display = 'none';
                    badge.innerText = '0';
                }
                const toast = document.getElementById('frontChatToastPreview');
                if (toast) toast.remove();

                const container = document.getElementById('chatMessagesContainer');
                if (container) container.scrollTop = container.scrollHeight;

                if (!hasFrontChatInit) {
                    initOrPollChat(true);
                }
            }
        }

        function playFrontNotificationSound() {
            try {
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                if (!AudioContext) return;
                const ctx = new AudioContext();
                if (ctx.state === 'suspended') ctx.resume();

                const now = ctx.currentTime;

                // High Harmonic Chime for Front Visitor (E5 -> A5)
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();

                osc.type = 'sine';
                osc.frequency.setValueAtTime(659.25, now); // E5
                osc.frequency.exponentialRampToValueAtTime(880.00, now + 0.14); // A5

                gain.gain.setValueAtTime(0.35, now);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.55);

                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(now);
                osc.stop(now + 0.55);

                // Second Harmonic Shimmer (C6)
                const osc2 = ctx.createOscillator();
                const gain2 = ctx.createGain();

                osc2.type = 'triangle';
                osc2.frequency.setValueAtTime(1046.50, now + 0.08); // C6
                osc2.frequency.exponentialRampToValueAtTime(1318.51, now + 0.22); // E6

                gain2.gain.setValueAtTime(0.2, now + 0.08);
                gain2.gain.exponentialRampToValueAtTime(0.001, now + 0.65);

                osc2.connect(gain2);
                gain2.connect(ctx.destination);
                osc2.start(now + 0.08);
                osc2.stop(now + 0.65);
            } catch (e) {
                console.warn('Front audio chime error:', e);
            }
        }

        async function initOrPollChat(openAfter = false) {
            try {
                const res = await fetch('{{ route('api.chat.init') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        session_token: chatSessionToken,
                        locale: '{{ $currentLocale ?? 'en' }}'
                    })
                });

                const data = await res.json();
                if (data.status === 'success') {
                    chatSessionToken = data.session_token;
                    localStorage.setItem('lolucloud_chat_token', chatSessionToken);
                    hasFrontChatInit = true;

                    if (data.messages && data.messages.length > 0) {
                        lastFrontChatMsgCount = data.messages.length;
                        renderChatMessages(data.messages);
                    }

                    // Auto poll every 3.5 seconds in background
                    if (!chatInterval) {
                        chatInterval = setInterval(pollChatMessages, 3500);
                    }
                }
            } catch (err) {
                console.error('Chat auto-init error:', err);
            }
        }

        async function pollChatMessages() {
            if (!chatSessionToken) return;
            try {
                const res = await fetch(`{{ url('/api/chat/messages') }}/${chatSessionToken}`);
                if (!res.ok) return;
                const data = await res.json();

                if (data.status === 'success' && data.messages) {
                    if (data.messages.length > lastFrontChatMsgCount) {
                        if (lastFrontChatMsgCount > 0) {
                            const newMsgs = data.messages.slice(lastFrontChatMsgCount);
                            const incomingReplies = newMsgs.filter(m => m.sender_type !== 'visitor');

                            if (incomingReplies.length > 0) {
                                // Play chime notification sound!
                                playFrontNotificationSound();

                                const win = document.getElementById('liveChatWindow');
                                if (!win || !win.classList.contains('show')) {
                                    // Update unread floating badge
                                    const badge = document.getElementById('chatBadge');
                                    if (badge) {
                                        badge.style.display = 'flex';
                                        badge.innerText = (parseInt(badge.innerText || '0') || 0) + incomingReplies.length;
                                    }

                                    // Display preview toast
                                    const latest = incomingReplies[incomingReplies.length - 1];
                                    showFrontChatToast(latest.sender_name || 'Admin Support', latest.message);
                                }
                            }
                        }
                        lastFrontChatMsgCount = data.messages.length;
                    }
                    renderChatMessages(data.messages);
                }
            } catch (err) {
                console.warn('Chat poll error:', err);
            }
        }

        function showFrontChatToast(sender, message) {
            const existing = document.getElementById('frontChatToastPreview');
            if (existing) existing.remove();

            const toast = document.createElement('div');
            toast.id = 'frontChatToastPreview';
            toast.style.cssText = 'position: fixed; bottom: 95px; right: 25px; z-index: 9999; max-width: 320px; background: #ffffff; border: 1px solid rgba(2, 132, 199, 0.3); border-radius: 14px; box-shadow: 0 10px 30px rgba(11, 37, 69, 0.2); padding: 12px 16px; cursor: pointer; animation: popupFade 0.3s ease;';
            toast.innerHTML = `
                <div class="d-flex align-items-start gap-2">
                    <div class="rounded-circle bg-primary p-2 text-white" style="font-size: 0.8rem; line-height: 1;"><i class="bi bi-chat-dots-fill"></i></div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-bold small" style="color: #0b2545;">${sender}</div>
                        <div class="text-truncate small text-muted">${message}</div>
                    </div>
                    <button type="button" class="btn-close" style="font-size: 0.65rem;" onclick="event.stopPropagation(); this.parentElement.parentElement.remove();"></button>
                </div>
            `;
            toast.onclick = function() {
                toggleLiveChat();
                toast.remove();
            };
            document.body.appendChild(toast);
            setTimeout(() => { if (toast.parentElement) toast.remove(); }, 8000);
        }

        function renderChatMessages(messages) {
            const container = document.getElementById('chatMessagesContainer');
            if (!messages || messages.length === 0) return;

            let html = '';
            messages.forEach(msg => {
                const isVisitor = msg.sender_type === 'visitor';
                const bubbleClass = isVisitor ? 'visitor' : (msg.sender_type === 'bot' ? 'bot' : 'agent');
                const senderName = isVisitor ? 'You' : (msg.sender_name || 'Support');

                html += `
                    <div class="chat-bubble ${bubbleClass}">
                        <div class="fw-bold" style="font-size: 0.75rem; color: ${isVisitor ? '#e0f2fe' : '#38bdf8'}; margin-bottom: 3px;">
                            ${senderName}
                        </div>
                        <div>${msg.message}</div>
                        <div class="chat-time">${msg.created_at}</div>
                    </div>
                `;
            });

            container.innerHTML = html;
            container.scrollTop = container.scrollHeight;
        }

        async function sendChatMessage(e) {
            e.preventDefault();
            const input = document.getElementById('chatInputMessage');
            const message = input.value.trim();
            if (!message) return;

            input.value = '';

            try {
                const res = await fetch('{{ route('api.chat.send') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        session_token: chatSessionToken,
                        message: message
                    })
                });

                const data = await res.json();
                if (data.status === 'success') {
                    pollChatMessages();
                }
            } catch (err) {
                console.error('Failed to send message:', err);
            }
        }

        // Auto-load and start background sync on frontpage load
        document.addEventListener('DOMContentLoaded', function () {
            setTimeout(() => {
                initOrPollChat(false);
            }, 1200);
        });
    </script>

    @stack('scripts')
</body>
</html>
