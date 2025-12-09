<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Sheet Builder - Create and manage spreadsheets with ease">
    <meta name="author" content="Sheet Builder">
    <title>@yield('title', 'Sheet Builder')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='none' stroke='%232563eb' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'/%3E%3Cpolyline points='14 2 14 8 20 8'/%3E%3Cline x1='16' y1='13' x2='8' y2='13'/%3E%3Cline x1='16' y1='17' x2='8' y2='17'/%3E%3Cpolyline points='10 9 9 9 8 9'/%3E%3C/svg%3E">
    <link rel="apple-touch-icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='none' stroke='%232563eb' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'/%3E%3Cpolyline points='14 2 14 8 20 8'/%3E%3Cline x1='16' y1='13' x2='8' y2='13'/%3E%3Cline x1='16' y1='17' x2='8' y2='17'/%3E%3Cpolyline points='10 9 9 9 8 9'/%3E%3C/svg%3E">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-dark: #1e40af;
            --primary-light: #3b82f6;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #06b6d4;
            --light-bg: #f8fafc;
            --border-color: #e2e8f0;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        * {
            box-sizing: border-box;
        }
        
        body {
            padding-top: 90px;
            padding-bottom: 60px;
            background: linear-gradient(135deg, #dbeafe 0%, #ffffff 50%, #eef2ff 100%);
            background-attachment: fixed;
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', 'Fira Sans', 'Droid Sans', 'Helvetica Neue', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            color: var(--text-primary);
            line-height: 1.6;
        }
        
        .main-footer {
            background: #111827;
            color: #d1d5db;
        }
        
        .main-footer a {
            color: #9ca3af;
            text-decoration: none;
            transition: color 0.2s;
        }
        
        .main-footer a:hover {
            color: white;
        }
        
        .main-footer .social-link:hover,
        .main-footer a[style*="background: #1f2937"]:hover {
            background: #374151 !important;
        }
        
        .container {
            max-width: 1400px;
            position: relative;
        }
        
        .navbar {
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border-radius: 0;
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-color);
            border-top: none;
            padding: 1rem 2rem;
            transition: all 0.3s ease;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            width: 100%;
            overflow: hidden;
        }
        
        .navbar:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            letter-spacing: -0.025em;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s ease;
            color: var(--text-primary);
            text-decoration: none;
            padding: 0;
            background: none;
        }
        
        .navbar-brand:hover {
            opacity: 0.8;
        }
        
        .navbar-brand .brand-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
            transition: all 0.2s ease;
        }
        
        .navbar-brand:hover .brand-icon {
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.3);
        }
        
        .navbar-brand .brand-text {
            color: var(--text-primary);
            font-weight: 700;
            line-height: 1;
        }
        
        .nav-link {
            color: var(--text-primary) !important;
            font-weight: 500;
            font-size: 0.875rem;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.2s ease;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
            background: rgba(37, 99, 235, 0.05);
        }
        
        .nav-link i {
            font-size: 1rem;
        }
        
        .navbar-toggler {
            border: 2px solid var(--border-color);
            border-radius: 10px;
            padding: 0.5rem 0.75rem;
            transition: all 0.3s ease;
        }
        
        .navbar-toggler:hover {
            border-color: var(--primary-color);
            background: rgba(37, 99, 235, 0.1);
        }
        
        .navbar-toggler:focus {
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        
        .dropdown-menu {
            border: none !important;
            box-shadow: var(--shadow-xl) !important;
            padding: 0.75rem !important;
            margin-top: 0.5rem !important;
            z-index: 1050 !important;
            min-width: 250px !important;
            background: white !important;
            border-radius: 12px !important;
            display: none !important;
        }
        
        .dropdown-menu.show {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
        
        /* Removed hover effect that was causing issues */
        
        .dropdown.show .dropdown-menu {
            display: block !important;
        }
        
        .navbar-nav .dropdown-menu {
            position: absolute !important;
            top: 100% !important;
            left: 0 !important;
            right: auto !important;
            margin-top: 0.5rem !important;
        }
        
        .dropdown-item-text {
            color: var(--text-secondary);
        }
        
        .dropdown-divider {
            margin: 0.5rem 0;
        }
        
        .nav-item.dropdown {
            position: relative !important;
        }
        
        /* Only show dropdown when it has 'show' class */
        #userDropdownMenu.show {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            z-index: 1050 !important;
        }

        /* Simple export buttons styling */
        .table .btn {
            margin-left: 0.25rem;
        }
        
        .table .btn:first-child {
            margin-left: 0;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        
        /* Mobile First Approach */
        @media (max-width: 575.98px) {
            /* Extra small devices (phones, less than 576px) */
            .container {
                padding-left: 10px;
                padding-right: 10px;
            }
            
            /* Navbar adjustments */
            .navbar-brand {
                font-size: 1rem !important;
            }
            
            .navbar-brand .brand-text {
                display: none;
            }
            
            .navbar-nav .nav-link {
                padding: 0.5rem 0.75rem;
                font-size: 0.9rem;
            }
            
            .navbar-nav .nav-link span {
                display: none !important;
            }
            
            /* Hide text in buttons, show only icons */
            .btn .d-none.d-md-inline {
                display: none !important;
            }
            
            /* Table responsive */
            .table-responsive {
                font-size: 0.85rem;
            }
            
            .table th,
            .table td {
                padding: 0.5rem 0.25rem;
                white-space: nowrap;
            }
            
            /* Action buttons in table */
            .btn-group .btn {
                padding: 0.25rem 0.5rem;
                font-size: 0.8rem;
            }
            
            /* Cards */
            .card {
                margin-bottom: 1rem;
            }
            
            .card-body {
                padding: 1rem;
            }
            
            /* Form controls */
            .form-control,
            .form-select {
                font-size: 0.9rem;
            }
            
            /* Hide some table columns on mobile */
            .table .d-none.d-sm-table-cell {
                display: none !important;
            }
            
            /* Search form */
            .d-flex.gap-2 {
                flex-direction: column;
                gap: 0.5rem !important;
            }
            
            .d-flex.gap-2 .flex-grow-1 {
                width: 100%;
            }
            
            /* Modal adjustments */
            .modal-dialog {
                margin: 0.5rem;
            }
            
            .modal-content {
                border-radius: 15px;
            }
            
            /* Page headers */
            h1 {
                font-size: 1.5rem;
            }
            
            .d-flex.justify-content-between {
                flex-direction: column;
                gap: 1rem;
            }
            
            .d-flex.justify-content-between .btn {
                width: 100%;
            }
        }
        
        @media (min-width: 576px) and (max-width: 767.98px) {
            /* Small devices (landscape phones, 576px and up) */
            .container {
                padding-left: 15px;
                padding-right: 15px;
            }
            
            .table th,
            .table td {
                padding: 0.6rem 0.4rem;
            }
            
            .btn-group .btn {
                padding: 0.375rem 0.75rem;
                font-size: 0.9rem;
            }
            
            /* Show some text but keep it short */
            .btn .d-none.d-sm-inline {
                display: inline !important;
            }
        }
        
        @media (min-width: 768px) and (max-width: 991.98px) {
            /* Medium devices (tablets, 768px and up) */
            .table th,
            .table td {
                padding: 0.75rem 0.5rem;
            }
            
            /* Show more content */
            .btn .d-none.d-md-inline {
                display: inline !important;
            }
        }
        
        @media (min-width: 992px) and (max-width: 1199.98px) {
            /* Large devices (desktops, 992px and up) */
            .container {
                max-width: 960px;
            }
        }
        
        @media (min-width: 1200px) {
            /* Extra large devices (large desktops, 1200px and up) */
            .container {
                max-width: 1140px;
            }
        }
        
        /* Touch device optimizations */
        @media (hover: none) and (pointer: coarse) {
            .btn {
                min-height: 44px; /* Minimum touch target size */
            }
            
            .table .btn {
                min-height: 38px;
            }
            
            .form-control,
            .form-select {
                min-height: 44px;
            }
        }
        
        /* Print styles */
        @media print {
            .navbar,
            .btn,
            .modal,
            .d-print-none {
                display: none !important;
            }
            
            .container {
                max-width: none !important;
                padding: 0;
            }
            
            .card {
                border: 1px solid #dee2e6 !important;
                box-shadow: none !important;
            }
        }
        
        /* High DPI displays */
        @media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
            .table {
                border-width: 0.5px;
            }
        }
        
        /* Landscape orientation on mobile */
        @media screen and (max-width: 767px) and (orientation: landscape) {
            .navbar {
                padding: 0.25rem 1rem;
            }
            
            .navbar-brand {
                font-size: 0.9rem;
            }
        }
        
        /* Adjust body padding for fixed navbar on small screens */
        @media (max-width: 991.98px) {
            body {
                padding-top: 80px;
                padding-bottom: 60px;
            }
        }
        
        @media (max-width: 575.98px) {
            body {
                padding-top: 70px;
                padding-bottom: 60px;
            }
            
            .fixed-footer {
                font-size: 0.75rem;
            }
            
            .fixed-footer .container {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
        }
        
        /* Dark mode support (if user prefers) */
        @media (prefers-color-scheme: dark) {
            :root {
                --bg-color: #1a1a1a;
                --text-primary: #ffffff;
                --text-secondary: #cccccc;
                --border-color: #404040;
                --light-bg: #2a2a2a;
            }
        }
        
        /* Reduced motion support */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* ===== FOOTER STYLES ===== */
        .avatar-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3);
        }
        
        .avatar-circle i {
            font-size: 2.5rem;
            color: white;
        }
        
        .developer-name {
            color: white;
            font-weight: 600;
            font-size: 1.4rem;
        }
        
        .developer-title {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
        }
        
        .contact-buttons .btn {
            border-radius: 25px;
            padding: 0.5rem 1.2rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .contact-buttons .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        
        .contact-buttons .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: transparent;
        }
        
        .contact-buttons .btn-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border-color: transparent;
        }
        
        .contact-buttons .btn-dark {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            border-color: transparent;
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.2);
        }
        
        .footer-bottom .text-muted {
            color: rgba(255, 255, 255, 0.7) !important;
        }
        
        /* Footer responsive */
        @media (min-width: 1024px) {
            .main-footer > .container > div[style*="grid-template-columns"] {
                grid-template-columns: repeat(5, 1fr) !important;
            }
            
            .main-footer > .container > div[style*="grid-column: span 2"] {
                grid-column: span 2 !important;
            }
        }
        
        @media (max-width: 1023px) {
            .main-footer > .container > div[style*="grid-template-columns"] {
                grid-template-columns: repeat(2, 1fr) !important;
            }
            
            .main-footer > .container > div[style*="grid-column: span 2"] {
                grid-column: span 2 !important;
            }
        }
        
        @media (max-width: 768px) {
            .main-footer {
                padding: 3rem 0 !important;
            }
            
            .main-footer .container {
                padding: 0 1rem;
            }
            
            .main-footer > .container > div[style*="grid-template-columns"] {
                grid-template-columns: 1fr !important;
            }
            
            .main-footer > .container > div[style*="grid-column: span 2"] {
                grid-column: span 1 !important;
            }
        }
        
        /* Ensure footer stays at bottom */
        html, body {
            height: 100%;
        }
        
        #app {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .container:first-child {
            flex: 1;
        }

        /* ===== FEATURES SECTION ===== */
        .features-section {
            padding: 3rem 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 20px;
            border: 1px solid #e9ecef;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2rem 1.5rem;
            text-align: center;
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border-color: var(--primary-color);
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
        }
        
        .feature-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .feature-title {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }
        
        .feature-description {
            color: #6c757d;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 0;
        }
        
        /* Features responsive */
        @media (max-width: 767.98px) {
            .features-section {
                padding: 2rem 1rem;
                margin: 0 -15px;
                border-radius: 0;
                border-left: none;
                border-right: none;
            }
            
            .feature-card {
                padding: 1.5rem 1rem;
                margin-bottom: 1rem;
            }
            
            .feature-icon {
                width: 60px;
                height: 60px;
                margin-bottom: 1rem;
            }
            
            .feature-icon i {
                font-size: 1.5rem;
            }
            
            .feature-title {
                font-size: 1.1rem;
            }
            
            .feature-description {
                font-size: 0.9rem;
            }
        }

        /* ===== HOMEPAGE STYLES ===== */
        .hero-section {
            padding: 4rem 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 25px;
            margin-bottom: 4rem;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 20"><defs><radialGradient id="a" cx="50%" cy="40%"><stop offset="0%" stop-color="%23ffffff" stop-opacity="0.1"/><stop offset="100%" stop-color="%23ffffff" stop-opacity="0"/></radialGradient></defs><rect width="100" height="20" fill="url(%23a)"/></svg>');
            opacity: 0.3;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            letter-spacing: -1px;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        
        .hero-subtitle {
            font-size: 1.4rem;
            font-weight: 300;
            opacity: 0.95;
            line-height: 1.6;
        }
        
        .hero-buttons .btn {
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        
        .hero-buttons .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
        }
        
        .cta-section {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            padding: 4rem 2rem;
            border-radius: 25px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 20"><defs><radialGradient id="b" cx="50%" cy="60%"><stop offset="0%" stop-color="%23ffffff" stop-opacity="0.1"/><stop offset="100%" stop-color="%23ffffff" stop-opacity="0"/></radialGradient></defs><rect width="100" height="20" fill="url(%23b)"/></svg>');
            opacity: 0.2;
        }
        
        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            position: relative;
            z-index: 2;
        }
        
        .cta-description {
            font-size: 1.2rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }
        
        .cta-buttons {
            position: relative;
            z-index: 2;
        }
        
        .cta-buttons .btn {
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        
        .cta-buttons .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
        }
        
        .dashboard-preview {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            padding: 3rem 2rem;
            border-radius: 25px;
            color: white;
            text-align: center;
        }
        
        .dashboard-buttons .btn {
            padding: 0.875rem 1.75rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }
        
        .dashboard-buttons .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        /* Homepage responsive */
        @media (max-width: 767.98px) {
            .hero-section {
                padding: 2rem 1rem;
                margin: 0 -15px 3rem;
                border-radius: 0;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .hero-buttons .btn,
            .cta-buttons .btn,
            .dashboard-buttons .btn {
                width: 100%;
                margin-bottom: 1rem;
            }
            
            .cta-section,
            .dashboard-preview {
                margin: 0 -15px;
                border-radius: 0;
                padding: 2rem 1rem;
            }
            
            .cta-title {
                font-size: 2rem;
            }
            
            .cta-description {
                font-size: 1rem;
            }
        }
        
        /* Make sure button is visible and styled correctly */
        .dropdown-menu .btn-outline-danger {
            border-color: #dc3545 !important;
            color: #dc3545 !important;
            background: transparent !important;
            border-width: 2px !important;
            padding: 0.5rem 1rem !important;
            font-weight: 500 !important;
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        
        .dropdown-menu .btn-outline-danger:hover {
            background-color: #dc3545 !important;
            color: white !important;
        }
        
        .dropdown-menu .btn-outline-danger i {
            margin-left: 0.5rem;
        }
        
        .dropdown-item {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .dropdown-item:hover {
            background: rgba(37, 99, 235, 0.1);
        }
        
        .dropdown-item-text {
            color: var(--text-secondary);
        }
        
        .dropdown-divider {
            margin: 0.5rem 0;
            border-color: var(--border-color);
        }
        
        .dropdown-toggle::after {
            margin-right: 0.5rem;
        }
        
        .nav-item.dropdown {
            position: relative;
        }
        
        .dropdown-menu-end {
            left: auto !important;
            right: 0 !important;
        }
        
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: var(--shadow-xl);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            overflow: hidden;
            position: relative;
        }
        
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-light), var(--primary-color));
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .card:hover::before {
            opacity: 1;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: white;
            border-radius: 0 !important;
            padding: 1.5rem;
            font-weight: 600;
            font-size: 1.25rem;
            border-bottom: 3px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: shimmer 3s infinite;
        }
        
        @keyframes shimmer {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-20px, -20px) rotate(180deg); }
        }
        
        .card-header h3 {
            color: white;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
            z-index: 1;
        }
        
        .card-header h3 i {
            font-size: 1.5rem;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .table {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            background: white;
        }
        
        .table thead {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: white;
        }
        
        .table thead th {
            border: none;
            padding: 1.25rem 1rem;
            font-weight: 600;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        }
        
        .table tbody tr {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-bottom: 1px solid var(--border-color);
        }
        
        .table tbody tr:last-child {
            border-bottom: none;
        }
        
        .table tbody tr:hover {
            background: linear-gradient(90deg, rgba(37, 99, 235, 0.05) 0%, rgba(37, 99, 235, 0.02) 100%);
            transform: scale(1.005);
            box-shadow: var(--shadow-sm);
        }
        
        .table tbody td {
            padding: 1.25rem 1rem;
            vertical-align: middle;
            font-size: 0.95rem;
            color: var(--text-primary);
        }
        
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(248, 250, 252, 0.5);
        }
        
        .btn {
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
            text-align: center;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .btn span, .btn i {
            position: relative;
            z-index: 1;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 4px 14px 0 rgba(37, 99, 235, 0.39);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px 0 rgba(37, 99, 235, 0.5);
            color: white;
        }
        
        .btn-primary:active {
            transform: translateY(-1px);
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success-color) 0%, #34d399 100%);
            color: white;
            box-shadow: 0 4px 14px 0 rgba(16, 185, 129, 0.39);
        }
        
        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px 0 rgba(16, 185, 129, 0.5);
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger-color) 0%, #f87171 100%);
            color: white;
            box-shadow: 0 4px 14px 0 rgba(239, 68, 68, 0.39);
        }
        
        .btn-danger:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px 0 rgba(239, 68, 68, 0.5);
            color: white;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #94a3b8 100%);
            color: white;
            box-shadow: 0 4px 14px 0 rgba(100, 116, 139, 0.39);
        }
        
        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px 0 rgba(100, 116, 139, 0.5);
            color: white;
        }
        
        .btn-outline-primary {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            background: transparent;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px 0 rgba(37, 99, 235, 0.3);
        }
        
        .btn-outline-success {
            border: 2px solid var(--success-color);
            color: var(--success-color);
            background: transparent;
        }
        
        .btn-outline-success:hover {
            background: var(--success-color);
            color: white;
            transform: translateY(-3px);
        }
        
        .btn-outline-danger {
            border: 2px solid var(--danger-color);
            color: var(--danger-color);
            background: transparent;
        }
        
        .btn-outline-danger:hover {
            background: var(--danger-color);
            color: white;
            transform: translateY(-3px);
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
        
        .alert {
            margin-top: 1.5rem;
            border-radius: 12px;
            border: none;
            box-shadow: var(--shadow-md);
            padding: 1.25rem 1.5rem;
            border-left: 4px solid;
        }
        
        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);
            border-left-color: var(--success-color);
            color: #065f46;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);
            border-left-color: var(--danger-color);
            color: #991b1b;
        }
        
        .alert-info {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.1) 0%, rgba(6, 182, 212, 0.05) 100%);
            border-left-color: var(--info-color);
            color: #164e63;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
        }
        
        .form-control, .form-select {
            border-radius: 12px;
            border: 2px solid var(--border-color);
            padding: 0.875rem 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.95rem;
            background: white;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            outline: none;
            background: white;
        }
        
        .form-control::placeholder {
            color: var(--text-secondary);
            opacity: 0.6;
        }
        
        .input-group {
            box-shadow: var(--shadow-sm);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .input-group .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }
        
        .input-group .btn {
            border-radius: 12px 0 0 12px;
            margin: 0;
        }
        
        .table-bordered {
            border: 2px solid var(--border-color);
            border-radius: 12px;
        }
        
        .table-bordered th,
        .table-bordered td {
            border: 1px solid var(--border-color);
        }
        
        .table-bordered thead th {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        h1, h2, h3, h4, h5, h6 {
            color: var(--text-primary);
            font-weight: 700;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }
        
        h1 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        h1 i {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .text-danger {
            color: var(--danger-color) !important;
        }
        
        .text-muted {
            color: var(--text-secondary) !important;
            font-size: 0.875rem;
        }
        
        .btn-group {
            gap: 0.5rem;
        }
        
        .btn-group .btn {
            margin: 0;
        }
        
        .invalid-feedback {
            font-size: 0.875rem;
            margin-top: 0.5rem;
            color: var(--danger-color);
            font-weight: 500;
        }
        
        .form-text {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-top: 0.5rem;
        }
        
        .pagination {
            margin-top: 2rem;
        }
        
        .pagination .page-link {
            border-radius: 10px;
            margin: 0 0.25rem;
            border: 2px solid var(--border-color);
            color: var(--primary-color);
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .pagination .page-link:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .pagination .page-item.active .page-link {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }
        
        .badge {
            padding: 0.5rem 0.75rem;
            font-weight: 600;
            font-size: 0.75rem;
            border-radius: 8px;
            letter-spacing: 0.5px;
        }
        
        .input-group-text {
            border-radius: 0 12px 12px 0;
            border: 2px solid var(--border-color);
            border-right: none;
            background: var(--light-bg);
        }
        
        .input-group .form-control {
            border-left: 2px solid var(--border-color);
        }
        
        .input-group .form-control:focus {
            border-left-color: var(--primary-color);
        }
        
        .column-input-group {
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .remove-column-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }
        
        .modal-content {
            border: none;
            box-shadow: var(--shadow-xl);
        }
        
        .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
        }
        
        .modal-header {
            border-bottom: none;
        }
        
        .modal-footer {
            border-top: none;
        }
        
        .modal-icon-wrapper {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }
        
        @media (max-width: 768px) {
            body {
                padding-top: 1rem;
                padding-bottom: 2rem;
            }
            
            .card-body {
                padding: 1.5rem;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .btn {
                padding: 0.625rem 1.25rem;
                font-size: 0.875rem;
            }
            
            .table thead th,
            .table tbody td {
                padding: 0.75rem 0.5rem;
                font-size: 0.875rem;
            }
            
            .modal-dialog {
                margin: 1rem;
            }
            
            .modal-body {
                padding: 1.5rem !important;
            }
        }
        
        /* Loading States */
        .btn-loading {
            position: relative;
            pointer-events: none;
            opacity: 0.7;
        }
        
        .btn-loading::after {
            content: "";
            position: absolute;
            width: 16px;
            height: 16px;
            top: 50%;
            left: 50%;
            margin-left: -8px;
            margin-top: -8px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spinner 0.6s linear infinite;
        }
        
        @keyframes spinner {
            to { transform: rotate(360deg); }
        }
        
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(2px);
        }
        
        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top-color: #2563eb;
            border-radius: 50%;
            animation: spinner 0.8s linear infinite;
        }
        
        .skeleton-loader {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s ease-in-out infinite;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        /* Toast Notifications */
        .toast-container {
            position: fixed;
            top: 100px;
            right: 1rem;
            z-index: 1055;
            max-width: 400px;
        }
        
        .toast {
            border-radius: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border: none;
            margin-bottom: 1rem;
            animation: slideInRight 0.3s ease-out;
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .toast-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border-left: 4px solid var(--success-color);
        }
        
        .toast-error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border-left: 4px solid var(--danger-color);
        }
        
        .toast-info {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border-left: 4px solid var(--primary-color);
        }
        
        .toast-warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-left: 4px solid var(--warning-color);
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Skip to main content link for screen readers -->
    <a href="#main-content" class="visually-hidden-focusable" style="position: absolute; left: -9999px; z-index: 9999; padding: 1rem; background: var(--primary-color); color: white; text-decoration: none; border-radius: 0.5rem;">Skip to main content</a>
    
    <div id="app">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light" role="navigation" aria-label="Main navigation">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ Auth::check() ? route('sheets.index') : route('home') }}">
                    <span class="brand-icon">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                    </span>
                    <span class="brand-text">Sheet Builder</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto align-items-center">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('sheets.index') }}">
                                    <i class="bi bi-list-ul"></i>
                                    <span>My Sheets</span>
                                    <span class="badge bg-primary ms-1">{{ Auth::user()->sheets()->count() }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('sheets.create') }}">
                                    <i class="bi bi-plus-circle"></i>
                                    <span>New Sheet</span>
                                </a>
                            </li>
                        @endauth
                    </ul>
                    <ul class="navbar-nav ms-auto align-items-center">
                        @auth
                            <li class="nav-item">
                                <span class="nav-link">
                                    <i class="bi bi-person-circle"></i>
                                    <span>{{ Auth::user()->name }}</span>
                                </span>
                            </li>
                            <li class="nav-item">
                                <form action="{{ route('logout') }}" method="POST" class="d-inline" id="logoutForm">
                                    @csrf
                                    <button type="button" class="btn btn-outline-danger" id="logoutButton">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    <span>Sign In</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">
                                    <i class="bi bi-person-plus"></i>
                                    <span>Get Started</span>
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="
                border: none; 
                border-radius: 15px; 
                background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                border-left: 5px solid #28a745;
                margin-bottom: 2rem;
                padding: 1.25rem 1.5rem;
                box-shadow: 0 4px 15px rgba(40, 167, 69, 0.15);
            " id="successAlert">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-check-circle-fill" style="font-size: 1.5rem; color: #28a745;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1" style="color: #155724; font-weight: 600;">Success!</h6>
                        <p class="mb-0" style="color: #155724; font-size: 0.95rem;">{{ session('success') }}</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: brightness(0.7);"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="
                border: none; 
                border-radius: 15px; 
                background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
                border-left: 5px solid #dc3545;
                margin-bottom: 2rem;
                padding: 1.25rem 1.5rem;
                box-shadow: 0 4px 15px rgba(220, 53, 69, 0.15);
            " id="errorAlert">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.5rem; color: #dc3545;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1" style="color: #721c24; font-weight: 600;">Error!</h6>
                        <p class="mb-0" style="color: #721c24; font-size: 0.95rem;">{{ session('error') }}</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: brightness(0.7);"></button>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="
                border: none; 
                border-radius: 15px; 
                background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
                border-left: 5px solid #dc3545;
                margin-bottom: 2rem;
                padding: 1.25rem 1.5rem;
                box-shadow: 0 4px 15px rgba(220, 53, 69, 0.15);
            ">
                <div class="d-flex align-items-start">
                    <div class="me-3 mt-1">
                        <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.5rem; color: #dc3545;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-2" style="color: #721c24; font-weight: 600;">Please correct the following errors:</h6>
                        <ul class="mb-0" style="color: #721c24; font-size: 0.95rem; padding-left: 1.2rem;">
                            @foreach ($errors->all() as $error)
                                <li class="mb-1">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: brightness(0.7);"></button>
                </div>
            </div>
        @endif

        <main id="main-content" style="padding-bottom: 4rem;">
            @yield('content')
        </main>
    </div>

    <!-- Main Footer -->
    <footer class="main-footer" style="background: #111827; color: #d1d5db; padding: 4rem 0;">
        <div class="container" style="max-width: 80rem; padding: 0 1.5rem;">
            <div class="row g-4 mb-5" style="margin-bottom: 3rem; gap: 3rem;">
                <div class="col-md-6 col-lg-4" style="grid-column: span 2 / span 2;">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.5rem; background: #2563eb; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-file-earmark-spreadsheet text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <h4 class="text-white mb-0" style="font-size: 1.125rem; font-weight: 600;">Sheet Builder</h4>
                    </div>
                    <p class="mb-4" style="color: #9ca3af; max-width: 24rem; font-size: 0.875rem; line-height: 1.625; margin-bottom: 1.5rem;">
                        The modern way to manage your spreadsheets online. 
                        Simple, powerful, and built for everyone.
                    </p>
                    <div class="d-flex gap-2 flex-wrap" style="gap: 1rem;">
                        <a href="mailto:mohmahmoudd63@gmail.com" class="social-link" style="width: 2.5rem; height: 2.5rem; border-radius: 0.5rem; background: #1f2937; display: flex; align-items: center; justify-content: center; color: #d1d5db; text-decoration: none; transition: background-color 0.2s; font-size: 1.125rem;" title="Email">
                            <i class="bi bi-envelope"></i>
                        </a>
                        <a href="https://wa.me/201159865628" target="_blank" rel="noopener noreferrer" class="social-link" style="width: 2.5rem; height: 2.5rem; border-radius: 0.5rem; background: #1f2937; display: flex; align-items: center; justify-content: center; color: #d1d5db; text-decoration: none; transition: background-color 0.2s; font-size: 1.125rem;" title="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="https://github.com/devmohamed63" target="_blank" rel="noopener noreferrer" class="social-link" style="width: 2.5rem; height: 2.5rem; border-radius: 0.5rem; background: #1f2937; display: flex; align-items: center; justify-content: center; color: #d1d5db; text-decoration: none; transition: background-color 0.2s; font-size: 1.125rem;" title="GitHub">
                            <i class="bi bi-github"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/mohamed-mahmoud63/" target="_blank" rel="noopener noreferrer" class="social-link" style="width: 2.5rem; height: 2.5rem; border-radius: 0.5rem; background: #1f2937; display: flex; align-items: center; justify-content: center; color: #d1d5db; text-decoration: none; transition: background-color 0.2s; font-size: 1.125rem;" title="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="https://www.facebook.com/mohamed.mido.63mo" target="_blank" rel="noopener noreferrer" class="social-link" style="width: 2.5rem; height: 2.5rem; border-radius: 0.5rem; background: #1f2937; display: flex; align-items: center; justify-content: center; color: #d1d5db; text-decoration: none; transition: background-color 0.2s; font-size: 1.125rem;" title="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://www.instagram.com/mohamed.medo76?igsh=aWxnaDd4dHVwdDcw" target="_blank" rel="noopener noreferrer" class="social-link" style="width: 2.5rem; height: 2.5rem; border-radius: 0.5rem; background: #1f2937; display: flex; align-items: center; justify-content: center; color: #d1d5db; text-decoration: none; transition: background-color 0.2s; font-size: 1.125rem;" title="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-2">
                    <h4 class="text-white mb-3" style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem;">Product</h4>
                    <ul class="list-unstyled" style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">Features</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">Pricing</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">Security</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">Roadmap</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">Updates</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-2">
                    <h4 class="text-white mb-3" style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem;">Company</h4>
                    <ul class="list-unstyled" style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">About</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">Blog</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">Careers</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">Contact</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">Press</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-2">
                    <h4 class="text-white mb-3" style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem;">Resources</h4>
                    <ul class="list-unstyled" style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">Help Center</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">Documentation</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">API</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">Community</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="#" style="color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s;">Templates</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-4" style="border-top: 1px solid #374151; padding: 2rem 1.5rem;">
                <div style="font-size: 0.875rem; color: #9ca3af; line-height: 1.75;">
                    © {{ date('Y') }} Sheet Builder. All rights reserved.
                </div>
                <div class="d-flex gap-4" style="gap: 1.5rem; font-size: 0.875rem;">
                    <a href="{{ route('privacy') }}" style="color: #9ca3af; text-decoration: none; transition: color 0.2s;">Privacy Policy</a>
                    <a href="{{ route('terms') }}" style="color: #9ca3af; text-decoration: none; transition: color 0.2s;">Terms of Service</a>
                    <a href="{{ route('cookies') }}" style="color: #9ca3af; text-decoration: none; transition: color 0.2s;">Cookies</a>
                </div>
            </div>
        </div>
    </footer>

    @auth
    <!-- Logout Confirmation Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 28rem;">
            <div class="modal-content" style="border-radius: 1rem; border: none; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); background: white; border: 1px solid var(--border-color);">
                <div class="modal-header" style="background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); color: white; border-radius: 1rem 1rem 0 0; border: none; padding: 1rem 1.25rem;">
                    <div class="d-flex align-items-center gap-2">
                        <div class="modal-icon-wrapper" style="width: 2.5rem; height: 2.5rem; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-box-arrow-right" style="font-size: 1.25rem;"></i>
                        </div>
                        <div>
                            <h5 class="modal-title mb-0" id="logoutModalLabel" style="font-weight: 700; font-size: 1.125rem;">Confirm Logout</h5>
                            <p class="mb-0 mt-1" style="opacity: 0.9; font-size: 0.75rem;">Are you sure?</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 1.5rem; background: white;">
                    <div class="text-center mb-3">
                        <div style="width: 4rem; height: 4rem; margin: 0 auto; background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(79, 70, 229, 0.05) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-person-x" style="font-size: 1.75rem; color: #2563eb;"></i>
                        </div>
                    </div>
                    <h6 class="text-center mb-2" style="color: var(--text-primary); font-weight: 600; font-size: 1rem;">
                        Do you want to logout?
                    </h6>
                    <p class="text-center text-muted mb-3" style="font-size: 0.875rem; line-height: 1.5; color: var(--text-secondary);">
                        Hello <strong style="color: var(--primary-color);">{{ Auth::user()->name }}</strong><br>
                        <span style="color: var(--text-secondary);">You will be logged out of the system</span>
                    </p>
                </div>
                <div class="modal-footer" style="border: none; padding: 1rem 1.25rem; background: var(--light-bg); border-radius: 0 0 1rem 1rem;">
                    <div class="d-flex justify-content-between gap-2 w-100">
                        <button type="button" class="btn btn-secondary flex-fill" data-bs-dismiss="modal" style="border-radius: 0.5rem; padding: 0.625rem 1rem; font-size: 0.875rem;">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                        <button type="button" class="btn flex-fill" id="confirmLogoutBtn" style="border-radius: 0.5rem; background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); border: none; color: white; padding: 0.625rem 1rem; font-size: 0.875rem;">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endauth

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Global Loading States Handler
        (function() {
            // Add loading state to all forms on submit
            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (form.tagName === 'FORM') {
                    const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
                    if (submitBtn && !submitBtn.classList.contains('no-loading')) {
                        const originalText = submitBtn.innerHTML;
                        submitBtn.classList.add('btn-loading');
                        submitBtn.disabled = true;
                        submitBtn.setAttribute('data-original-text', originalText);
                        submitBtn.innerHTML = '<span style="opacity: 0;">' + originalText + '</span>';
                        
                        // Re-enable after 10 seconds as fallback
                        setTimeout(function() {
                            if (submitBtn.classList.contains('btn-loading')) {
                                submitBtn.classList.remove('btn-loading');
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = submitBtn.getAttribute('data-original-text') || originalText;
                            }
                        }, 10000);
                    }
                }
            });
            
            // Show loading overlay for long operations
            window.showLoadingOverlay = function() {
                const overlay = document.createElement('div');
                overlay.className = 'loading-overlay';
                overlay.id = 'globalLoadingOverlay';
                overlay.innerHTML = '<div class="loading-spinner"></div>';
                document.body.appendChild(overlay);
            };
            
            window.hideLoadingOverlay = function() {
                const overlay = document.getElementById('globalLoadingOverlay');
                if (overlay) {
                    overlay.remove();
                }
            };
        })();
        
        // Toast Notifications
        window.showToast = function(message, type = 'success', duration = 5000) {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            
            const toast = document.createElement('div');
            toast.className = 'toast toast-' + type;
            toast.setAttribute('role', 'alert');
            toast.setAttribute('aria-live', 'assertive');
            toast.setAttribute('aria-atomic', 'true');
            
            const icons = {
                success: 'bi-check-circle-fill',
                error: 'bi-exclamation-triangle-fill',
                info: 'bi-info-circle-fill',
                warning: 'bi-exclamation-circle-fill'
            };
            
            const colors = {
                success: 'var(--success-color)',
                error: 'var(--danger-color)',
                info: 'var(--primary-color)',
                warning: 'var(--warning-color)'
            };
            
            toast.innerHTML = `
                <div style="display: flex; align-items: center; padding: 1rem; gap: 0.75rem;">
                    <i class="bi ${icons[type]}" style="font-size: 1.5rem; color: ${colors[type]}; flex-shrink: 0;"></i>
                    <div style="flex: 1; color: var(--text-primary); font-size: 0.875rem; font-weight: 500;">${message}</div>
                    <button type="button" class="btn-close" onclick="this.closest('.toast').remove()" style="filter: brightness(0.7);"></button>
                </div>
            `;
            
            container.appendChild(toast);
            
            setTimeout(function() {
                toast.style.animation = 'slideInRight 0.3s ease-out reverse';
                setTimeout(function() {
                    if (toast.parentNode) {
                        toast.remove();
                    }
                }, 300);
            }, duration);
        };
        
        // Convert existing alerts to toasts
        document.addEventListener('DOMContentLoaded', function() {
            const successAlert = document.getElementById('successAlert');
            if (successAlert) {
                const message = successAlert.querySelector('p')?.textContent || successAlert.textContent;
                if (message) {
                    showToast(message.trim(), 'success');
                    successAlert.style.display = 'none';
                }
            }
            
            const errorAlert = document.getElementById('errorAlert');
            if (errorAlert) {
                const message = errorAlert.querySelector('p')?.textContent || errorAlert.textContent;
                if (message) {
                    showToast(message.trim(), 'error');
                    errorAlert.style.display = 'none';
                }
            }
        });
        
        // Keyboard Shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + S: Save
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                const saveBtn = document.querySelector('button[type="submit"][form], form button[type="submit"]');
                if (saveBtn && !saveBtn.disabled) {
                    saveBtn.click();
                }
            }
            
            // Ctrl/Cmd + K: Focus search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                const searchInput = document.querySelector('input[name="search"], input[type="search"]');
                if (searchInput) {
                    searchInput.focus();
                    searchInput.select();
                }
            }
            
            // Ctrl/Cmd + N: New sheet
            if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
                e.preventDefault();
                const newSheetLink = document.querySelector('a[href*="sheets/create"]');
                if (newSheetLink) {
                    newSheetLink.click();
                }
            }
            
            // Esc: Close modals
            if (e.key === 'Escape') {
                const modals = document.querySelectorAll('.modal.show');
                modals.forEach(modal => {
                    const bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) {
                        bsModal.hide();
                    }
                });
            }
            
            // ?: Show keyboard shortcuts help
            if (e.key === '?' && !e.ctrlKey && !e.metaKey && !e.altKey && !e.shiftKey) {
                const activeElement = document.activeElement;
                if (activeElement.tagName !== 'INPUT' && activeElement.tagName !== 'TEXTAREA') {
                    e.preventDefault();
                    showKeyboardShortcutsHelp();
                }
            }
        });
        
        // Keyboard Shortcuts Help Modal
        function showKeyboardShortcutsHelp() {
            const helpModal = document.getElementById('keyboardShortcutsModal');
            if (helpModal) {
                const bsModal = new bootstrap.Modal(helpModal);
                bsModal.show();
            } else {
                const modal = document.createElement('div');
                modal.className = 'modal fade';
                modal.id = 'keyboardShortcutsModal';
                modal.innerHTML = `
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="border-radius: 1rem;">
                            <div class="modal-header" style="background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); color: white; border-radius: 1rem 1rem 0 0;">
                                <h5 class="modal-title">Keyboard Shortcuts</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body" style="padding: 1.5rem;">
                                <div class="d-flex flex-column gap-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>Save</span>
                                        <kbd style="background: #f1f5f9; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.875rem;">Ctrl/Cmd + S</kbd>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>Focus Search</span>
                                        <kbd style="background: #f1f5f9; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.875rem;">Ctrl/Cmd + K</kbd>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>New Sheet</span>
                                        <kbd style="background: #f1f5f9; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.875rem;">Ctrl/Cmd + N</kbd>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>Close Modal</span>
                                        <kbd style="background: #f1f5f9; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.875rem;">Esc</kbd>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>Show Help</span>
                                        <kbd style="background: #f1f5f9; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.875rem;">?</kbd>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                document.body.appendChild(modal);
                const bsModal = new bootstrap.Modal(modal);
                bsModal.show();
                modal.addEventListener('hidden.bs.modal', function() {
                    modal.remove();
                });
            }
        }
        
        // Ensure dropdown works properly - Simple and reliable approach with debugging
        (function() {
            function initLogout() {
                console.log('🔧 Initializing logout confirmation...');
                
                const logoutButton = document.getElementById('logoutButton');
                const logoutForm = document.getElementById('logoutForm');
                const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');
                const logoutModal = document.getElementById('logoutModal');
                
                if (logoutButton && logoutForm) {
                    // Show modal when logout button is clicked
                    logoutButton.addEventListener('click', function(e) {
                        e.preventDefault();
                        console.log('🖱️ Logout button clicked - showing modal');
                        
                        const modal = new bootstrap.Modal(logoutModal);
                        modal.show();
                    });
                    
                    // Confirm logout
                    if (confirmLogoutBtn) {
                        confirmLogoutBtn.addEventListener('click', function() {
                            console.log('✅ Logout confirmed - submitting form');
                            logoutForm.submit();
                        });
                    }
                    
                    console.log('✅ Logout confirmation initialized!');
                }
                
                // Auto-hide success alerts after 4 seconds
                const successAlert = document.getElementById('successAlert');
                if (successAlert) {
                    setTimeout(function() {
                        const alert = bootstrap.Alert.getOrCreateInstance(successAlert);
                        alert.close();
                    }, 4000);
                }
                
                // Auto-hide error alerts after 6 seconds
                const errorAlert = document.getElementById('errorAlert');
                if (errorAlert) {
                    setTimeout(function() {
                        const alert = bootstrap.Alert.getOrCreateInstance(errorAlert);
                        alert.close();
                    }, 6000);
                }
            }
            
            // Initialize when DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initLogout);
            } else {
                initLogout();
            }
        })();
    </script>
    
    @stack('scripts')
    </div> <!-- End #app -->
</body>
</html>

