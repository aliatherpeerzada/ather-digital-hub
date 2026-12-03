<!DOCTYPE html>
<html lang="en">
<head>
    @yield('seoMeta')
    <meta charset="utf-8">
    @include('components.google-tag')
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <title>{{ $blog->meta_title ?? $blog->title }}</title>
    <meta name="description" content="{{ $blog->meta_description ?? $blog->page_excerpt }}">
    <link rel="canonical" href="{{ route('blog.show', $blog->slug) }}">
    
    <!-- Open Graph Meta Tags for Social Sharing -->
    <meta property="og:title" content="{{ $blog->meta_title ?? $blog->title }}">
    <meta property="og:description" content="{{ $blog->meta_description ?? $blog->page_excerpt }}">
    <meta property="og:image" content="{{ asset($blog->image_url) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="article">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $blog->meta_title ?? $blog->title }}">
    <meta name="twitter:description" content="{{ $blog->meta_description ?? $blog->page_excerpt }}">
    <meta name="twitter:image" content="{{ asset($blog->image_url) }}">
    
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    
    <!-- Cloudflare Turnstile Captcha -->
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    
    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BlogPosting",
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "{{ url()->current() }}"
      },
      "headline": "{{ $blog->title }}",
      "description": "{{ $blog->meta_description ?? $blog->page_excerpt }}",
      "image": "{{ asset($blog->image_url) }}",  
      "author": {
        "@type": "Person",
        "name": "{{ $blog->author ? $blog->author->name : 'Admin' }}"
      },  
      "publisher": {
        "@type": "Organization",
        "name": "Ather Digital Hub",
        "logo": {
          "@type": "ImageObject",
          "url": "{{ URL::asset('img/logo.png') }}"
        }
      },
      "datePublished": "{{ $blog->published_at ? $blog->published_at->toIso8601String() : $blog->created_at->toIso8601String() }}",
      "dateModified": "{{ $blog->updated_at->toIso8601String() }}"
    }
    </script>
    
    <style>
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
        
        h3 {
            color: var(--gold-premium) !important;
            margin-top: 2rem;
            margin-bottom: 1rem;
            font-size: 1.8rem;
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
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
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
        
        /* Hero */
        .hero {
            min-height: 60vh;
            display: flex;
            align-items: center;
            position: relative;
            padding-top: 120px;
            padding-bottom: 60px;
            background: radial-gradient(circle at 70% 30%, #1a1a1a 0%, var(--bg-main) 70%);
            overflow: hidden;
            border-bottom: 1px solid var(--glass-border);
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
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(180deg, #FFFFFF 0%, #A0A0A0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
            position: relative;
            z-index: 2;
        }

        .blog-image-container img {
            width: 100%;
            max-width: 500px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.5), 0 0 30px rgba(212,175,55,0.15);
            border: 1px solid var(--glass-border);
            display: block;
            margin: 0 auto;
        }

        /* Footer */
        .footer {
            background: #000;
            padding: 100px 0 40px;
            border-top: 1px solid var(--glass-border);
            margin-top: 50px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 4rem;
            margin-bottom: 4rem;
        }
        .footer-logo { height: 45px; margin-bottom: 2rem; filter: brightness(0) invert(1); }
        .footer-title { color: var(--text-white); font-size: 1.3rem; margin-bottom: 2rem; font-weight: 700; }
        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 1rem; }
        .footer-links a { color: var(--text-grey); transition: color 0.3s ease; font-size: 1.05rem; }
        .footer-links a:hover { color: var(--gold-premium); padding-left: 5px; }
        
        /* Form control */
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
        
        .form-control:focus {
            outline: none;
            border-color: var(--gold-premium);
            background: rgba(0,0,0,0.8);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.15);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: var(--bg-main); }
        ::-webkit-scrollbar-thumb { background: rgba(212, 175, 55, 0.3); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(212, 175, 55, 0.6); }
        
        /* Split Grid Layout */
        .split-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5rem;
            align-items: start;
        }

        /* Contact Form */
        .contact-form {
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4), var(--gold-glow);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        /* Social Links */
        .social-links-contact {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .social-link-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 22px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .social-link-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        .social-link-btn.linkedin  { background: rgba(10,102,194,0.15); color: #4a9fd4; border-color: rgba(10,102,194,0.3); }
        .social-link-btn.linkedin:hover  { background: #0A66C2; color: #fff; }
        .social-link-btn.facebook  { background: rgba(24,119,242,0.15); color: #5b9ef7; border-color: rgba(24,119,242,0.3); }
        .social-link-btn.facebook:hover  { background: #1877F2; color: #fff; }
        .social-link-btn.instagram { background: rgba(228,64,95,0.15); color: #e4405f; border-color: rgba(228,64,95,0.3); }
        .social-link-btn.instagram:hover { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); color: #fff; border-color: transparent; }
        .social-link-btn.whatsapp  { background: rgba(37,211,102,0.15); color: #25D366; border-color: rgba(37,211,102,0.3); }
        .social-link-btn.whatsapp:hover  { background: #25D366; color: #fff; }

        .delay-200 { transition-delay: 0.2s; }

        @media (max-width: 768px) {
            .hero-grid { grid-template-columns: 1fr; text-align: center; }
            .hero-title { font-size: 2.5rem; }
            .nav-links { display: none; }
            .footer-grid { grid-template-columns: 1fr; gap: 2.5rem;}
            .split-grid { grid-template-columns: 1fr; gap: 2.5rem; }
            .contact-form { padding: 2rem 1.5rem; }
            .section-title { font-size: 2.5rem; }
        }
        
        /* Blog + Sidebar Layout */
        .blog-sidebar-layout {
            display: grid;
            grid-template-columns: 1fr 420px;
            gap: 4rem;
            align-items: start;
            padding: 60px 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .blog-sidebar {
            position: sticky;
            top: 100px;
            max-height: calc(100vh - 120px);
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(212,175,55,0.3) transparent;
        }
        .blog-sidebar::-webkit-scrollbar { width: 4px; }
        .blog-sidebar::-webkit-scrollbar-thumb { background: rgba(212,175,55,0.3); border-radius: 4px; }

        /* Blog Content Styling */
        .blog-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text-grey);
        }
        .blog-content strong {
            color: var(--gold-light);
            font-weight: 600;
        }
        .blog-content ul {
            list-style: none;
            padding-left: 0 !important;
            margin-bottom: 2rem;
        }
        .blog-content ul li {
            position: relative;
            padding-left: 35px;
            margin-bottom: 15px;
        }
        .blog-content ul li::before {
            content: "➺";
            position: absolute;
            left: 0;
            top: 2px;
            color: var(--gold-premium);
            font-size: 20px;
        }
        .blog-content p {
            margin-bottom: 1.5rem;
        }

        @media (max-width: 1024px) {
            .blog-sidebar-layout {
                grid-template-columns: 1fr;
                padding: 40px 5%;
            }
            .blog-sidebar {
                position: static;
                max-height: none;
                overflow-y: visible;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar reveal-up" id="navbar">
        <div class="container nav-container">
            <a href="/" class="nav-logo">
                <img src="{{ URL::asset('img/logo.png') }}" alt="Ather Digital Hub">
            </a>
            <div class="nav-links">
                <a href="{{ url('/') }}" class="nav-link">Home</a>
                <a href="{{ url('/') }}#services" class="nav-link">Services</a>
                <a href="{{ url('/') }}#portfolio" class="nav-link">Portfolio</a>
                <a href="{{ url('/') }}#technologies" class="nav-link">Technologies</a>
                <a href="{{ url('/') }}#about" class="nav-link">About</a>
                <a href="{{ url('blog') }}" class="nav-link active">Blog</a>
            </div>
            <a href="{{ url('/') }}#contact" class="btn btn-gold d-none-mobile" style="padding: 12px 28px;">Get Consultation</a>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero reveal-up delay-100">
        <div class="container hero-grid">
            <div class="hero-content">
                <h1 class="hero-title" style="margin-bottom: 0.5rem;">{{$blog->title}}</h1>
                <p style="color: var(--text-grey); margin-bottom: 1.5rem; font-size: 1rem;">
                    <i class="far fa-user" style="color: var(--gold-premium); margin-right: 5px;"></i> {{ $blog->author ? $blog->author->name : 'Admin' }}
                    <span style="margin: 0 10px;">|</span>
                    <i class="far fa-calendar-alt" style="color: var(--gold-premium); margin-right: 5px;"></i> {{ $blog->published_at ? $blog->published_at->format('M d, Y') : $blog->created_at->format('M d, Y') }}
                </p>
                <a href="{{ url('blog') }}" class="btn btn-outline" style="padding: 10px 24px; font-size: 0.95rem;"><i class="fas fa-arrow-left" style="margin-right: 8px;"></i> Back to Blogs</a>
            </div>
            <div class="hero-visual reveal-scale delay-300">
                <div class="blog-image-container">
                    <img src="{{ $blog->image_url }}" alt="{{$blog->main_image_alt}}">
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Content + Sticky Contact Sidebar -->
    <section class="section pt-0" id="contact">
        <div class="blog-sidebar-layout">

            <!-- LEFT: Scrolling Blog Content -->
            <div class="blog-content reveal-up">
                {!! $blog->content !!}

                <!-- Social Sharing -->
                <div class="social-share mt-5 pt-4" style="border-top: 1px solid var(--glass-border);">
                    <h4 style="color: var(--gold-premium); margin-bottom: 20px;">Share this article:</h4>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" style="padding: 10px 18px; border-radius: 8px; background: #1877F2; color: #fff; text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 8px;">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($blog->title) }}" target="_blank" style="padding: 10px 18px; border-radius: 8px; background: #000; color: #fff; border: 1px solid #333; text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 8px;">
                            <i class="fab fa-x-twitter"></i> X (Twitter)
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&title={{ urlencode($blog->title) }}" target="_blank" style="padding: 10px 18px; border-radius: 8px; background: #0A66C2; color: #fff; text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 8px;">
                            <i class="fab fa-linkedin-in"></i> LinkedIn
                        </a>
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($blog->title . ' ' . url()->current()) }}" target="_blank" style="padding: 10px 18px; border-radius: 8px; background: #25D366; color: #fff; text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 8px;">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                        <button onclick="copyToClipboard('{{ url()->current() }}')" style="border:none; cursor:pointer; padding: 10px 18px; border-radius: 8px; background: #333; color: #fff; font-weight: 500; display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-link"></i> Copy Link
                        </button>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Sticky Contact Sidebar -->
            <div class="blog-sidebar reveal-up delay-200">
                <div class="contact-form">
                    <h3 style="color: var(--gold-premium) !important; font-size: 1.6rem; margin-top: 0; margin-bottom: 0.5rem;">Get in <span style="color: #fff;">Touch</span></h3>
                    <p style="font-size: 0.95rem; color: #aaa; margin-bottom: 1.8rem; line-height: 1.6;">Ready to transform your business? Contact our experts today.</p>

                    <!-- Contact Info -->
                    <div style="display:flex; flex-direction:column; gap: 1.2rem; margin-bottom: 2rem;">
                        <div style="display:flex; align-items:center; gap: 1rem;">
                            <div style="width: 44px; height: 44px; flex-shrink:0; border-radius: 50%; background: rgba(212,175,55,0.1); display:flex; align-items:center; justify-content:center; border: 1px solid rgba(212,175,55,0.3);">
                                <i class="fas fa-envelope text-gold" style="font-size: 1rem;"></i>
                            </div>
                            <div>
                                <p style="margin:0; font-size: 0.75rem; color: #666; text-transform: uppercase; letter-spacing: 1px;">Email</p>
                                <p style="margin:0; color: #ccc; font-size: 0.9rem;">info@atherdigitalhub.com</p>
                            </div>
                        </div>
                        <div style="display:flex; align-items:center; gap: 1rem;">
                            <div style="width: 44px; height: 44px; flex-shrink:0; border-radius: 50%; background: rgba(212,175,55,0.1); display:flex; align-items:center; justify-content:center; border: 1px solid rgba(212,175,55,0.3);">
                                <i class="fas fa-phone-alt text-gold" style="font-size: 1rem;"></i>
                            </div>
                            <div>
                                <p style="margin:0; font-size: 0.75rem; color: #666; text-transform: uppercase; letter-spacing: 1px;">Phone / WhatsApp</p>
                                <p style="margin:0; color: #ccc; font-size: 0.9rem;">03363498664</p>
                            </div>
                        </div>
                    </div>

                    <!-- Flash Messages -->
                    @if(session('message'))
                        <div style="background: rgba(46,204,113,0.2); border: 1px solid #2ecc71; color: #2ecc71; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 0.9rem;">
                            {{ session('message') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div style="background: rgba(231,76,60,0.2); border: 1px solid #e74c3c; color: #e74c3c; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 0.9rem;">
                            @foreach($errors->all() as $error)
                                <p style="margin: 0;">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <!-- Form -->
                    <form action="{{ url('contact/store') }}" method="POST">
                        @csrf
                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <input type="text" name="name" class="form-control" placeholder="Full Name" required style="padding: 0.9rem 1.1rem; font-size: 0.95rem;">
                            <input type="email" name="email" class="form-control" placeholder="Email" required style="padding: 0.9rem 1.1rem; font-size: 0.95rem;">
                        </div>
                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <input type="tel" name="phone" class="form-control" placeholder="Phone" required style="padding: 0.9rem 1.1rem; font-size: 0.95rem;">
                            <input type="number" name="additional_number" class="form-control" placeholder="Alt. Number" style="padding: 0.9rem 1.1rem; font-size: 0.95rem;">
                        </div>
                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <input type="text" name="company" class="form-control" placeholder="Company" style="padding: 0.9rem 1.1rem; font-size: 0.95rem;">
                            <input type="number" name="budget" class="form-control" placeholder="Budget (USD)" min="0" step="any" inputmode="decimal" required style="padding: 0.9rem 1.1rem; font-size: 0.95rem;">
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <textarea name="message" class="form-control" rows="4" maxlength="50000" placeholder="Project Details (up to 1,000 words)" required style="padding: 0.9rem 1.1rem; font-size: 0.95rem;"></textarea>
                        </div>
                        
                        <!-- Cloudflare Turnstile Captcha -->
                        @if(config('services.turnstile.key') && config('services.turnstile.secret'))
                            <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.key') }}" data-theme="dark" style="margin-bottom: 1rem;"></div>
                        @else
                            <p style="color:#d4af37;">Online booking is temporarily unavailable. Email info@atherdigitalhub.com.</p>
                        @endif

                        <button type="submit" class="btn btn-gold" style="width: 100%; padding: 15px; font-size: 1rem; letter-spacing: 1px;" @if(!config('services.turnstile.key') || !config('services.turnstile.secret')) disabled @endif>Submit <i class="fas fa-paper-plane" style="margin-left: 8px;"></i></button>
                    </form>

                    <!-- Social Links -->
                    <div style="margin-top: 1.8rem; padding-top: 1.5rem; border-top: 1px solid var(--glass-border);">
                        <p style="font-size: 0.75rem; color: #666; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 1rem;">Follow Us</p>
                        <div class="social-links-contact" style="gap: 0.6rem;">
                            <a href="https://www.linkedin.com/company/ather-digital-hub" target="_blank" class="social-link-btn linkedin" style="padding: 9px 16px; font-size: 0.85rem;">
                                <i class="fab fa-linkedin-in"></i> LinkedIn
                            </a>
                            <a href="https://www.facebook.com/atherdigitalhub" target="_blank" class="social-link-btn facebook" style="padding: 9px 16px; font-size: 0.85rem;">
                                <i class="fab fa-facebook-f"></i> Facebook
                            </a>
                            <a href="https://www.instagram.com/atherdigitalhub" target="_blank" class="social-link-btn instagram" style="padding: 9px 16px; font-size: 0.85rem;">
                                <i class="fab fa-instagram"></i> Instagram
                            </a>
                            <a href="https://api.whatsapp.com/send?phone=923363498664" target="_blank" class="social-link-btn whatsapp" style="padding: 9px 16px; font-size: 0.85rem;">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container reveal-up">
            <div class="footer-grid">
                <div>
                    <img src="{{ URL::asset('img/logo.png') }}" alt="Ather Digital Hub" class="footer-logo">
                    <p style="color: #888; font-size: 0.95rem; line-height: 1.8;">The #1 software development company empowering the IT world with innovative solutions, cutting-edge technology, and enterprise-grade services.</p>
                </div>
                <div>
                    <h4 class="footer-title">Company</h4>
                    <ul class="footer-links">
                        <li><a href="{{ url('/') }}#about">About Us</a></li>
                        <li><a href="{{ url('/') }}#services">Services</a></li>
                        <li><a href="{{ url('/') }}#portfolio">Portfolio</a></li>
                  
                    </ul>
                </div>
             
                
                <div>
                    <h4 class="footer-title">Newsletter</h4>
                    <p style="margin-bottom: 1.5rem; color: #888; font-size: 0.95rem;">Stay updated with our latest technology insights.</p>
                    <form action="{{ url('/newsletter/store') }}" method="POST">
                        @csrf
                        <div style="display:flex; gap: 10px; margin-bottom: 15px;">
                            <input type="email" name="subscription_email" class="form-control" placeholder="Email Address" required style="padding: 1rem; border-radius: 12px; background: #111; width: 100%;">
                            <button type="submit" class="btn btn-gold" style="padding: 1rem 1.5rem; border-radius: 12px;"><i class="fas fa-paper-plane"></i></button>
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
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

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
                    }
                });
            }, observerOptions);

            const animatedElements = document.querySelectorAll('.reveal-up, .reveal-scale');
            animatedElements.forEach(el => observer.observe(el));
        });

        // Copy link functionality
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Link copied to clipboard!');
            }).catch(err => {
                console.error('Failed to copy: ', err);
            });
        }
    </script>
</body>
</html>
