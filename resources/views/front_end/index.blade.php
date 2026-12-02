<!DOCTYPE html>
<html lang="en">
<head>
    @yield('seoMeta')
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Primary SEO Meta Tags -->
    <title>Custom Software, SaaS & AI Development | Ather Digital Hub</title>
    <meta name="description" content="Ather Digital Hub builds custom software, SaaS products, web and mobile apps, and AI agents for growing businesses in the USA, UK, UAE and Pakistan.">
    <link rel="canonical" href="{{ url('/') }}">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="Custom Software, SaaS & AI Development | Ather Digital Hub">
    <meta property="og:description" content="We build custom software, SaaS products, web and mobile apps, and AI agents for growing businesses.">
    <meta property="og:image" content="{{ URL::asset('img/logo.png') }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Custom Software, SaaS & AI Development | Ather Digital Hub">
    <meta name="twitter:description" content="Custom software, SaaS, web and mobile applications, and practical AI agents for growing businesses.">
    <meta name="twitter:image" content="{{ URL::asset('img/logo.png') }}">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"></noscript>
    
    <link rel="preload" href="{{ asset('admin_assets/plugins/global/fonts/fa-solid-900.woff2') }}" as="font" type="font/woff2" crossorigin>
    
    <style>
        @font-face { font-family: 'Font Awesome 5 Free'; font-style: normal; font-weight: 900; font-display: swap; src: url("{{ asset('admin_assets/plugins/global/fonts/fa-solid-900.woff2') }}") format('woff2'); }
        @font-face { font-family: 'Font Awesome 5 Brands'; font-style: normal; font-weight: 400; font-display: swap; src: url("{{ asset('admin_assets/plugins/global/fonts/fa-brands-400.woff2') }}") format('woff2'); }
        .fa, .fas, .fab { display: inline-block; font-style: normal; font-variant: normal; line-height: 1; text-rendering: auto; -webkit-font-smoothing: antialiased; }
        .fas, .fa { font-family: 'Font Awesome 5 Free'; font-weight: 900; }
        .fab { font-family: 'Font Awesome 5 Brands'; font-weight: 400; }
        .fa-arrow-left:before { content: "\f060"; }
        .fa-arrow-right:before { content: "\f061"; }
        .fa-aws:before { content: "\f375"; }
        .fa-brain:before { content: "\f5dc"; }
        .fa-chart-line:before { content: "\f201"; }
        .fa-check:before { content: "\f00c"; }
        .fa-check-circle:before { content: "\f058"; }
        .fa-clipboard-list:before { content: "\f46d"; }
        .fa-cloud:before { content: "\f0c2"; }
        .fa-cloud-upload-alt:before { content: "\f382"; }
        .fa-code:before { content: "\f121"; }
        .fa-compass:before { content: "\f14e"; }
        .fa-cubes:before { content: "\f1b3"; }
        .fa-database:before { content: "\f1c0"; }
        .fa-docker:before { content: "\f395"; }
        .fa-drafting-compass:before { content: "\f568"; }
        .fa-envelope:before { content: "\f0e0"; }
        .fa-globe:before { content: "\f0ac"; }
        .fa-google:before { content: "\f1a0"; }
        .fa-headset:before { content: "\f590"; }
        .fa-laptop-code:before { content: "\f5fc"; }
        .fa-laravel:before { content: "\f3bd"; }
        .fa-linux:before { content: "\f17c"; }
        .fa-memory:before { content: "\f538"; }
        .fa-microsoft:before { content: "\f3ca"; }
        .fa-mobile:before { content: "\f10b"; }
        .fa-mobile-alt:before { content: "\f3cd"; }
        .fa-node-js:before { content: "\f3d3"; }
        .fa-paper-plane:before { content: "\f1d8"; }
        .fa-phone-alt:before { content: "\f879"; }
        .fa-php:before { content: "\f457"; }
        .fa-quote-left:before { content: "\f10d"; }
        .fa-react:before { content: "\f41b"; }
        .fa-robot:before { content: "\f544"; }
        .fa-rocket:before { content: "\f135"; }
        .fa-server:before { content: "\f233"; }
        .fa-shield-alt:before { content: "\f3ed"; }
        .fa-star:before { content: "\f005"; }
        .fa-user:before { content: "\f007"; }
        .fa-users:before { content: "\f0c0"; }
        .fa-vial:before { content: "\f492"; }
        .fa-vuejs:before { content: "\f41f"; }
        .fa-window-maximize:before { content: "\f2d0"; }
        :root {
            --bg-main: #050505;
            --bg-sec: #111111;
            --bg-card: #181818;
            --gold-premium: #D4AF37;
            --gold-light: #F5E6A5;
            --text-white: #FFFFFF;
            --text-grey: #BFBFBF;
            --glass-bg: rgba(24, 24, 24, 0.6);
            --glass-border: rgba(212, 175, 55, 0.15);
            --gold-glow: 0 0 20px rgba(212, 175, 55, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-grey);
            overflow-x: hidden;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6 {
            color: var(--text-white);
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.2;
        }

        a {
            text-decoration: none;
            transition: all 0.3s ease;
        }

        /* Utility */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 5%;
        }

        .section {
            padding: 120px 0;
            position: relative;
        }

        .text-center { text-align: center; }
        .text-gold { color: var(--gold-premium); }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mb-5 { margin-bottom: 3rem; }
        
        .section-title {
            font-size: clamp(2rem, 6vw, 3.5rem);
            margin-bottom: 1.5rem;
        }

        .section-subtitle {
            font-size: 1.15rem;
            color: var(--text-grey);
            max-width: 700px;
            margin: 0 auto 4rem auto;
            line-height: 1.8;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 16px 36px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1.05rem;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-gold {
            background: linear-gradient(135deg, var(--gold-light), var(--gold-premium));
            color: var(--bg-main);
            border: none;
            box-shadow: var(--gold-glow);
        }

        .btn-gold::after {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 50%; height: 100%;
            background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%);
            transform: skewX(-25deg);
            transition: all 0.7s ease;
        }

        .btn-gold:hover::after {
            left: 150%;
        }

        .btn-gold:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 30px rgba(212, 175, 55, 0.35);
        }

        .btn-outline {
            background: transparent;
            color: var(--text-white);
            border: 1px solid var(--glass-border);
        }

        .btn-outline:hover {
            border-color: var(--gold-premium);
            color: var(--gold-premium);
            background: rgba(212, 175, 55, 0.05);
            transform: translateY(-2px);
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 25px 0;
            z-index: 1000;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            background: transparent;
        }

        .navbar.scrolled {
            background: rgba(5, 5, 5, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 15px 0;
            border-bottom: 1px solid var(--glass-border);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-logo img {
            height: 42px;
            width: auto;
            filter: brightness(0) invert(1);
            transition: transform 0.3s ease;
        }

        .nav-logo:hover img {
            transform: scale(1.05);
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
        }

        .nav-link {
            color: var(--text-grey);
            font-weight: 500;
            font-size: 0.95rem;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0%;
            height: 2px;
            background: var(--gold-premium);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after, .nav-link.active::after {
            width: 100%;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--text-white);
        }

        /* Scroll Animations */
        .reveal-up {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .reveal-up.active {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-scale {
            opacity: 0;
            transform: scale(0.9);
            transition: all 0.8s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .reveal-scale.active {
            opacity: 1;
            transform: scale(1);
        }
        
        /* Delays */
        .delay-100 { transition-delay: 100ms; }
        .delay-200 { transition-delay: 200ms; }
        .delay-300 { transition-delay: 300ms; }
        .delay-400 { transition-delay: 400ms; }
        .delay-500 { transition-delay: 500ms; }

        /* Hero */
        .hero {
            min-height: min(860px, 100vh);
            display: flex;
            align-items: center;
            position: relative;
            padding: 120px 0 64px;
            background: radial-gradient(circle at 70% 30%, #1a1a1a 0%, var(--bg-main) 70%);
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg"><path d="M0 0h40v40H0V0zm1 1h38v38H1V1z" fill="%23D4AF37" fill-opacity="0.03" fill-rule="evenodd"/></svg>');
            pointer-events: none;
            z-index: 1;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 2.5rem;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: clamp(3.1rem, 4.2vw, 4.25rem);
            margin-bottom: 1.25rem;
            color: var(--text-white);
            -webkit-text-fill-color: var(--text-white);
            line-height: 1.08;
        }

        .hero-title span {
            color: var(--gold-premium);
            -webkit-text-fill-color: var(--gold-premium);
        }

        .hero-desc {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            max-width: 95%;
            line-height: 1.7;
            color: #d1d1d1;
        }

        .hero-btns {
            display: flex;
            gap: 1.2rem;
        }

        /* Stats */
        .stats {
            background: var(--bg-sec);
            padding: 80px 0;
            border-top: 1px solid var(--glass-border);
            border-bottom: 1px solid var(--glass-border);
            position: relative;
            z-index: 2;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            text-align: center;
        }

        .stat-item i {
            font-size: 2.5rem;
            color: var(--gold-premium);
            margin-bottom: 1.2rem;
        }

        .stat-num {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--text-white);
            margin-bottom: 0.5rem;
            letter-spacing: -2px;
        }

        .stat-stars { color: var(--gold-premium); font-size: .9rem; letter-spacing: 3px; margin: -.15rem 0 .45rem; }
        .stat-item p { color: var(--text-grey); }

        .sdlc-grid { display: grid; grid-template-columns: 1fr; gap: 1.4rem; max-width: 980px; margin: 0 auto; }
        .sdlc-card { position: relative; display: flex; align-items: center; gap: 1.25rem; width: 88%; height: 190px; padding: 1.25rem 1.75rem; border: 1px solid rgba(212,175,55,.48); border-radius: 999px; background: linear-gradient(110deg, rgba(31,31,31,.98), rgba(16,16,16,.98)); box-shadow: 0 10px 28px rgba(0,0,0,.24); }
        .sdlc-card:nth-child(even) { justify-self: end; flex-direction: row-reverse; text-align: right; }
        .sdlc-card:not(:last-child)::after { content: '\f063'; font-family: 'Font Awesome 5 Free'; font-weight: 900; position: absolute; bottom: -1.2rem; right: 16%; z-index: 1; color: var(--gold-premium); font-size: 1rem; }
        .sdlc-card:nth-child(even):not(:last-child)::after { right: auto; left: 16%; }
        .sdlc-step { display: grid; place-items: center; gap: .3rem; flex: 0 0 5rem; width: 5rem; height: 5rem; border: 2px solid rgba(212,175,55,.7); border-radius: 50%; background: rgba(212,175,55,.1); color: var(--gold-light); }
        .sdlc-step > span { font-size: 1.25rem; line-height: 1; font-weight: 800; }
        .sdlc-step i { color: var(--gold-premium); font-size: 1rem; }
        .sdlc-copy { min-width: 0; flex: 1; }
        .sdlc-card h3 { color: var(--text-white); font-size: 1.15rem; margin: 0 0 .5rem; }
        .sdlc-card p { color: var(--text-grey); font-size: .9rem; line-height: 1.5; margin: 0; }

        .home-blog-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.5rem; }
        .home-blog-card { display: flex; flex-direction: column; overflow: hidden; border: 1px solid var(--glass-border); border-radius: 20px; background: var(--glass-bg); color: var(--text-grey); }
        .home-blog-card:hover { transform: translateY(-6px); border-color: rgba(212,175,55,.55); }
        .home-blog-image { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; background: var(--bg-sec); }
        .home-blog-content { padding: 1.5rem; }
        .home-blog-date { color: var(--gold-premium); font-size: .82rem; margin-bottom: .5rem; }
        .home-blog-title { color: var(--text-white); font-size: 1.2rem; margin-bottom: .65rem; }
        .home-blog-excerpt { font-size: .95rem; line-height: 1.65; }
        .home-blog-link { color: var(--gold-light); font-weight: 600; margin-top: 1rem; display: inline-block; }

        /* Services */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2.5rem;
        }

        .service-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 400px;
            cursor: pointer;
        }

        .service-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at top right, rgba(212, 175, 55, 0.15), transparent 70%);
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .service-card:hover {
            transform: translateY(-8px);
            border-color: rgba(212, 175, 55, 0.5);
            box-shadow: 0 25px 50px rgba(0,0,0,0.6), 0 0 30px rgba(212,175,55,0.15);
            background: rgba(24, 24, 24, 0.8);
        }

        .service-card:hover::after { opacity: 1; }

        .service-icon {
            width: 70px;
            height: 70px;
            background: rgba(212, 175, 55, 0.1);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold-premium);
            font-size: 1.8rem;
            margin-bottom: 1.25rem;
            border: 1px solid var(--glass-border);
            transition: transform 0.5s ease;
        }

        .service-card:hover .service-icon {
            transform: scale(1.1) rotate(5deg);
            background: rgba(212, 175, 55, 0.2);
        }

        .service-title {
            font-size: 1.4rem;
            margin-bottom: .65rem;
            transition: color 0.3s ease;
        }

        .service-card:hover .service-title {
            color: var(--gold-light);
        }

        .service-desc {
            font-size: 1rem;
            margin-bottom: .75rem;
            flex: 0 0 auto;
            color: #aaa;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
            overflow: hidden;
        }
        
        .service-link {
            color: var(--gold-premium);
            font-weight: 600;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-top: auto;
            z-index: 2;
        }

        .service-link i {
            transition: transform 0.3s ease;
        }

        .service-card:hover .service-link i {
            transform: translateX(8px);
        }

        /* Tech */
        .tech-bg { background: var(--bg-sec); }
        .moving-slider { overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; -ms-overflow-style: none; scroll-behavior: smooth; }
        .moving-slider::-webkit-scrollbar { display: none; }
        .slider-controls { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.25rem; }
        .slider-controls button { width: 46px; height: 46px; border-radius: 50%; border: 1px solid var(--glass-border); background: var(--bg-card); color: var(--gold-light); cursor: pointer; }
        .slider-controls button:hover { border-color: var(--gold-premium); background: rgba(212,175,55,.12); }
        .service-slider { width: 100%; padding: 1.5rem .5rem; margin: -1.5rem -.5rem; }
        .service-slider .services-grid { display: flex; gap: 1.5rem; width: 100%; min-width: 0; }
        .service-slider .services-grid > .service-card { flex: 0 0 calc((100% - 3rem) / 3); scroll-snap-align: start; }
        .tech-slider { width: 100%; padding: 1.5rem .5rem; margin: -1.5rem -.5rem; overflow: hidden; scroll-snap-type: none; }
        .tech-grid {
            display: flex;
            gap: 1.5rem;
            width: max-content;
            min-width: 100%;
            will-change: transform;
        }
        .tech-group { display: flex; flex: 0 0 auto; gap: 1.5rem; }
        .tech-card {
            flex: 0 0 calc((min(1400px, 100vw - 3rem) - 10.5rem) / 8);
            height: 145px;
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 2rem 1rem;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            cursor: pointer;
        }
        .tech-card:hover {
            transform: translateY(-8px) scale(1.05);
            border-color: var(--gold-premium);
            background: rgba(212, 175, 55, 0.08);
            box-shadow: 0 15px 30px rgba(0,0,0,0.4);
        }
        .tech-card i, .tech-card span {
            font-size: 2rem;
            color: var(--text-white);
            display: block;
            margin-bottom: 0.8rem;
            transition: color 0.3s ease;
        }
        .tech-card:hover i { color: var(--gold-premium); }
        .tech-card p {
            font-size: 0.9rem;
            font-weight: 600;
            margin: 0;
            color: var(--text-grey);
            transition: color 0.3s ease;
        }
        .tech-card:hover p { color: var(--text-white); }
        .tech-card { scroll-snap-align: start; }
        .ai-about-panel { position: relative; overflow: hidden; padding: clamp(2rem, 5vw, 4rem); border: 1px solid var(--glass-border); border-radius: 28px; background: radial-gradient(circle at 85% 15%, rgba(212,175,55,.16), transparent 36%), linear-gradient(135deg, #171717, #0b0b0b); }
        .ai-about-grid { display: grid; grid-template-columns: 1.2fr .8fr; align-items: center; gap: 3rem; }
        .ai-about-copy { max-width: 760px; }
        .ai-about-copy p { color: #ccc; font-size: 1.08rem; line-height: 1.8; margin: 1rem 0; }
        .ai-about-points { display: grid; gap: 1rem; }
        .ai-about-point { display: flex; align-items: center; gap: 1rem; padding: 1.1rem 1.25rem; border: 1px solid var(--glass-border); border-radius: 16px; background: rgba(255,255,255,.035); color: var(--text-white); font-weight: 600; }
        .ai-about-point i { color: var(--gold-premium); font-size: 1.2rem; }

        /* Split Layout */
        .split-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6rem;
            align-items: center;
        }
        
        .feature-list {
            list-style: none;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: var(--text-white);
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .feature-item i {
            color: var(--gold-premium);
            background: rgba(212, 175, 55, 0.1);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        /* Portfolio */
        .portfolio-grid {
            display: flex;
            gap: 1.5rem;
        }
        .product-slider { overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; -ms-overflow-style: none; }
        .product-slider::-webkit-scrollbar { display: none; }
        .product-slider-controls { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.25rem; }
        .product-slider-controls button { width: 46px; height: 46px; border-radius: 50%; border: 1px solid var(--glass-border); background: var(--bg-card); color: var(--gold-light); cursor: pointer; }
        .product-slider-controls button:hover { border-color: var(--gold-premium); background: rgba(212,175,55,.12); }
        .portfolio-card {
            flex: 0 0 calc(50% - .75rem);
            display: flex;
            flex-direction: column;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid var(--glass-border);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            scroll-snap-align: start;
        }
        .portfolio-img {
            width: 100%;
            aspect-ratio: 16 / 9;
            flex: 0 0 auto;
            object-fit: cover;
            background: linear-gradient(135deg, var(--bg-sec) 0%, #1a1a1a 100%);
        }

        .portfolio-overlay {
            padding: 1.5rem;
            opacity: 1;
            background: var(--bg-card);
        }
        .portfolio-title { font-size: 1.4rem; margin-bottom: .55rem; color: #fff;}
        .portfolio-desc { color: var(--text-grey); font-size: .95rem; line-height: 1.65; margin-bottom: .9rem; }
        .portfolio-tag { 
            color: var(--gold-premium); 
            font-size: 0.9rem; 
            text-transform: uppercase; 
            letter-spacing: 3px;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: block;
        }

        /* Contact & Footer */
        .contact-form {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 4rem;
            border-radius: 30px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            box-shadow: 0 30px 60px rgba(0,0,0,0.4);
        }
        .form-group { margin-bottom: 2rem; position: relative; }

        .booking-field {
            display: block;
            width: 100%;
            margin-bottom: 1rem;
            color: var(--text-white);
            font-size: .95rem;
            font-weight: 600;
        }

        .booking-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .booking-field .form-control { margin-top: .55rem; }
        .budget-input { position: relative; margin-top: .55rem; }
        .budget-input span { position: absolute; z-index: 1; left: 1.2rem; top: 50%; transform: translateY(-50%); color: var(--gold-light); }
        .budget-input input { padding-left: 2.4rem; }
        .word-count { margin-top: .6rem; text-align: right; font-size: .85rem; color: #999; }
        .word-count.is-over-limit { color: #ff8e8e; }
        .turnstile-notice { margin-bottom: 1.5rem; color: #ffcf70; }
        .turnstile-notice a { color: var(--gold-light); text-decoration: underline; }
        
        .form-control {
            width: 100%;
            background: rgba(0,0,0,0.5);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 1.2rem 1.5rem;
            color: var(--text-white);
            font-size: 1.05rem;
            transition: all 0.3s ease;
        }
        
        .form-control::placeholder {
            color: #666;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--gold-premium);
            background: rgba(0,0,0,0.8);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.15);
            transform: translateY(-2px);
        }
        
        .footer {
            background: #000;
            padding: 100px 0 40px;
            border-top: 1px solid var(--glass-border);
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 4rem;
            margin-bottom: 4rem;
        }
        .footer-logo { width: auto; height: 45px; margin-bottom: 2rem; filter: brightness(0) invert(1); }
        .footer-title { color: var(--text-white); font-size: 1.3rem; margin-bottom: 2rem; font-weight: 700; }
        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 1rem; }
        .footer-links a { color: var(--text-grey); transition: color 0.3s ease; font-size: 1.05rem; }
        .footer-links a:hover { color: var(--gold-premium); padding-left: 5px; }
        
        /* Floating 3D Elements Placeholder */
        .hero-visual {
            position: relative;
            width: 100%;
            height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Central glow */
        .hero-visual::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(212, 175, 55, 0.15);
            filter: blur(100px);
            border-radius: 50%;
            z-index: 0;
            animation: pulse-glow 4s ease-in-out infinite alternate;
        }

        @keyframes pulse-glow {
            0% { transform: scale(0.8); opacity: 0.5; }
            100% { transform: scale(1.2); opacity: 1; }
        }

        .glass-panel {
            position: absolute;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 30px;
            animation: float 6s ease-in-out infinite;
            box-shadow: 0 30px 60px rgba(0,0,0,0.3), inset 0 0 20px rgba(255,255,255,0.02);
        }
        .panel-1 { width: 380px; height: 400px; right: 5%; z-index: 2; border-color: rgba(212, 175, 55, 0.4); display: flex; flex-direction: column; justify-content: center; padding: 40px; background: rgba(24, 24, 24, 0.4); }
        .panel-2 { width: 320px; height: 140px; right: 50%; top: 10%; z-index: 3; animation-delay: -2s; background: rgba(0,0,0,0.85); border-color: rgba(212, 175, 55, 0.3); display: flex; align-items: center; }
        .panel-3 { width: 220px; height: 220px; right: 40%; bottom: 0%; z-index: 4; animation-delay: -4s; display: flex; align-items: center; justify-content: center; flex-direction: column; background: rgba(0,0,0,0.7); backdrop-filter: blur(15px); border-color: rgba(212, 175, 55, 0.2); }
        
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-25px) rotate(1deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        /* Timeline */
        .timeline {
            position: relative;
            max-width: 900px;
            margin: 0 auto;
        }
        .timeline::before {
            content: '';
            position: absolute;
            width: 2px;
            background: linear-gradient(to bottom, transparent, var(--gold-premium), transparent);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -1px;
        }
        .timeline-item {
            padding: 50px 0;
            position: relative;
            width: 50%;
        }
        .timeline-item:nth-child(odd) {
            left: 0;
            padding-right: 60px;
            text-align: right;
        }
        .timeline-item:nth-child(even) {
            left: 50%;
            padding-left: 60px;
        }
        .timeline-dot {
            position: absolute;
            width: 24px;
            height: 24px;
            background: var(--bg-main);
            border: 4px solid var(--gold-premium);
            border-radius: 50%;
            top: 60px;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.5);
            z-index: 2;
        }
        .timeline-item:nth-child(odd) .timeline-dot { right: -12px; }
        .timeline-item:nth-child(even) .timeline-dot { left: -12px; }
        
        .timeline-content {
            background: var(--glass-bg);
            padding: 2.5rem;
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            transition: all 0.4s ease;
            backdrop-filter: blur(10px);
        }
        .timeline-content:hover {
            border-color: var(--gold-premium);
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }
        .timeline-content h3 { color: var(--gold-premium); margin-bottom: 1rem; font-size: 1.5rem; }

        /* Responsive */
        @media (max-width: 1024px) {
            .services-grid { grid-template-columns: repeat(2, 1fr); }
            .service-slider .services-grid { display: flex; }
            .service-slider .services-grid > .service-card { flex-basis: calc((100% - 1.5rem) / 2); }
            .tech-card { flex-basis: calc((100% - 4.5rem) / 4); }
            .ai-about-grid { grid-template-columns: 1fr; gap: 2rem; }
            .hero-title { font-size: 4rem; }
            .hero-grid { grid-template-columns: 1fr; gap: 2rem; }
            .hero-visual { height: 400px; margin-top: 2rem; }
            .panel-1 { right: auto; left: 50%; transform: translateX(-50%); }
            .panel-2 { right: auto; left: 20%; }
        }
        @media (max-width: 768px) {
            .services-grid { grid-template-columns: 1fr; }
            .service-slider .services-grid { display: flex; }
            .hero-grid, .split-grid { grid-template-columns: 1fr; gap: 1.75rem; }
            .portfolio-grid { gap: 1rem; }
            .service-slider .services-grid > .service-card { flex-basis: 86%; }
            .tech-card { flex-basis: calc((100vw - 4.5rem) / 2.2); }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr; gap: 2.5rem;}
            .nav-links { display: none; }
            .navbar { padding: 12px 0; background: rgba(5,5,5,.92); backdrop-filter: blur(12px); }
            .navbar.scrolled { padding: 10px 0; }
            .nav-container { justify-content: flex-start; }
            .nav-logo img { height: 36px; }
            .d-none-mobile { display: none !important; }
            .section { padding: 72px 0; }
            .section-title { font-size: clamp(2rem, 8vw, 3rem); margin-bottom: 1rem; overflow-wrap: anywhere; }
            .section-subtitle { font-size: 1rem; line-height: 1.65; margin-bottom: 2rem; }
            .hero { min-height: auto; padding: 100px 0 36px; }
            .hero-grid { gap: 1rem; }
            .hero-title { font-size: clamp(2.1rem, 10vw, 2.8rem); margin-bottom: 1rem; }
            .hero-desc { max-width: 100%; font-size: 1rem; margin-bottom: 1.25rem; }
            .hero-btns { flex-wrap: wrap; gap: .75rem; }
            .btn { padding: 12px 18px; font-size: .95rem; }
            .hero-visual { height: 290px; margin: .5rem 0 0; overflow: hidden; }
            .hero-visual::before { width: 180px; height: 180px; filter: blur(70px); }
            .panel-1 { width: min(100%, 320px); height: 250px; padding: 1.25rem; left: 50%; right: auto; transform: translateX(-50%); animation: none; border-radius: 22px; }
            .panel-2, .panel-3 { display: none; }
            .feature-list { grid-template-columns: 1fr; gap: .9rem; margin-top: 1.25rem; }
            .feature-item { font-size: 1rem; gap: .75rem; }
            .timeline::before { left: 30px; }
            .timeline-item { width: 100%; padding-left: 80px !important; padding-right: 0 !important; left: 0 !important; text-align: left !important; }
            .timeline-dot { left: 18px !important; }
            .contact-form { padding: 1.25rem; border-radius: 22px; }
            .booking-row { grid-template-columns: 1fr; }
            .sdlc-card { width: 100%; height: 220px; padding: 1rem; border-radius: 28px; gap: .8rem; }
            .sdlc-card:nth-child(even) { flex-direction: row; text-align: left; }
            .sdlc-card:not(:last-child)::after, .sdlc-card:nth-child(even):not(:last-child)::after { right: 50%; left: auto; bottom: -1.2rem; transform: translateX(50%); }
            .sdlc-step { flex-basis: 3.75rem; width: 3.75rem; height: 3.75rem; }
            .sdlc-step > span { font-size: 1rem; }
            .sdlc-step i { font-size: .85rem; }
            .sdlc-card h3 { font-size: 1.03rem; }
            .sdlc-card p { font-size: .88rem; }
            .service-card { height: 380px; padding: 2rem 1.5rem; }
            .home-blog-grid { grid-template-columns: 1fr; }
            .portfolio-card { flex-basis: calc(50% - .5rem); }
            .portfolio-overlay { padding: 1rem; }
            .portfolio-title { font-size: 1.1rem; }
            .portfolio-tag { font-size: .7rem; letter-spacing: 1px; }
            .portfolio-overlay .btn { display: none; }
        }
        @media (max-width: 480px) {
            .container { padding-right: 1rem; padding-left: 1rem; }
            .section { padding: 56px 0; }
            .section-title { font-size: clamp(1.9rem, 8.5vw, 2.45rem); }
            .section-subtitle { margin-bottom: 1.5rem; }
            .hero-title { font-size: clamp(2rem, 10vw, 2.5rem); }
            .hero-btns .btn { flex: 1 1 auto; }
            .ai-about-panel { padding: 1.25rem; border-radius: 20px; }
            .ai-about-grid { gap: 1.25rem; }
            .ai-about-copy p { font-size: .98rem; line-height: 1.65; }
            .ai-about-point { padding: .85rem; gap: .7rem; font-size: .9rem; }
            .service-slider .services-grid > .service-card { flex-basis: 100%; }
            .service-card { height: 360px; padding: 1.75rem 1.25rem; }
            .service-icon { margin-bottom: 1rem; }
            .service-title { font-size: 1.2rem; }
            .tech-card { flex-basis: calc((100vw - 3.5rem) / 2.1); height: 128px; padding: 1.25rem .65rem; }
            .tech-card i, .tech-card span { font-size: 1.6rem; }
            .portfolio-card { flex-basis: 88%; }
            .portfolio-title { font-size: 1.2rem; }
            .portfolio-desc { font-size: .9rem; }
            .contact-form { padding: 1rem; }
            .footer { padding: 64px 0 32px; }
            .footer-grid { gap: 1.75rem; margin-bottom: 2rem; }
            .footer-title { margin-bottom: .85rem; }
        }
        @media (max-width: 360px) {
            .hero-btns { flex-direction: column; }
            .hero-btns .btn { width: 100%; }
            .sdlc-card { height: 235px; }
        }
    </style>
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-62XFM2N3Q0"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-62XFM2N3Q0');
</script>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="container nav-container">
            <a href="/" class="nav-logo">
                <img src="{{ URL::asset('img/logo-180.webp') }}" alt="Ather Digital Hub" width="80" height="43" decoding="async">
            </a>
            <div class="nav-links">
                <a href="#home" class="nav-link active">Home</a>
                <a href="{{ route('services.index') }}" class="nav-link">Services</a>
                <a href="#sdlc" class="nav-link">Our Process</a>
                <a href="#portfolio" class="nav-link">Portfolio</a>
                <a href="#technologies" class="nav-link">Technologies</a>
                <a href="{{ url('/') }}#about" class="nav-link">About</a>
                <a href="{{ route('blog.index') }}" class="nav-link">Blog</a>
            </div>
            <a href="#contact" class="btn btn-gold d-none-mobile" style="padding: 12px 28px;">Get Consultation</a>
        </div>
    </nav>

    <main id="main-content">
    <!-- Hero -->
    <section class="hero" id="home">
        <div class="container hero-grid">
            <div class="hero-content">
                <h1 class="hero-title">Custom Software<br><span>SaaS &amp; AI Products</span><br>for Your Business</h1>
                <p class="hero-desc">We plan and build SaaS platforms, custom web and mobile applications, and AI agents around real business needs. Work with a product development team serving clients in the USA, UK, UAE and Pakistan.</p>
                <div class="hero-btns">
                    <a href="#contact" class="btn btn-gold">Start Your Project</a>
                    <a href="#portfolio" class="btn btn-outline">View Portfolio</a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="glass-panel panel-1">
                    <i class="fas fa-shield-alt text-gold" style="font-size: 3.5rem; margin-bottom: 25px;"></i>
                    <h2 style="font-size: 1.5rem; margin-bottom: 20px;">Thoughtful Engineering</h2>
                    
                    <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:0.95rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 12px; width: 100%;">
                        <span style="color: #aaa;">Encryption</span>
                        <span class="text-gold" style="font-weight:600;">Secure design</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:0.95rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 12px; width: 100%;">
                        <span style="color: #aaa;">Data Protocol</span>
                        <span class="text-gold" style="font-weight:600;">Privacy aware</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:0.95rem; width: 100%;">
                        <span style="color: #aaa;">Threat Scans</span>
                        <span class="text-gold" style="font-weight:600;">Reviewed delivery</span>
                    </div>
                </div>
                <div class="glass-panel panel-2">
                    <div style="padding: 25px; display: flex; align-items: center; gap: 20px; width: 100%;">
                        <i class="fas fa-server text-gold" style="font-size: 2.5rem;"></i>
                        <div>
                            <h3 style="font-size: 1.2rem; margin-bottom: 5px;">Ready to grow</h3>
                            <p style="font-size: 0.95rem; margin:0; color: #aaa;">Architecture shaped to your needs</p>
                        </div>
                    </div>
                </div>
                <div class="glass-panel panel-3">
                    <i class="fas fa-chart-line text-gold" style="font-size: 3rem; margin-bottom: 20px;"></i>
                    <h3 style="font-size: 1.2rem;">Practical AI</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- About Us -->
    <section class="section" id="about">
        <div class="container">
            <div class="ai-about-panel reveal-up">
                <div class="ai-about-grid">
                    <div class="ai-about-copy">
                        <h2 class="section-title">Pioneering <span class="text-gold">AI Development</span></h2>
                        <p>Ather Digital Hub is a pioneer in bringing practical AI development to businesses. We design, build and deploy custom AI-powered applications shaped around the way each organization works.</p>
                        <p>From intelligent assistants and workflow automation to industry-specific platforms, we help businesses put AI to work in ways that fit their teams, customers and goals.</p>
                        <a href="#contact" class="btn btn-gold" style="margin-top: .75rem;">Get Free Consultation</a>
                    </div>
                    <div class="ai-about-points">
                        <div class="ai-about-point"><i class="fas fa-brain" aria-hidden="true"></i><span>Custom AI built around your business</span></div>
                        <div class="ai-about-point"><i class="fas fa-cubes" aria-hidden="true"></i><span>Applications for every industry and team</span></div>
                        <div class="ai-about-point"><i class="fas fa-cloud-upload-alt" aria-hidden="true"></i><span>Deployment and integration support</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Client results -->
    <div class="stats" id="client-results">
        <div class="container stats-grid">
            <div class="stat-item reveal-up">
                <i class="fab fa-google"></i>
                <div class="stat-num" data-count="137">137</div>
                <div class="stat-stars" aria-label="Five star rating">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p>5-Star Google Reviews</p>
            </div>
            <div class="stat-item reveal-up delay-100">
                <i class="fas fa-users"></i>
                <div class="stat-num" data-count="279">279</div>
                <p>Satisfied Clients</p>
            </div>
            <div class="stat-item reveal-up delay-200">
                <i class="fas fa-check-circle"></i>
                <div class="stat-num" data-count="179">179</div>
                <p>Projects Delivered</p>
            </div>
            <div class="stat-item reveal-up delay-300">
                <i class="fas fa-globe"></i>
                <div class="stat-num" data-count="7" data-suffix="+">7+</div>
                <p>Countries Served</p>
            </div>
        </div>
    </div>

    <!-- Software Development Life Cycle -->
    <section class="section tech-bg" id="sdlc">
        <div class="container">
            <h2 class="section-title text-center reveal-up">A Clear <span class="text-gold">SDLC Process</span></h2>
            <p class="section-subtitle text-center reveal-up delay-100">From the first discovery session to ongoing improvements, each stage has clear goals, review points and deliverables.</p>
            <div class="sdlc-grid">
                <article class="sdlc-card reveal-up"><div class="sdlc-step"><span>01</span><i class="fas fa-compass" aria-hidden="true"></i></div><div class="sdlc-copy"><h3>Discovery &amp; Requirements</h3><p>We align on the business problem, users, project goals, constraints and success measures. We document requirements, key workflows and open questions before defining scope.</p></div></article>
                <article class="sdlc-card reveal-up delay-100"><div class="sdlc-step"><span>02</span><i class="fas fa-clipboard-list" aria-hidden="true"></i></div><div class="sdlc-copy"><h3>Feasibility &amp; Planning</h3><p>We assess technical dependencies, integrations, risks and delivery options. Together we agree on a practical first release, milestones, responsibilities and communication rhythm.</p></div></article>
                <article class="sdlc-card reveal-up delay-200"><div class="sdlc-step"><span>03</span><i class="fas fa-drafting-compass" aria-hidden="true"></i></div><div class="sdlc-copy"><h3>UX &amp; Solution Design</h3><p>We shape the user experience and technical architecture around the agreed requirements, including data flows, system boundaries, security considerations and interface behavior.</p></div></article>
                <article class="sdlc-card reveal-up delay-300"><div class="sdlc-step"><span>04</span><i class="fas fa-code" aria-hidden="true"></i></div><div class="sdlc-copy"><h3>Development &amp; Iteration</h3><p>We build in manageable increments, share progress regularly and review working software with you. Feedback is recorded and prioritized against the agreed goals.</p></div></article>
                <article class="sdlc-card reveal-up"><div class="sdlc-step"><span>05</span><i class="fas fa-vial" aria-hidden="true"></i></div><div class="sdlc-copy"><h3>Quality Assurance</h3><p>We verify core user flows, integrations, responsive layouts and error handling. Findings are tracked and resolved before release, with acceptance review against requirements.</p></div></article>
                <article class="sdlc-card reveal-up delay-100"><div class="sdlc-step"><span>06</span><i class="fas fa-rocket" aria-hidden="true"></i></div><div class="sdlc-copy"><h3>Release &amp; Deployment</h3><p>We prepare the production release, configure the deployment process and coordinate the launch. The handover covers the agreed environments, access and operating notes.</p></div></article>
                <article class="sdlc-card reveal-up delay-200"><div class="sdlc-step"><span>07</span><i class="fas fa-headset" aria-hidden="true"></i></div><div class="sdlc-copy"><h3>Monitoring &amp; Support</h3><p>After launch, we can help monitor the product, address issues and support your team under an agreed maintenance arrangement.</p></div></article>
                <article class="sdlc-card reveal-up delay-300"><div class="sdlc-step"><span>08</span><i class="fas fa-chart-line" aria-hidden="true"></i></div><div class="sdlc-copy"><h3>Continuous Improvement</h3><p>We use user feedback, product priorities and operational insights to plan the next enhancements, keeping future development tied to business outcomes.</p></div></article>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="section" id="services">
        <div class="container">
            <h2 class="section-title text-center reveal-up">Premium <span class="text-gold">Services</span></h2>
            <p class="section-subtitle text-center reveal-up delay-100">Comprehensive technical solutions engineered to perfection.</p>
            
            <div class="moving-slider service-slider" id="services-slider" data-moving-slider aria-label="Our services">
            <div class="services-grid">
                @foreach($services as $slug => $service)
                <div class="service-card reveal-up" style="transition-delay: {{ ($loop->index % 3) * 100 }}ms;">
                    <div class="service-icon">
                        <i class="fas {{ $service['icon'] }}"></i>
                    </div>
                    <h3 class="service-title">{{ $service['title'] }}</h3>
                    <p class="service-desc">{{ $service['summary'] }}</p>
                    <a href="{{ route('services.show', $slug) }}" class="service-link" aria-label="Learn more about {{ $service['title'] }}">
                        Learn about {{ $service['title'] }} <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
                @endforeach
            </div>
            </div>
            <div class="slider-controls" aria-label="Services slider controls">
                <button type="button" data-slide="previous" data-slider-target="services-slider" aria-label="Show previous services"><i class="fas fa-arrow-left" aria-hidden="true"></i></button>
                <button type="button" data-slide="next" data-slider-target="services-slider" aria-label="Show next services"><i class="fas fa-arrow-right" aria-hidden="true"></i></button>
            </div>
            
            <div class="text-center reveal-up delay-300" style="margin-top: 4rem;">
                <a href="{{ route('services.index') }}" class="btn btn-outline" style="padding: 14px 40px; font-size: 1.1rem; border-color: rgba(212, 175, 55, 0.5);">
                    Explore All Capabilities <i class="fas fa-arrow-right" style="margin-left: 10px; color: var(--gold-premium);"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Technologies -->
    @php
    $technologies = [
        ['icon' => 'fab fa-laravel', 'name' => 'Laravel'],
        ['icon' => 'fab fa-php', 'name' => 'PHP'],
        ['icon' => 'fas fa-mobile', 'name' => 'Flutter'],
        ['icon' => 'fab fa-react', 'name' => 'React'],
        ['icon' => 'fab fa-react', 'name' => 'Next.js'],
        ['icon' => 'fab fa-vuejs', 'name' => 'Vue.js'],
        ['icon' => 'fab fa-node-js', 'name' => 'Node.js'],
        ['icon' => 'fas fa-database', 'name' => 'PostgreSQL'],
        ['icon' => 'fas fa-database', 'name' => 'MySQL'],
        ['icon' => 'fab fa-docker', 'name' => 'Docker'],
        ['icon' => 'fab fa-aws', 'name' => 'AWS'],
        ['icon' => 'fab fa-microsoft', 'name' => 'Azure'],
        ['icon' => 'fab fa-google', 'name' => 'GCP'],
        ['icon' => 'fas fa-memory', 'name' => 'Redis'],
        ['icon' => 'fas fa-server', 'name' => 'Nginx'],
        ['icon' => 'fab fa-linux', 'name' => 'Linux']
    ];
    @endphp
    
    <section class="section tech-bg" id="technologies">
        <div class="container">
            <h2 class="section-title text-center reveal-up">Enterprise <span class="text-gold">Technologies</span></h2>
            <p class="section-subtitle text-center reveal-up delay-100">We utilize a modern, secure, and scalable tech stack.</p>
            
            <div class="moving-slider tech-slider" id="technologies-slider" data-moving-slider aria-label="Technology stack">
            <div class="tech-grid">
                <div class="tech-group">
                @foreach($technologies as $index => $tech)
                <div class="tech-card">
                    <i class="{{ $tech['icon'] }}"></i>
                    <p>{{ $tech['name'] }}</p>
                </div>
                @endforeach
                </div>
                <div class="tech-group" aria-hidden="true">
                @foreach($technologies as $tech)
                <div class="tech-card">
                    <i class="{{ $tech['icon'] }}"></i>
                    <p>{{ $tech['name'] }}</p>
                </div>
                @endforeach
                </div>
            </div>
            </div>
            <div class="slider-controls" aria-label="Technology slider controls">
                <button type="button" data-slide="previous" data-slider-target="technologies-slider" aria-label="Show previous technologies"><i class="fas fa-arrow-left" aria-hidden="true"></i></button>
                <button type="button" data-slide="next" data-slider-target="technologies-slider" aria-label="Show next technologies"><i class="fas fa-arrow-right" aria-hidden="true"></i></button>
            </div>
        </div>
    </section>

    <!-- Portfolio -->
    <section class="section" id="portfolio">
        <div class="container">
            <h2 class="section-title text-center reveal-up">Products We Can <span class="text-gold">Build</span></h2>
            <p class="section-subtitle text-center reveal-up delay-100">A few examples of solution types we develop. Ask us for relevant project examples and references during a consultation.</p>
            
            <div class="product-slider" id="product-slider" data-moving-slider aria-label="Products we can build">
            <div class="portfolio-grid">
                <div class="portfolio-card reveal-up">
                    <img class="portfolio-img" src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&amp;fit=crop&amp;q=65&amp;w=800" alt="Analytics dashboard on a computer screen" width="800" height="450" loading="lazy" decoding="async">
                    <div class="portfolio-overlay">
                        <span class="portfolio-tag">SaaS</span>
                        <h3 class="portfolio-title">Subscription Platforms</h3>
                        <p class="portfolio-desc">SaaS products with user accounts, subscription plans, dashboards and room to grow.</p>
                        <a href="#contact" class="btn btn-outline" style="width:fit-content; margin-top:15px;">Book a Consultation</a>
                    </div>
                </div>
                <div class="portfolio-card reveal-up delay-100">
                    <img class="portfolio-img" src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&amp;fit=crop&amp;q=65&amp;w=800" alt="Business analytics displayed on a laptop" width="800" height="450" loading="lazy" decoding="async">
                    <div class="portfolio-overlay">
                        <span class="portfolio-tag">Business systems</span>
                        <h3 class="portfolio-title">Customer &amp; Operations Portals</h3>
                        <p class="portfolio-desc">Secure portals that connect customers, teams and everyday business workflows.</p>
                        <a href="#contact" class="btn btn-outline" style="width:fit-content; margin-top:15px;">Book a Consultation</a>
                    </div>
                </div>
                <div class="portfolio-card reveal-up delay-200">
                    <img class="portfolio-img" src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&amp;fit=crop&amp;q=65&amp;w=800" alt="Healthcare technology interface" width="800" height="450" loading="lazy" decoding="async">
                    <div class="portfolio-overlay">
                        <span class="portfolio-tag">Mobile</span>
                        <h3 class="portfolio-title">iOS &amp; Android Applications</h3>
                        <p class="portfolio-desc">Mobile experiences that bring your service and business tools to users on the go.</p>
                        <a href="#contact" class="btn btn-outline" style="width:fit-content; margin-top:15px;">Book a Consultation</a>
                    </div>
                </div>
                <div class="portfolio-card reveal-up delay-300">
                    <img class="portfolio-img" src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&amp;fit=crop&amp;q=65&amp;w=800" alt="Modern property and real estate services" width="800" height="450" loading="lazy" decoding="async">
                    <div class="portfolio-overlay">
                        <span class="portfolio-tag">Automation</span>
                        <h3 class="portfolio-title">AI Agents &amp; Assistants</h3>
                        <p class="portfolio-desc">AI assistants for focused tasks, connected to the systems and information they need.</p>
                        <a href="#contact" class="btn btn-outline" style="width:fit-content; margin-top:15px;">Book a Consultation</a>
                    </div>
                </div>
                <div class="portfolio-card reveal-up delay-100">
                    <img class="portfolio-img" src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&amp;fit=crop&amp;q=65&amp;w=800" alt="Warehouse inventory and logistics" width="800" height="450" loading="lazy" decoding="async">
                    <div class="portfolio-overlay">
                        <span class="portfolio-tag">Integrations</span>
                        <h3 class="portfolio-title">Connected Business Workflows</h3>
                        <p class="portfolio-desc">Integrations that help your applications share data and reduce repetitive work.</p>
                        <a href="#contact" class="btn btn-outline" style="width:fit-content; margin-top:15px;">Book a Consultation</a>
                    </div>
                </div>
                <div class="portfolio-card reveal-up delay-200">
                    <img class="portfolio-img" src="https://images.unsplash.com/photo-1501504905252-473c47e087f8?auto=format&amp;fit=crop&amp;q=65&amp;w=800" alt="Online learning materials on a laptop" width="800" height="450" loading="lazy" decoding="async">
                    <div class="portfolio-overlay">
                        <span class="portfolio-tag">Web applications</span>
                        <h3 class="portfolio-title">Custom Web Products</h3>
                        <p class="portfolio-desc">Responsive web applications shaped around your users, data and product goals.</p>
                        <a href="#contact" class="btn btn-outline" style="width:fit-content; margin-top:15px;">Book a Consultation</a>
                    </div>
                </div>
                <div class="portfolio-card reveal-up delay-300">
                    <img class="portfolio-img" src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&amp;fit=crop&amp;q=65&amp;w=800" alt="Hotel booking destination" width="800" height="450" loading="lazy" decoding="async">
                    <div class="portfolio-overlay">
                        <span class="portfolio-tag">Product development</span>
                        <h3 class="portfolio-title">MVPs for New Ideas</h3>
                        <p class="portfolio-desc">A focused first release to test the core idea and learn from real users.</p>
                        <a href="#contact" class="btn btn-outline" style="width:fit-content; margin-top:15px;">Book a Consultation</a>
                    </div>
                </div>
                <div class="portfolio-card reveal-up delay-400">
                    <img class="portfolio-img" src="https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&amp;fit=crop&amp;q=65&amp;w=800" alt="Software product team collaborating" width="800" height="450" loading="lazy" decoding="async">
                    <div class="portfolio-overlay">
                        <span class="portfolio-tag">Modernization</span>
                        <h3 class="portfolio-title">Legacy Software Upgrades</h3>
                        <p class="portfolio-desc">Modernize existing software in practical steps while protecting essential workflows.</p>
                        <a href="#contact" class="btn btn-outline" style="width:fit-content; margin-top:15px;">Book a Consultation</a>
                    </div>
                </div>
            </div>
            </div>
            <div class="product-slider-controls" aria-label="Product slider controls">
                <button type="button" data-slide="previous" data-slider-target="product-slider" aria-label="Show previous products"><i class="fas fa-arrow-left" aria-hidden="true"></i></button>
                <button type="button" data-slide="next" data-slider-target="product-slider" aria-label="Show next products"><i class="fas fa-arrow-right" aria-hidden="true"></i></button>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section tech-bg" id="why-ather">
        <div class="container split-grid">
            <div class="reveal-up">
                <h2 class="section-title">Why Choose <br><span class="text-gold">Ather Digital</span></h2>
                <p class="mb-4" style="font-size: 1.15rem; color: #ccc;">We work with you from product discovery through delivery and ongoing improvement, keeping the scope, trade-offs and progress clear along the way.</p>
                
                <ul class="feature-list">
                    <li class="feature-item"><i class="fas fa-check"></i> Enterprise Architecture</li>
                    <li class="feature-item"><i class="fas fa-check"></i> Secure Development</li>
                    <li class="feature-item"><i class="fas fa-check"></i> Cloud Deployment</li>
                    <li class="feature-item"><i class="fas fa-check"></i> Scalable Solutions</li>
                    <li class="feature-item"><i class="fas fa-check"></i> Agile Methodology</li>
                    <li class="feature-item"><i class="fas fa-check"></i> Dedicated Support</li>
                    <li class="feature-item"><i class="fas fa-check"></i> Clear Milestones</li>
                    <li class="feature-item"><i class="fas fa-check"></i> Ongoing Collaboration</li>
                </ul>
                <a href="#contact" class="btn btn-gold" style="margin-top: 1.75rem;">Book a Consultation</a>
            </div>
            <div class="hero-visual reveal-scale delay-200" style="height: 450px;">
                <div class="glass-panel" style="width: 100%; height: 100%; display: flex; align-items:center; justify-content:center; flex-direction:column; background: radial-gradient(circle at center, rgba(212, 175, 55, 0.15), transparent);">
                    <i class="fas fa-shield-alt text-gold" style="font-size: 6rem; margin-bottom: 30px;"></i>
                    <h3 style="font-size: 1.8rem; font-weight: 800;">Security-minded Delivery</h3>
                    <p style="color: #999; margin-top: 10px;">Careful decisions around data and access</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Testimonials -->
    <section class="section tech-bg">
        <div class="container">
            <h2 class="section-title text-center reveal-up">Client <span class="text-gold">Testimonials</span></h2>
            <p class="section-subtitle text-center reveal-up delay-100">Feedback from clients about their project experience.</p>
            
            <div class="services-grid">
                <div class="service-card reveal-up" style="border-top: 4px solid var(--gold-premium);">
                    <div style="display:flex; justify-content:space-between; margin-bottom: 2rem;">
                        <i class="fas fa-quote-left text-gold" style="font-size: 2.5rem; opacity: 0.5;"></i>
                        <div class="text-gold" style="font-size: 1.1rem;">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="service-desc" style="font-size: 1.15rem; color: var(--text-white); font-style: italic;">"They worked well with the team to make sure the integration was customised to our exact specification. Simply brilliant."</p>
                    <div style="display:flex; align-items:center; gap: 15px; margin-top: auto;">
                        <div style="width: 55px; height: 55px; border-radius: 50%; background: var(--bg-main); display:flex; align-items:center; justify-content:center; border: 1px solid var(--gold-premium);">
                            <i class="fas fa-user text-gold" style="font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 1.1rem; margin-bottom: 2px;">LEE</h3>
                            <p style="font-size: 0.85rem; margin:0; color: var(--gold-premium);">United Kingdom</p>
                        </div>
                    </div>
                </div>
                
                <div class="service-card reveal-up delay-100" style="border-top: 4px solid var(--gold-premium);">
                    <div style="display:flex; justify-content:space-between; margin-bottom: 2rem;">
                        <i class="fas fa-quote-left text-gold" style="font-size: 2.5rem; opacity: 0.5;"></i>
                        <div class="text-gold" style="font-size: 1.1rem;">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="service-desc" style="font-size: 1.15rem; color: var(--text-white); font-style: italic;">"Very reliable web developer, knowing what he does. He managed to develop even challenging parts of our project flawlessly."</p>
                    <div style="display:flex; align-items:center; gap: 15px; margin-top: auto;">
                        <div style="width: 55px; height: 55px; border-radius: 50%; background: var(--bg-main); display:flex; align-items:center; justify-content:center; border: 1px solid var(--gold-premium);">
                            <i class="fas fa-user text-gold" style="font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 1.1rem; margin-bottom: 2px;">Automaxed</h3>
                            <p style="font-size: 0.85rem; margin:0; color: var(--gold-premium);">Netherlands</p>
                        </div>
                    </div>
                </div>

                <div class="service-card reveal-up delay-200" style="border-top: 4px solid var(--gold-premium);">
                    <div style="display:flex; justify-content:space-between; margin-bottom: 2rem;">
                        <i class="fas fa-quote-left text-gold" style="font-size: 2.5rem; opacity: 0.5;"></i>
                        <div class="text-gold" style="font-size: 1.1rem;">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="service-desc" style="font-size: 1.15rem; color: var(--text-white); font-style: italic;">"Second order made to Bestdevever, always fast and accurate. By now I will only use him for all my future enterprise projects."</p>
                    <div style="display:flex; align-items:center; gap: 15px; margin-top: auto;">
                        <div style="width: 55px; height: 55px; border-radius: 50%; background: var(--bg-main); display:flex; align-items:center; justify-content:center; border: 1px solid var(--gold-premium);">
                            <i class="fas fa-user text-gold" style="font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 1.1rem; margin-bottom: 2px;">Ciappolo</h3>
                            <p style="font-size: 0.85rem; margin:0; color: var(--gold-premium);">Italy</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section" style="border-top: 1px solid var(--glass-border); border-bottom: 1px solid var(--glass-border); background: radial-gradient(circle at center, rgba(212,175,55,0.15) 0%, var(--bg-main) 50%);">
        <div class="container text-center reveal-up">
            <h2 class="section-title" style="font-size: clamp(2rem, 9vw, 4.5rem);">Let's Build Something <br><span class="text-gold">Extraordinary</span></h2>
            <p class="section-subtitle" style="margin-bottom: 3rem; font-size: 1.2rem;">Partner with an elite software development team to bring your vision to life.</p>
            <div class="hero-btns" style="justify-content: center;">
                <a href="#contact" class="btn btn-gold">Book Consultation</a>
                <a href="#contact" class="btn btn-outline">Get Quote</a>
            </div>
        </div>
    </section>

    <!-- Latest Blog Articles -->
    <section class="section tech-bg" id="latest-articles">
        <div class="container">
            <h2 class="section-title text-center reveal-up">Insights &amp; <span class="text-gold">Articles</span></h2>
            <p class="section-subtitle text-center reveal-up delay-100">Explore practical ideas on software, product development and technology.</p>
            @if($featuredBlogs->isNotEmpty())
                <div class="home-blog-grid">
                    @foreach($featuredBlogs as $blog)
                        <a class="home-blog-card reveal-up" href="{{ route('blog.show', $blog->slug) }}">
                            @if($blog->main_image)<img class="home-blog-image" src="{{ $blog->image_url }}" alt="{{ $blog->main_image_alt }}" width="640" height="400" loading="lazy" decoding="async">@endif
                            <div class="home-blog-content">
                                <p class="home-blog-date">{{ ($blog->published_at ?? $blog->created_at)->format('M j, Y') }}</p>
                                <h3 class="home-blog-title">{{ $blog->title }}</h3>
                                <p class="home-blog-excerpt">{{ \Illuminate\Support\Str::limit($blog->page_excerpt, 150) }}</p>
                                <span class="home-blog-link">Read article <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="section-subtitle text-center">New articles are on the way. <a href="{{ route('blog.index') }}" class="text-gold">Visit our blog</a>.</p>
            @endif
            <div class="text-center" style="margin-top:2.5rem"><a href="{{ route('blog.index') }}" class="btn btn-outline">View All Articles</a></div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section" id="contact">
        <div class="container split-grid">
            <div class="reveal-up">
                <h2 class="section-title">Book a Project <span class="text-gold">Consultation</span></h2>
                <p class="mb-5" style="font-size: 1.15rem; color: #ccc;">Tell us what you want to build. Share your contact details, budget and project outline, and our team will follow up.</p>
                
                <div style="display:flex; flex-direction:column; gap: 2.5rem;">
                    <div style="display:flex; align-items:center; gap: 1.5rem;">
                        <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(212,175,55,0.1); display:flex; align-items:center; justify-content:center; border: 1px solid rgba(212,175,55,0.3);">
                            <i class="fas fa-envelope text-gold" style="font-size: 1.5rem;"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 1.2rem; margin-bottom: 5px;">Corporate Email</h3>
                            <p style="margin:0; color: #aaa;">info@atherdigitalhub.com</p>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap: 1.5rem;">
                        <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(212,175,55,0.1); display:flex; align-items:center; justify-content:center; border: 1px solid rgba(212,175,55,0.3);">
                            <i class="fas fa-phone-alt text-gold" style="font-size: 1.5rem;"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 1.2rem; margin-bottom: 5px;">Phone / WhatsApp</h3>
                            <p style="margin:0; color: #aaa;">03363498664</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="contact-form reveal-up delay-200">
                @if(session('message'))
                    <div style="background: rgba(46, 204, 113, 0.2); border: 1px solid #2ecc71; color: #2ecc71; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        {{ session('message') }}
                    </div>
                @endif
                @if($errors->any())
                    <div style="background: rgba(231, 76, 60, 0.2); border: 1px solid #e74c3c; color: #e74c3c; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        @foreach($errors->all() as $error)
                            <p style="margin: 0;">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                
                <form action="{{ route('contact.store') }}" method="POST" id="project-booking-form">
                    @csrf
                    <div class="booking-row">
                        <label class="booking-field">Name
                            <input type="text" name="name" class="form-control" placeholder="Your name" value="{{ old('name') }}" maxlength="120" autocomplete="name" required>
                        </label>
                        <label class="booking-field">Email
                            <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
                        </label>
                    </div>
                    <div class="booking-row">
                        <label class="booking-field">Phone
                            <input type="tel" name="phone" class="form-control" placeholder="Country code and number" value="{{ old('phone') }}" maxlength="40" autocomplete="tel" required>
                        </label>
                        <label class="booking-field">Budget (USD)
                            <div class="budget-input"><span aria-hidden="true">$</span><input type="number" name="budget" class="form-control" placeholder="5000" value="{{ old('budget') }}" min="0" step="any" inputmode="decimal" required></div>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="booking-field" for="project-details">Project detail (up to 1,000 words)</label>
                        <textarea id="project-details" name="message" class="form-control" rows="6" maxlength="50000" placeholder="What are you looking to build? Include the main goals, features and timeline." aria-describedby="project-details-count" required>{{ old('message') }}</textarea>
                        <p id="project-details-count" class="word-count" aria-live="polite">0 / 1,000 words</p>
                    </div>
                    
                    <!-- Cloudflare Turnstile Captcha -->
                    @if(config('services.turnstile.key') && config('services.turnstile.secret'))
                        <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.key') }}" data-theme="dark" style="margin-bottom: 1.5rem;"></div>
                    @else
                        <p class="turnstile-notice">Online booking is temporarily unavailable. Please email <a href="mailto:info@atherdigitalhub.com">info@atherdigitalhub.com</a>.</p>
                    @endif
                    
                    <button type="submit" class="btn btn-gold w-100" style="width: 100%; padding: 18px; font-size: 1.1rem; letter-spacing: 1px;" @if(!config('services.turnstile.key') || !config('services.turnstile.secret')) disabled @endif>Submit <i class="fas fa-paper-plane" style="margin-left: 10px;"></i></button>
                </form>
            </div>
        </div>
    </section>

    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container reveal-up">
            <div class="footer-grid">
                <div>
                    <img src="{{ URL::asset('img/logo-180.webp') }}" alt="Ather Digital Hub" class="footer-logo" width="84" height="45" loading="lazy" decoding="async">
                    <p style="color: #888; font-size: 0.95rem; line-height: 1.8;">We build custom software, SaaS products, web and mobile applications, and AI agents for growing businesses.</p>
                </div>
                <div>
                    <h2 class="footer-title">Company</h2>
                    <ul class="footer-links">
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#portfolio">Portfolio</a></li>
                  
                    </ul>
                </div>
             
                
                <div>
                    <h2 class="footer-title">Newsletter</h2>
                    <p style="margin-bottom: 1.5rem; color: #888; font-size: 0.95rem;">Stay updated with our latest technology insights.</p>
                    <form action="{{ url('/newsletter/store') }}" method="POST">
                        @csrf
                        <div style="display:flex; gap: 10px; margin-bottom: 15px;">
                            <input type="email" name="subscription_email" class="form-control" placeholder="Email Address" required style="padding: 1rem; border-radius: 12px; background: #111; width: 100%;">
                            <button type="submit" class="btn btn-gold" aria-label="Subscribe to newsletter" style="padding: 1rem 1.5rem; border-radius: 12px;"><i class="fas fa-paper-plane" aria-hidden="true"></i></button>
                        </div>
                    </form>
                </div>
            </div>
            <div style="border-top: 1px solid #1a1a1a; padding-top: 30px; text-align: center; color: #666; font-size: 0.9rem; letter-spacing: 1px;">
                &copy; {{ date('Y') }} Ather Digital Hub. All Rights Reserved.
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        const projectDetails = document.getElementById('project-details');
        const wordCount = document.getElementById('project-details-count');
        if (projectDetails && wordCount) {
            const updateProjectWordCount = () => {
                const words = (projectDetails.value.trim().match(/\S+/gu) || []).length;
                wordCount.textContent = `${words.toLocaleString()} / 1,000 words`;
                wordCount.classList.toggle('is-over-limit', words > 1000);
                projectDetails.setCustomValidity(words > 1000 ? 'Please keep project details within 1,000 words.' : '');
            };
            projectDetails.addEventListener('input', updateProjectWordCount);
            updateProjectWordCount();
        }

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }, { passive: true });

        // Intersection Observer for Premium Scroll Animations
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.15
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        // Optional: stop observing once animated
                        // observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            const animatedElements = document.querySelectorAll('.reveal-up, .reveal-scale');
            animatedElements.forEach(el => observer.observe(el));

            const captchaWidget = document.querySelector('.cf-turnstile');
            if (captchaWidget) {
                const loadCaptcha = () => {
                    if (document.querySelector('script[data-turnstile-api]')) return;
                    const captchaScript = document.createElement('script');
                    captchaScript.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js';
                    captchaScript.async = true;
                    captchaScript.defer = true;
                    captchaScript.dataset.turnstileApi = 'true';
                    document.head.appendChild(captchaScript);
                };
                if ('IntersectionObserver' in window) {
                    const captchaObserver = new IntersectionObserver(entries => {
                        if (!entries[0].isIntersecting) return;
                        loadCaptcha();
                        captchaObserver.disconnect();
                    }, { rootMargin: '300px' });
                    captchaObserver.observe(captchaWidget);
                } else {
                    loadCaptcha();
                }
            }

            const reducedMotionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
            document.querySelectorAll('[data-moving-slider]').forEach(slider => {
                const section = slider.closest('section');
                const controls = section?.querySelector('.slider-controls, .product-slider-controls');
                const isTechnologySlider = slider.id === 'technologies-slider';
                const isServiceSlider = slider.id === 'services-slider';
                const serviceTrack = isServiceSlider ? slider.querySelector('.services-grid') : null;
                const serviceCard = serviceTrack?.querySelector('.service-card');
                const serviceGap = serviceTrack ? parseFloat(window.getComputedStyle(serviceTrack).columnGap) || 0 : 0;
                let serviceStep = 0;
                if (serviceCard) {
                    window.requestAnimationFrame(() => {
                        serviceStep = serviceCard.getBoundingClientRect().width + serviceGap;
                    });
                }
                const technologyTrack = isTechnologySlider ? slider.querySelector('.tech-grid') : null;
                let technologyLoopWidth = 0;
                let technologyOffset = 0;
                if (isTechnologySlider) {
                    const firstGroup = technologyTrack?.firstElementChild;
                    const updateTechnologyWidth = () => {
                        const gap = technologyTrack ? parseFloat(window.getComputedStyle(technologyTrack).columnGap) || 0 : 0;
                        technologyLoopWidth = firstGroup ? firstGroup.getBoundingClientRect().width + gap : 0;
                    };
                    window.requestAnimationFrame(updateTechnologyWidth);
                    window.addEventListener('resize', () => {
                        window.requestAnimationFrame(updateTechnologyWidth);
                    }, { passive: true });
                }
                let timer = null;
                let animationFrame = null;
                let previousFrameTime = null;
                const stop = () => {
                    window.clearInterval(timer);
                    timer = null;
                    if (animationFrame !== null) window.cancelAnimationFrame(animationFrame);
                    animationFrame = null;
                    previousFrameTime = null;
                };
                const start = () => {
                    if (reducedMotionPreference.matches || document.hidden || !section) return;
                    if (isTechnologySlider) {
                        if (animationFrame !== null) return;
                        const move = timestamp => {
                            if (previousFrameTime !== null && technologyLoopWidth > 0) {
                                technologyOffset = (technologyOffset + (timestamp - previousFrameTime) * 0.07) % technologyLoopWidth;
                                technologyTrack.style.transform = `translate3d(${-technologyOffset}px, 0, 0)`;
                            }
                            previousFrameTime = timestamp;
                            animationFrame = window.requestAnimationFrame(move);
                        };
                        animationFrame = window.requestAnimationFrame(move);
                        return;
                    }
                    if (timer) return;
                    timer = window.setInterval(() => {
                        const atEnd = slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 24;
                        if (isServiceSlider) {
                            slider.scrollTo({ left: atEnd ? 0 : slider.scrollLeft + serviceStep, behavior: 'smooth' });
                        } else {
                            slider.scrollTo({ left: atEnd ? 0 : slider.scrollLeft + slider.clientWidth, behavior: 'smooth' });
                        }
                    }, 2500);
                };

                controls?.querySelectorAll(`[data-slider-target="${slider.id}"]`).forEach(button => {
                    button.addEventListener('click', () => {
                        const direction = button.dataset.slide === 'next' ? 1 : -1;
                        if (isTechnologySlider && technologyLoopWidth) {
                            technologyOffset = (technologyOffset + direction * slider.clientWidth) % technologyLoopWidth;
                            if (technologyOffset < 0) technologyOffset += technologyLoopWidth;
                            technologyTrack.style.transform = `translate3d(${-technologyOffset}px, 0, 0)`;
                        } else if (isServiceSlider) {
                            const atEnd = slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 24;
                            const atStart = slider.scrollLeft <= 24;
                            if (direction > 0 && atEnd) slider.scrollTo({ left: 0, behavior: 'smooth' });
                            else if (direction < 0 && atStart) slider.scrollTo({ left: slider.scrollWidth, behavior: 'smooth' });
                            else slider.scrollBy({ left: direction * serviceStep, behavior: 'smooth' });
                        } else {
                            slider.scrollBy({ left: direction * slider.clientWidth, behavior: 'smooth' });
                        }
                    });
                });

                [slider, controls].filter(Boolean).forEach(element => {
                    if (!isTechnologySlider) {
                        element.addEventListener('mouseenter', stop);
                        element.addEventListener('mouseleave', start);
                    }
                    element.addEventListener('focusin', stop);
                    element.addEventListener('focusout', event => {
                        if (!element.contains(event.relatedTarget)) start();
                    });
                });
                if ('IntersectionObserver' in window) {
                    new IntersectionObserver(entries => entries[0].isIntersecting ? start() : stop(), { threshold: 0.2 }).observe(section);
                } else {
                    start();
                }
                document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());
            });

            const counters = document.querySelectorAll('.stat-num[data-count]');
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const showFinalCounts = () => counters.forEach(counter => {
                counter.textContent = `${Number(counter.dataset.count).toLocaleString()}${counter.dataset.suffix || ''}`;
            });

            if (reducedMotion || !('IntersectionObserver' in window)) {
                showFinalCounts();
            } else {
                counters.forEach(counter => { counter.textContent = `0${counter.dataset.suffix || ''}`; });
                const counterObserver = new IntersectionObserver((entries, counterObserver) => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;
                        const counter = entry.target;
                        const target = Number(counter.dataset.count);
                        const suffix = counter.dataset.suffix || '';
                        const duration = 1400;
                        const startTime = performance.now();
                        const animate = now => {
                            const progress = Math.min((now - startTime) / duration, 1);
                            const eased = 1 - Math.pow(1 - progress, 3);
                            counter.textContent = `${Math.round(target * eased).toLocaleString()}${suffix}`;
                            if (progress < 1) requestAnimationFrame(animate);
                        };
                        requestAnimationFrame(animate);
                        counterObserver.unobserve(counter);
                    });
                }, { threshold: 0.5 });
                counters.forEach(counter => counterObserver.observe(counter));
            }
        });
    </script>
</body>
</html>
