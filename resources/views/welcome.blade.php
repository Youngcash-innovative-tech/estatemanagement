<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PrimeEstates - Find your dream home with the most accurate real estate listings, professional tools, and local insights.">
    <meta name="keywords" content="real estate, luxury homes, property listings, buy home, rent home, about PrimeEstates">
    <title>PrimeEstates | Premium Real Estate Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

    <style>
        /* === CSS RESET & DESIGN TOKENS === */
             .alert-success{
            background: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-weight: 600;
            border: 1px solid #10b981;
        }

        .alert-error{
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-weight: 600;
            border: 1px solid #ef4444;
        }
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #3b82f6;
            --secondary: #0f172a;
            --accent: #10b981;
            --accent-dark: #059669;
            --warning: #f59e0b;
            --danger: #ef4444;
            --light: #f8fafc;
            --light-gray: #f1f5f9;
            --white: #ffffff;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;

            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);

            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-smooth: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-bounce: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);

            --border-radius-sm: 0.375rem;
            --border-radius: 0.5rem;
            --border-radius-lg: 0.75rem;
            --border-radius-xl: 1rem;
            --border-radius-2xl: 1.5rem;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html { scroll-behavior: smooth; scroll-padding-top: 80px; }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--light);
            color: var(--secondary);
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: var(--gray-100); }
        ::-webkit-scrollbar-thumb { background: var(--gray-400); border-radius: 5px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--gray-500); }

        /* === PRELOADER === */
        #preloader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: var(--white); display: flex; justify-content: center;
            align-items: center; z-index: 10000; transition: opacity 0.5s, visibility 0.5s;
        }
        #preloader.fade-out { opacity: 0; visibility: hidden; }
        .loader {
            width: 50px; height: 50px; border: 3px solid var(--gray-200);
            border-top-color: var(--primary); border-radius: 50%; animation: spin 1s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* === NAVIGATION === */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05); transition: var(--transition-smooth);
        }
        .navbar.scrolled { background: rgba(255, 255, 255, 0.95); box-shadow: var(--shadow-lg); }
        .nav-container {
            max-width: 1280px; margin: 0 auto; padding: 0 2rem;
            display: flex; justify-content: space-between; align-items: center;
            height: 80px; transition: height 0.3s;
        }
        .navbar.scrolled .nav-container { height: 70px; }

        .logo {
            display: flex; align-items: center; gap: 0.75rem; text-decoration: none;
            font-size: 1.5rem; font-weight: 800; color: var(--primary); transition: var(--transition);
        }
        .logo i { font-size: 1.75rem; animation: pulse 2s infinite; }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .nav-links { display: flex; list-style: none; gap: 2.5rem; align-items: center; }
        .nav-links a {
            text-decoration: none; color: var(--gray-700); font-weight: 500;
            font-size: 0.95rem; transition: var(--transition); position: relative; padding: 0.25rem 0;
        }
        .nav-links a::after {
            content: ''; position: absolute; bottom: -4px; left: 0;
            width: 0; height: 2px; background: var(--primary); transition: var(--transition);
        }
        .nav-links a:hover { color: var(--primary); }
        .nav-links a:hover::after { width: 100%; }
        .nav-links a.active { color: var(--primary); }
        .nav-links a.active::after { width: 100%; }

        .nav-actions { display: flex; align-items: center; gap: 1rem; }

        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.75rem 1.75rem; border-radius: var(--border-radius);
            font-weight: 600; font-size: 0.9rem; text-decoration: none;
            transition: var(--transition-bounce); cursor: pointer; border: none;
            gap: 0.5rem; white-space: nowrap;
        }
        .btn-primary {
            background: var(--primary); color: white;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);
        }
        .btn-primary:hover {
            background: var(--primary-dark); transform: translateY(-2px);
            box-shadow: 0 8px 15px -3px rgba(37, 99, 235, 0.3);
        }
        .btn-outline { background: transparent; color: var(--primary); border: 2px solid var(--primary); }
        .btn-outline:hover { background: var(--primary); color: white; transform: translateY(-2px); }
        .btn-lg { padding: 1rem 2.5rem; font-size: 1rem; }
        .btn-white { background: white; color: var(--primary); }
        .btn-white:hover { background: var(--gray-100); transform: translateY(-2px); box-shadow: var(--shadow-lg); }

        .mobile-menu-btn {
            display: none; background: none; border: none; font-size: 1.5rem;
            color: var(--gray-700); cursor: pointer; padding: 0.5rem;
        }

        /* === HERO SECTION === */
        .hero {
            position: relative; min-height: 100vh; display: flex;
            align-items: center; justify-content: center; overflow: hidden;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.85) 0%, rgba(30, 58, 138, 0.75) 100%);
        }
        .hero-video {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            object-fit: cover; z-index: -1;
        }
        .hero-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at center, transparent 0%, rgba(0,0,0,0.5) 100%); z-index: -1;
        }

        .hero-content {
            text-align: center; color: white; max-width: 900px;
            padding: 2rem; position: relative; z-index: 2;
        }
        .hero-badge {
            display: inline-block; background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 0.5rem 1.5rem; border-radius: 50px; font-size: 0.9rem;
            font-weight: 600; margin-bottom: 2rem; animation: fadeInDown 0.8s ease;
        }
        .hero-badge i { color: var(--accent); margin-right: 0.5rem; }

        .hero h1 {
            font-size: clamp(2.5rem, 6vw, 5rem); font-weight: 900;
            line-height: 1.1; margin-bottom: 1.5rem; animation: fadeInUp 0.8s ease 0.2s both;
        }
        .hero h1 span { color: var(--primary-light); }
        .hero p {
            font-size: clamp(1rem, 2vw, 1.25rem); opacity: 0.9;
            margin-bottom: 3rem; max-width: 600px; margin-left: auto;
            margin-right: auto; animation: fadeInUp 0.8s ease 0.4s both;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* === SEARCH BOX === */
        .search-wrapper {
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px);
            border-radius: var(--border-radius-2xl); padding: 2.5rem;
            max-width: 1000px; margin: 0 auto; box-shadow: var(--shadow-2xl);
            animation: fadeInUp 0.8s ease 0.6s both; border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .search-tabs {
            display: flex; gap: 1rem; margin-bottom: 2rem;
            border-bottom: 2px solid var(--gray-200); padding-bottom: 1rem;
        }
        .tab-btn {
            background: none; border: none; padding: 0.75rem 2rem;
            font-weight: 600; font-size: 0.95rem; color: var(--gray-600);
            cursor: pointer; transition: var(--transition); position: relative;
            border-radius: var(--border-radius);
        }
        .tab-btn.active { color: var(--primary); background: rgba(37, 99, 235, 0.1); }
        .tab-btn.active::after {
            content: ''; position: absolute; bottom: -1rem; left: 0;
            width: 100%; height: 3px; background: var(--primary); border-radius: 3px 3px 0 0;
        }
        .tab-btn:hover:not(.active) { color: var(--gray-800); background: var(--gray-100); }

        .search-bar {
            display: grid; grid-template-columns: 2fr 1fr 1fr auto;
            gap: 1.5rem; align-items: end;
        }
        .input-group { text-align: left; }
        .input-group label {
            display: block; font-size: 0.8rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.5px;
            margin-bottom: 0.5rem; color: var(--gray-600);
        }
        .input-group input, .input-group select {
            width: 100%; padding: 1rem 1.25rem; border: 2px solid var(--gray-200);
            border-radius: var(--border-radius-lg); font-size: 0.95rem;
            transition: var(--transition); background: var(--white);
            color: var(--gray-800); font-family: 'Inter', sans-serif;
        }
        .input-group input:focus, .input-group select:focus {
            outline: none; border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .input-group input::placeholder { color: var(--gray-400); }
        .search-btn {
            height: 100%; padding: 1rem 2rem; background: var(--primary);
            color: white; border: none; border-radius: var(--border-radius-lg);
            font-weight: 600; cursor: pointer; transition: var(--transition-bounce);
            display: flex; align-items: center; gap: 0.5rem; font-size: 1rem;
        }
        .search-btn:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: var(--shadow-lg); }

        /* === STATS SECTION === */
        .stats-section { padding: 5rem 2rem; background: var(--white); position: relative; }
        .stats-grid {
            max-width: 1200px; margin: 0 auto;
            display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;
        }
        .stat-card {
            text-align: center; padding: 2rem; border-radius: var(--border-radius-xl);
            transition: var(--transition); border: 1px solid var(--gray-200);
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
        .stat-icon { font-size: 2.5rem; color: var(--primary); margin-bottom: 1rem; }
        .stat-number { font-size: 2.5rem; font-weight: 800; color: var(--secondary); margin-bottom: 0.5rem; }
        .stat-label { color: var(--gray-600); font-weight: 500; }

        /* === PROPERTY LISTINGS === */
        .properties-section { padding: 6rem 2rem; background: var(--light); }
        .section-container { max-width: 1280px; margin: 0 auto; }
        .section-header { text-align: center; margin-bottom: 4rem; }
        .section-header h2 { font-size: clamp(2rem, 4vw, 3rem); font-weight: 900; margin-bottom: 1rem; color: var(--secondary); }
        .section-header p { color: var(--gray-600); font-size: 1.1rem; max-width: 600px; margin: 0 auto; }

        .property-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-bottom: 3rem; }

        .property-card {
            background: var(--white); border-radius: var(--border-radius-xl);
            overflow: hidden; transition: var(--transition-smooth);
            cursor: pointer; border: 1px solid var(--gray-200); position: relative;
        }
        .property-card:hover { transform: translateY(-10px); box-shadow: var(--shadow-2xl); }

        .property-image { position: relative; height: 280px; overflow: hidden; }
        .property-image img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform 0.6s ease;
        }
        .property-card:hover .property-image img { transform: scale(1.1); }

        .property-badges { position: absolute; top: 1rem; left: 1rem; display: flex; gap: 0.5rem; flex-wrap: wrap; }
        .badge { padding: 0.4rem 1rem; border-radius: 50px; font-size: 0.8rem; font-weight: 600; backdrop-filter: blur(10px); }
        .badge-featured { background: var(--primary); color: white; }
        .badge-new { background: var(--accent); color: white; }
        .badge-hot { background: var(--danger); color: white; }

        .property-actions {
            position: absolute; top: 1rem; right: 1rem; display: flex;
            flex-direction: column; gap: 0.5rem; opacity: 0;
            transform: translateX(10px); transition: var(--transition);
        }
        .property-card:hover .property-actions { opacity: 1; transform: translateX(0); }
        .action-btn {
            width: 40px; height: 40px; border-radius: 50%; background: white;
            border: none; display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: var(--transition); box-shadow: var(--shadow-md);
            font-size: 1rem; color: var(--gray-700);
        }
        .action-btn:hover { background: var(--primary); color: white; }

        .property-details { padding: 1.5rem; }
        .property-price { font-size: 1.75rem; font-weight: 800; color: var(--primary); margin-bottom: 0.5rem; }
        .property-title { font-size: 1.2rem; font-weight: 700; margin-bottom: 0.75rem; color: var(--secondary); }
        .property-location {
            display: flex; align-items: center; gap: 0.5rem;
            color: var(--gray-600); font-size: 0.9rem; margin-bottom: 1rem;
        }
        .property-features { display: flex; gap: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--gray-200); }
        .feature { display: flex; align-items: center; gap: 0.5rem; color: var(--gray-600); font-size: 0.85rem; font-weight: 500; }
        .feature i { color: var(--primary); }

        /* === AGENTS SECTION === */
        .agents-section { padding: 6rem 2rem; background: var(--white); }
        .agents-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem; max-width: 1280px; margin: 0 auto;
        }
        .agent-card {
            text-align: center; padding: 2rem; border-radius: var(--border-radius-xl);
            transition: var(--transition); border: 1px solid var(--gray-200);
        }
        .agent-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-xl); }
        .agent-avatar {
            width: 100px; height: 100px; border-radius: 50%;
            margin: 0 auto 1.5rem; object-fit: cover; border: 3px solid var(--primary);
        }
        .agent-name { font-size: 1.2rem; font-weight: 700; margin-bottom: 0.5rem; }
        .agent-role { color: var(--primary); font-weight: 600; font-size: 0.9rem; margin-bottom: 1rem; }
        .agent-stats { display: flex; justify-content: center; gap: 2rem; margin-bottom: 1.5rem; }
        .agent-stat { text-align: center; }
        .agent-stat-number { font-size: 1.25rem; font-weight: 700; color: var(--secondary); }
        .agent-stat-label { font-size: 0.8rem; color: var(--gray-600); }

        /* === TESTIMONIALS === */
        .testimonials-section {
            padding: 6rem 2rem;
            background: linear-gradient(135deg, var(--secondary) 0%, #1e3a8a 100%); color: white;
        }
        .testimonial-card {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--border-radius-xl); padding: 2rem; margin: 1rem;
        }
        .testimonial-text { font-size: 1.1rem; line-height: 1.8; margin-bottom: 1.5rem; font-style: italic; }
        .testimonial-author { display: flex; align-items: center; gap: 1rem; }
        .testimonial-avatar { width: 50px; height: 50px; border-radius: 50%; }
        .testimonial-name { font-weight: 700; }
        .testimonial-role { opacity: 0.8; font-size: 0.9rem; }
        .stars { color: var(--warning); margin-bottom: 1rem; }

        /* === INQUIRY FORM SECTION === */
        .inquiry-section {
            padding: 6rem 2rem;
            background: linear-gradient(135deg, var(--primary) 0%, #1e3a8a 100%);
            position: relative; overflow: hidden;
        }
        .inquiry-section::before {
            content: ''; position: absolute; top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 50%);
            animation: rotate 20s linear infinite;
        }
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .inquiry-container {
            max-width: 900px; margin: 0 auto; position: relative; z-index: 2;
        }
        .inquiry-header {
            text-align: center; color: white; margin-bottom: 3rem;
        }
        .inquiry-header h2 { font-size: clamp(2rem, 4vw, 2.5rem); font-weight: 900; margin-bottom: 1rem; }
        .inquiry-header p { font-size: 1.1rem; opacity: 0.9; }

        .inquiry-form-wrapper {
            background: white; border-radius: var(--border-radius-2xl);
            padding: 3rem; box-shadow: var(--shadow-2xl);
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 0; }
        .form-group-full { margin-bottom: 1.5rem; }
        .form-group-full label {
            display: block; font-size: 0.875rem; font-weight: 600;
            color: var(--gray-700); margin-bottom: 0.5rem;
        }
        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute; left: 1rem; top: 50%; transform: translateY(-50%);
            color: var(--gray-400); font-size: 1rem; transition: color 0.3s; z-index: 2;
        }
        .input-wrapper i.textarea-icon { top: 1.2rem; transform: none; }
        .form-control {
            width: 100%; padding: 0.875rem 1rem 0.875rem 2.75rem;
            border: 2px solid var(--gray-200); border-radius: var(--border-radius-lg);
            font-size: 0.95rem; font-family: 'Inter', sans-serif;
            transition: var(--transition); background: var(--white); color: var(--gray-800);
        }
        textarea.form-control {
            padding-top: 0.875rem; resize: vertical;
            min-height: 130px; font-family: 'Inter', sans-serif;
        }
        .form-control:focus {
            outline: none; border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .form-control:focus ~ i,
        .form-control:focus + i { color: var(--primary); }
        select.form-control {
            appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%236b7280' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 1rem center;
            padding-right: 2.5rem;
        }
        .form-control.error { border-color: #ef4444; }
        .form-control.success { border-color: #10b981; }
        .error-message {
            color: #ef4444; font-size: 0.8rem; margin-top: 0.25rem;
            display: block; min-height: 1.25rem;
        }
        .btn-submit-inquiry {
            width: 100%; padding: 1rem; background: var(--primary); color: white;
            border: none; border-radius: var(--border-radius-lg); font-size: 1rem;
            font-weight: 600; cursor: pointer; transition: var(--transition-bounce);
            display: flex; align-items: center; justify-content: center; gap: 0.75rem;
            font-family: 'Inter', sans-serif; margin-top: 1rem;
        }
        .btn-submit-inquiry:hover {
            background: var(--primary-dark); transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
        }
        .btn-submit-inquiry.loading { opacity: 0.7; pointer-events: none; }
        .spinner {
            display: inline-block; width: 18px; height: 18px;
            border: 2px solid rgba(255,255,255,0.3); border-top-color: white;
            border-radius: 50%; animation: spin 0.6s linear infinite;
        }

        /* === FOOTER === */
        .footer { background: var(--secondary); color: white; padding: 5rem 2rem 2rem; }
        .footer-grid {
            max-width: 1280px; margin: 0 auto; display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr; gap: 3rem; margin-bottom: 3rem;
        }
        .footer-col h4 { font-size: 1.1rem; font-weight: 700; margin-bottom: 1.5rem; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 0.75rem; }
        .footer-col ul li a {
            color: var(--gray-400); text-decoration: none;
            transition: var(--transition); font-size: 0.9rem;
        }
        .footer-col ul li a:hover { color: white; padding-left: 0.5rem; }
        .social-links { display: flex; gap: 1rem; margin-top: 1.5rem; }
        .social-link {
            width: 40px; height: 40px; border-radius: 50%;
            background: rgba(255, 255, 255, 0.1); display: flex;
            align-items: center; justify-content: center; color: white;
            text-decoration: none; transition: var(--transition);
        }
        .social-link:hover { background: var(--primary); transform: translateY(-3px); }
        .newsletter-form { display: flex; gap: 0.5rem; margin-top: 1rem; }
        .newsletter-form input {
            flex: 1; padding: 0.75rem 1rem; border-radius: var(--border-radius);
            border: none; font-size: 0.9rem;
        }

        .footer-bottom {
            text-align: center; padding-top: 2rem; border-top: 1px solid var(--gray-800);
            color: var(--gray-500); font-size: 0.85rem; max-width: 1280px; margin: 0 auto;
        }

        /* === BACK TO TOP === */
        .back-to-top {
            position: fixed; bottom: 2rem; right: 2rem; width: 50px; height: 50px;
            border-radius: 50%; background: var(--primary); color: white; border: none;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; box-shadow: var(--shadow-lg); opacity: 0;
            visibility: hidden; transition: var(--transition); z-index: 999;
        }
        .back-to-top.visible { opacity: 1; visibility: visible; }
        .back-to-top:hover { background: var(--primary-dark); transform: translateY(-3px); }

        /* === MOBILE MENU === */
        .mobile-menu {
            position: fixed; top: 0; right: -100%; width: 80%; max-width: 400px;
            height: 100vh; background: white; z-index: 2000; padding: 2rem;
            transition: var(--transition-smooth); box-shadow: var(--shadow-2xl); overflow-y: auto;
        }
        .mobile-menu.active { right: 0; }
        .mobile-menu-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5); z-index: 1500; opacity: 0;
            visibility: hidden; transition: var(--transition);
        }
        .mobile-menu-overlay.active { opacity: 1; visibility: visible; }
        .mobile-menu-close {
            position: absolute; top: 1rem; right: 1rem; background: none;
            border: none; font-size: 1.5rem; cursor: pointer; color: var(--gray-700);
        }
        .mobile-menu-links { list-style: none; margin-top: 3rem; }
        .mobile-menu-links li { margin-bottom: 1.5rem; }
        .mobile-menu-links a {
            text-decoration: none; color: var(--secondary);
            font-size: 1.2rem; font-weight: 600;
        }

        /* ABOUT PAGE ADDITIONAL STYLES (Integrated) */
        .about-page-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            padding: 180px 2rem 100px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .about-page-banner::before {
            content: ''; position: absolute; top: 0; left: 0;
            width: 100%; height: 100%;
            background: url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1920&q=80') center/cover;
            opacity: 0.15; z-index: 0;
        }
        .about-story-section { padding: 6rem 2rem; background: var(--white); }
        .story-grid { max-width: 1280px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; }
        .story-content h2 { font-size: 2.2rem; font-weight: 800; margin-bottom: 1.5rem; color: var(--secondary); }
        .story-content p { color: var(--gray-600); margin-bottom: 1.2rem; line-height: 1.7; }
        .story-image { border-radius: var(--border-radius-2xl); overflow: hidden; box-shadow: var(--shadow-2xl); }
        .story-image img { width: 100%; display: block; transition: transform 0.5s ease; }
        .mission-vision-section { background: var(--light-gray); padding: 6rem 2rem; }
        .mv-container { max-width: 1280px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; }
        .mv-card { background: white; padding: 2.5rem; border-radius: var(--border-radius-xl); text-align: center; transition: var(--transition); box-shadow: var(--shadow-lg); }
        .mv-card:hover { transform: translateY(-8px); }
        .mv-icon { font-size: 3rem; color: var(--primary); margin-bottom: 1.5rem; }
        .values-section-about { padding: 6rem 2rem; background: var(--white); }
        .values-grid { max-width: 1280px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; }
        .value-item { text-align: center; padding: 2rem; border-radius: var(--border-radius-lg); border: 1px solid var(--gray-200); transition: var(--transition); }
        .value-item:hover { background: var(--primary); color: white; transform: scale(1.03); }
        .value-item i { font-size: 2.5rem; margin-bottom: 1rem; display: inline-block; }
        .team-about-section { background: linear-gradient(135deg, var(--secondary) 0%, #1e3a8a 100%); padding: 6rem 2rem; color: white; }
        .team-grid-about { max-width: 1280px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; text-align: center; }
        .team-card-about { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: var(--border-radius-xl); padding: 2rem; transition: var(--transition); }
        .team-card-about:hover { transform: translateY(-5px); background: rgba(255,255,255,0.2); }
        @media (max-width: 768px) { .story-grid { grid-template-columns: 1fr; } .footer-grid { grid-template-columns: 1fr; } .search-bar { grid-template-columns: 1fr; } }

        /* Hide about sections initially, show only when #about section is targeted? Actually we display them as part of the page flow */
        .about-section-container { display: block; }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div id="preloader"><div class="loader"></div></div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="#hero" class="logo">
                <i class="fas fa-building"></i> PrimeEstates
            </a>
            <ul class="nav-links">
                <li><a href="#hero" class="nav-link-item">Home</a></li>
                <li><a href="#buy">Buy</a></li>
                <li><a href="#agents">Agents</a></li>
                <li><a href="#about-us-section" id="aboutNavLink" class="active">About</a></li>
                <li><a href="#inquiry">Contact</a></li>
            </ul>
            <div class="nav-actions">
                <a href="#inquiry" class="btn btn-primary">
                    <i class="fas fa-envelope"></i> Inquire Now
                </a>
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>
    <div class="mobile-menu" id="mobileMenu">
        <button class="mobile-menu-close" id="mobileMenuClose"><i class="fas fa-times"></i></button>
        <ul class="mobile-menu-links">
            <li><a href="#hero">Home</a></li>
            <li><a href="#buy">Buy</a></li>
            <li><a href="#agents">Agents</a></li>
            <li><a href="#about-us-section">About</a></li>
            <li><a href="#inquiry">Inquire Now</a></li>
        </ul>
    </div>
<section class="hero" id="hero">

    <img
        src="{{ $hero && $hero->background_image
            ? asset('storage/' . $hero->background_image)
            : 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1920&q=80'
        }}"
        alt="Hero Image"
        class="hero-video"
    >

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <div class="hero-badge">
            <i class="fas fa-star"></i>
            {{ $hero->subtitle ?? '#1 Real Estate Platform in Nigeria' }}
        </div>

        <h1>
            {{ $hero->title ?? 'Find Your Dream Home Today' }}
        </h1>

        <p>
            {{ $hero->description ?? 'Discover premium properties across Nigeria.' }}
        </p>

        @if($hero && $hero->button_text)
            <a href="{{ $hero->button_link ?? '#' }}" class="btn-hero">
                {{ $hero->button_text }}
            </a>
        @endif

    </div>

</section>
            <form class="search-bar" id="searchForm">

    <div class="input-group">
        <label>Location</label>
        <input type="text" name="location" placeholder="City, neighborhood, or address">
    </div>

    <div class="input-group">
        <label>Property Type</label>
        <select name="property_type">
            <option value="">All Types</option>
            <option value="house">Houses</option>
            <option value="apartment">Apartments</option>
            <option value="condo">Condos</option>
            <option value="villa">Villas</option>
        </select>
    </div>

    <div class="input-group">
        <label>Price Range</label>
        <select name="price_range">
            <option value="">Any Price</option>
            <option value="0-20000000">Under ₦20M</option>
            <option value="20000000-50000000">₦20M - ₦50M</option>
            <option value="50000000-100000000">₦50M - ₦100M</option>
        </select>
    </div>

    <button type="submit" class="search-btn">
        <i class="fas fa-search"></i> Search
    </button>

</form>
    <!-- Stats Section -->
    <section class="stats-section" data-aos="fade-up">
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-home"></i></div><div class="stat-number" data-count="2500">0</div><div class="stat-label">Properties Listed</div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-users"></i></div><div class="stat-number" data-count="15000">0</div><div class="stat-label">Happy Clients</div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-user-tie"></i></div><div class="stat-number" data-count="500">0</div><div class="stat-label">Expert Agents</div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-trophy"></i></div><div class="stat-number" data-count="15">0</div><div class="stat-label">Years Experience</div></div>
        </div>
    </section>

    <!-- Featured Properties -->
<section class="properties-section" id="buy">

    <div class="section-container">

        <div class="section-header" data-aos="fade-up">

            <h2>Featured Properties</h2>

            <p>Handpicked premium properties</p>

        </div>

        <div class="property-grid">

           @if(isset($featuredProperties) && $featuredProperties->count() > 0)
                @foreach($featuredProperties as $property)

                    <div class="property-card" data-aos="fade-up">

                        <div class="property-image">

                            @if($property->image)

                                <img src="{{ asset('storage/' . $property->image) }}"
                                     alt="{{ $property->title }}">

                            @else

                                <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=800&q=80"
                                     alt="Property Image">

                            @endif

                            <div class="property-badges">

                                @if($property->status == 'featured')

                                    <span class="badge badge-featured">
                                        Featured
                                    </span>

                                @elseif($property->status == 'hot')

                                    <span class="badge badge-hot">
                                        Hot
                                    </span>

                                @elseif($property->status == 'sold')

                                    <span class="badge badge-sold">
                                        Sold
                                    </span>

                                @else

                                    <span class="badge">
                                        Available
                                    </span>

                                @endif

                            </div>

                        </div>

                        <div class="property-details">

                            <div class="property-price">

                                ₦{{ number_format($property->price) }}

                            </div>

                            <h3 class="property-title">

                                {{ $property->title }}

                            </h3>

                            <div class="property-location">

                                <i class="fas fa-map-marker-alt"></i>

                                {{ $property->location }}

                            </div>

                            <div class="property-features">

                                <div class="feature">

                                    <i class="fas fa-bed"></i>

                                    {{ $property->bedrooms }} Beds

                                </div>

                                <div class="feature">

                                    <i class="fas fa-bath"></i>

                                    {{ $property->bathrooms }} Baths

                                </div>

                                @if($property->area)

                                    <div class="feature">

                                        <i class="fas fa-ruler-combined"></i>

                                        {{ $property->area }} sqft

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

            @else

                <div class="no-property">

                    <h3>No Featured Properties Available</h3>

                    <p>Please check back later.</p>

                </div>

            @endif

        </div>

    </div>

</section>

    <!-- ========== ABOUT PAGE INTEGRATION (FULL SECTION) ========== -->
   <section id="about-us-section">

    <!-- Banner Section -->
    <div class="about-page-banner">

        <div class="page-banner-content" data-aos="fade-up">

            <h1>

              @if(isset($about) && $about->title)

                    {{ $about->title }}

                @else

                    Our Story & Mission

                @endif

            </h1>

            <p>

                @if(isset($about) && $about->description)

                    {{ $about->description }}

                @else

                    Redefining real estate experience across Nigeria with integrity and innovation.

                @endif

            </p>

        </div>

    </div>

    <!-- Story Section -->
    <div class="about-story-section">

        <div class="story-grid">

            <div class="story-content" data-aos="fade-right">

                <h2>

                    @if(isset($about) && $about->mission)

                        {{ $about->mission }}

                    @else

                        Building Dreams Since 2010

                    @endif

                </h2>

                <p>

                    @if(isset($about) && $about->description)

                        {{ $about->description }}

                    @else

                        PrimeEstates started as a vision to transform the real estate landscape in Nigeria.

                    @endif

                </p>

                <div class="signature">

                    — Youngcash Innovative Technology

                </div>

            </div>

            <div class="story-image" data-aos="fade-left">

                @if(isset($about) && $about->image)

                    <img src="{{ asset('storage/' . $about->image) }}"
                         alt="{{ $about->title }}">

                @else

                    <img src="https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?auto=format&fit=crop&w=800&q=80"
                         alt="About Image">

                @endif

            </div>

        </div>

    </div>

    <!-- Mission Vision -->
    <div class="mission-vision-section">

        <div class="mv-container">

            <div class="mv-card" data-aos="fade-up">

                <div class="mv-icon">

                    <i class="fas fa-bullseye"></i>

                </div>

                <h3>Our Mission</h3>

                <p>

                    @if(isset($about) && $about->mission)

                        {{ $about->mission }}

                    @else

                        To empower individuals with seamless real estate solutions.

                    @endif

                </p>

            </div>

            <div class="mv-card" data-aos="fade-up">

                <div class="mv-icon">

                    <i class="fas fa-eye"></i>

                </div>

                <h3>Our Vision</h3>

                <p>

                    @if(isset($about) && $about->vision)

                        {{ $about->vision }}

                    @else

                        To become Africa’s leading real estate ecosystem.

                    @endif

                </p>

            </div>

            <div class="mv-card" data-aos="fade-up">

                <div class="mv-icon">

                    <i class="fas fa-hand-holding-heart"></i>

                </div>

                <h3>Our Philosophy</h3>

                <p>

                    @if(isset($about) && $about->philosophy)

                        {{ $about->philosophy }}

                    @else

                        Real estate is about trust and relationships.

                    @endif

                </p>

            </div>

        </div>

    </div>

    <!-- Core Values -->
    <div class="values-section-about">

        <div class="section-container">

            <div class="section-header">

                <h2>Our Core Values</h2>

                <p>The principles that guide everything we do</p>

            </div>

            <div class="values-grid">

                <div class="value-item">

                    <i class="fas fa-handshake"></i>

                    <h4>Integrity</h4>

                    <p>Honesty and transparency in every deal.</p>

                </div>

                <div class="value-item">

                    <i class="fas fa-chart-line"></i>

                    <h4>Excellence</h4>

                    <p>Highest standards in service.</p>

                </div>

                <div class="value-item">

                    <i class="fas fa-users"></i>

                    <h4>Client-Centric</h4>

                    <p>Your goals become our mission.</p>

                </div>

                <div class="value-item">

                    <i class="fas fa-lightbulb"></i>

                    <h4>Innovation</h4>

                    <p>Embracing cutting-edge technology.</p>

                </div>

            </div>

        </div>

    </div>

    <!-- Team Section -->
    <div class="team-about-section">

        <div class="team-container"
             style="max-width:1280px; margin:0 auto; text-align:center;">

            <h2 style="font-size:2.5rem; margin-bottom:2rem;">

                Meet The Leaders

            </h2>

            <div class="team-grid-about">

                @if($teams?->count() > 0)
                    @foreach($teams as $team)

                        <div class="team-card-about">

                            @if($team->image)

                                <img src="{{ asset('storage/' . $team->image) }}"
                                     class="team-avatar"
                                     style="width:100px;height:100px;border-radius:50%;">

                            @else

                                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=200&h=200&q=80"
                                     class="team-avatar"
                                     style="width:100px;height:100px;border-radius:50%;">

                            @endif

                            <h3 class="team-name">

                                {{ $team->name }}

                            </h3>

                            <div class="team-role">

                                {{ $team->position }}

                            </div>

                        </div>

                    @endforeach

                @else

                    <h3>No Team Members Found</h3>

                @endif

            </div>

        </div>

    </div>

</section>

   <!-- Agents Section -->
<section class="agents-section" id="agents">

    <div class="section-container">

        <div class="section-header">

            <h2>Meet Our Top Agents</h2>

            <p>Work with the best professionals</p>

        </div>

        <div class="agents-grid">

            @if($agents->count() > 0)

                @foreach($agents as $agent)

                    <div class="agent-card">

                        @if($agent->image)

                            <img src="{{ asset('storage/' . $agent->image) }}"
                                 class="agent-avatar"
                                 alt="{{ $agent->name }}">

                        @else

                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=200&h=200&q=80"
                                 class="agent-avatar"
                                 alt="Agent">

                        @endif

                        <h3 class="agent-name">

                            {{ $agent->name }}

                        </h3>

                        <div class="agent-role">

                            @if($agent->position)

                                {{ $agent->position }}

                            @else

                                Real Estate Agent

                            @endif

                        </div>

                        @if($agent->email)

                            <a href="mailto:{{ $agent->email }}"
                               class="btn btn-outline">

                                Contact Agent

                            </a>

                        @elseif($agent->phone)

                            <a href="tel:{{ $agent->phone }}"
                               class="btn btn-outline">

                                Call Agent

                            </a>

                        @else

                            <a href="#inquiry"
                               class="btn btn-outline">

                                View Profile

                            </a>

                        @endif

                    </div>

                @endforeach

            @else

                <div class="no-agent-found">

                    <h3>No Agents Available</h3>

                    <p>Please check back later.</p>

                </div>

            @endif

        </div>

    </div>

<div class="swiper-slide"><section class="testimonials-section">
    <div class="section-container">

        <div class="section-header">
            <h2 style="color:white;">What Our Clients Say</h2>

            <p style="color:white; margin-bottom:2rem;">
                Hear from satisfied clients who found their perfect properties through PrimeEstates
            </p>
        </div>

        <div class="swiper ClientsTestimonySwiper">


  @foreach($clientsTestimony as $clientsTestimony)

    <div class="swiper-slide">

        <div class="testimonial-card">

            <div class="testimonial-author">

                @if($clientsTestimony->image)

                    <img src="{{ asset('storage/' . $clientsTestimony->image) }}"
                         alt="{{ $clientsTestimony->name }}"
                         class="testimonial-avatar">

                @else

                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80"
                         alt="Client"
                         class="testimonial-avatar">

                @endif

                <div>

                    <div class="testimonial-name">
                        {{ $clientsTestimony->name }}
                    </div>

                    @if($clientsTestimony->position)

                        <div class="testimonial-role">
                            {{ $clientsTestimony->position }}
                        </div>

                    @endif

                </div>

            </div>

            <div class="stars" style="margin-top:1rem;">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>

            <p class="testimonial-text">
                "{{ $clientsTestimony->message }}"
            </p>

        </div>

    </div>

@endforeach
<!-- Inquiry Form Section --> <section class="inquiry-section" id="inquiry">
     <div class="inquiry-container">
         <div class="inquiry-header" data-aos="fade-up">
            <h2>Get in Touch With Us</h2>
            <p>Have questions about a property? Want to schedule a viewing? Send us a message and we'll respond within 24 hours.</p>
         </div>
<div class="inquiry-form-wrapper" data-aos="fade-up" data-aos-delay="100">
               <form id="submitinquiryForm" method="POST" action="{{ route('inquiry.store') }}">
    @csrf
                    <div class="form-row">
                        <div class="form-group-full">
                            <label for="fullName">Full Name *</label>
                            <div class="input-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" id="fullName" name="name" class="form-control" placeholder="Enter your full name" required>
                            </div>
                            <span class="error-message" id="fullNameError"></span>
                        </div>
                        <div class="form-group-full">
                            <label for="email">Email Address *</label>
                            <div class="input-wrapper">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email address" required>
                            </div>
                            <span class="error-message" id="emailError"></span>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group-full">
                            <label for="phone">Phone Number</label>
                            <div class="input-wrapper">
                                <i class="fas fa-phone"></i>
                                <input type="tel" id="phone" name="phone" class="form-control" placeholder="+234 800 000 0000">
                            </div>
                        </div>
                        <div class="form-group-full">
                            <label for="subject">Subject *</label>
                            <div class="input-wrapper">
                                <i class="fas fa-tag"></i>
                                <select id="subject" name="subject" class="form-control" required>
                                    <option value="">Select subject</option>
                                    <option value="General Inquiry">General Inquiry</option>
                                    <option value="Property Viewing">Schedule a Viewing</option>
                                    <option value="Buying Property">Buying Property</option>
                                    <option value="Selling Property">Selling Property</option>
                                    <option value="Partnership">Partnership</option>
                                    <option value="Complaint">Complaint</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <span class="error-message" id="subjectError"></span>
                        </div>
                    </div>
                    <div class="form-group-full">
                        <label for="message">Message *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-message textarea-icon"></i>
                            <textarea id="message" name="message" class="form-control" rows="5" placeholder="Tell us how we can help you..." required maxlength="2000"></textarea>
                        </div>
                        <span class="error-message" id="messageError"></span>
                    </div>
                    <button type="submit" class="btn-submit-inquiry" id="inquirySubmitBtn">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
                <!-- Success Message -->
                <div id="inquirySuccess" style="display: none; text-align: center; padding: 2rem 0;">
                    <i class="fas fa-check-circle" style="font-size: 4rem; color: #10b981; margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem; color: #0f172a;">Message Sent Successfully!</h3>
                    <p style="color: #6b7280;">Thank you for reaching out. We'll get back to you within 24 hours.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">

    <div class="footer-grid">

        <!-- Footer About -->
        <div class="footer-col">

            <div class="logo" style="color:white;">

                <i class="fas fa-building"></i>

                @if($footer && $footer->company_name)

                    {{ $footer->company_name }}

                @else

                    PrimeEstates

                @endif

            </div>

            <p style="color:var(--gray-400);">

                @if($footer && $footer->description)

                    {{ $footer->description }}

                @else

                    Your trusted partner in real estate.

                @endif

            </p>

            <div class="social-links">

                @if($footer && $footer->facebook)

                    <a href="{{ $footer->facebook }}"
                       class="social-link"
                       target="_blank">

                        <i class="fab fa-facebook-f"></i>

                    </a>

                @endif

                @if($footer && $footer->twitter)

                    <a href="{{ $footer->twitter }}"
                       class="social-link"
                       target="_blank">

                        <i class="fab fa-twitter"></i>

                    </a>

                @endif

                @if($footer && $footer->linkedin)

                    <a href="{{ $footer->linkedin }}"
                       class="social-link"
                       target="_blank">

                        <i class="fab fa-linkedin-in"></i>

                    </a>

                @endif

                @if($footer && $footer->instagram)

                    <a href="{{ $footer->instagram }}"
                       class="social-link"
                       target="_blank">

                        <i class="fab fa-instagram"></i>

                    </a>

                @endif

            </div>

        </div>

        <!-- Quick Links -->
        <div class="footer-col">

            <h4>Quick Links</h4>

            <ul>

                <li>
                    <a href="#hero">Home</a>
                </li>

                <li>
                    <a href="#buy">Buy</a>
                </li>

                <li>
                    <a href="#about-us-section">About</a>
                </li>

                <li>
                    <a href="#inquiry">Contact</a>
                </li>

            </ul>

        </div>

        <!-- Resources -->
        <div class="footer-col">

            <h4>Resources</h4>

            <ul>

                <li>
                    <a href="#">Buyer's Guide</a>
                </li>

                <li>
                    <a href="#">Property Tips</a>
                </li>

                <li>
                    <a href="#">Investment Plans</a>
                </li>

            </ul>

        </div>

        <!-- Newsletter -->
        <div class="footer-col">
            @if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

            <h4>Newsletter</h4>
@if($errors->any())
    <div class="alert-error">
        {{ $errors->first() }}
    </div>
@endif
            <form class="newsletter-form"
                  method="POST"
                  action="{{ route('newsletter.subscribe') }}">

                @csrf

                <input type="email"
                       name="email"
                       placeholder="Your email"
                       required>

                <button class="btn btn-primary"
                        type="submit">

                    Subscribe

                </button>

            </form>

            @if(session('newsletter_success'))

                <p style="margin-top:10px; color:lightgreen;">

                    {{ session('newsletter_success') }}

                </p>

            @endif

        </div>

    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">

        <p>

            &copy;

            {{ date('Y') }}

            @if($footer && $footer->company_name)

                {{ $footer->company_name }}

            @else

                PrimeEstates

            @endif

            . All rights reserved.

        </p>

    </div>

</footer>

<!-- Back To Top -->
<button class="back-to-top" id="backToTop">

    <i class="fas fa-arrow-up"></i>

</button>

    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, easing: 'ease-out', once: true });
        window.addEventListener('load', () => setTimeout(() => document.getElementById('preloader')?.classList.add('fade-out'), 400));
        const navbar = document.getElementById('navbar');
        const backToTop = document.getElementById('backToTop');
        window.addEventListener('scroll', () => { if (window.scrollY > 100) { navbar?.classList.add('scrolled'); backToTop?.classList.add('visible'); } else { navbar?.classList.remove('scrolled'); backToTop?.classList.remove('visible'); } });
        backToTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
        const mobileMenuBtn = document.getElementById('mobileMenuBtn'), mobileMenuClose = document.getElementById('mobileMenuClose'), mobileMenu = document.getElementById('mobileMenu'), mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
        function openMobileMenu() { mobileMenu?.classList.add('active'); mobileMenuOverlay?.classList.add('active'); document.body.style.overflow = 'hidden'; }
        function closeMobileMenu() { mobileMenu?.classList.remove('active'); mobileMenuOverlay?.classList.remove('active'); document.body.style.overflow = ''; }
        mobileMenuBtn?.addEventListener('click', openMobileMenu); mobileMenuClose?.addEventListener('click', closeMobileMenu); mobileMenuOverlay?.addEventListener('click', closeMobileMenu);
        function switchTab(btn, type) { document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active')); btn.classList.add('active'); }
        window.switchTab = switchTab;
        function handleSearch(e) { e.preventDefault(); alert('Search feature demo'); }
        window.handleSearch = handleSearch;
        function handleNewsletter(e) { e.preventDefault(); alert('Subscribed!'); e.target.reset(); }
        window.handleNewsletter = handleNewsletter;
        const statsObserver = new IntersectionObserver((entries) => { entries.forEach(entry => { if (entry.isIntersecting) { document.querySelectorAll('.stat-number').forEach(stat => { const target = parseInt(stat.getAttribute('data-count')); let current = 0; const timer = setInterval(() => { current += target / 50; if (current >= target) { stat.textContent = target.toLocaleString() + '+'; clearInterval(timer); } else { stat.textContent = Math.floor(current).toLocaleString() + '+'; } }, 20); }); statsObserver.unobserve(entry.target); } }); }, { threshold: 0.5 });
        document.querySelectorAll('.stat-number').forEach(stat => statsObserver.observe(stat));
        new Swiper('.testimonialSwiper', { slidesPerView: 1, spaceBetween: 30, loop: true, autoplay: { delay: 4000 }, pagination: { el: '.swiper-pagination', clickable: true }, breakpoints: { 768: { slidesPerView: 2 } } });
        document.getElementById('inquiryFormReal')?.addEventListener('submit', (e) => { e.preventDefault(); document.querySelector('.inquiry-form-wrapper form').style.display = 'none'; document.getElementById('inquirySuccess').style.display = 'block'; });
        if (window.location.hash === '#about-us-section') { document.getElementById('about-us-section')?.scrollIntoView({ behavior: 'smooth' }); }
    </script>
</body>
</html>
